<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminLivroController extends Controller
{
    // ============================================================
    // 1. LISTAR, PESQUISAR E FILTRAR LIVROS
    // ============================================================

    public function index(Request $request)
    {
        // Receber os filtros
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        // Status permitidos
        $statusPermitidos = [
            'Disponível',
            'Reservado',
            'Emprestado',
        ];

        if (!in_array($status, $statusPermitidos, true)) {
            $status = '';
        }

        // Status que encerram uma reserva
        $statusFinalizadosReserva = [
            'cancelada',
            'cancelado',
            'recusada',
            'recusado',
            'concluida',
            'concluída',
            'concluido',
            'concluído',
            'finalizada',
            'finalizado',
            'atendida',
            'atendido',
            'emprestada',
            'emprestado',
            'devolvida',
            'devolvido',
            'encerrada',
            'encerrado',
            'expirada',
            'expirado',
        ];

        // Status que encerram um empréstimo
        $statusFinalizadosEmprestimo = [
            'devolvido',
            'devolvida',
            'cancelado',
            'cancelada',
            'encerrado',
            'encerrada',
            'finalizado',
            'finalizada',
            'concluido',
            'concluida',
            'concluído',
            'concluída',
        ];

        /*
        |--------------------------------------------------------------------------
        | CONSULTA DE EMPRÉSTIMOS ATIVOS
        |--------------------------------------------------------------------------
        */

        $consultaEmprestimoAtivo = function ($subquery) use (
            $statusFinalizadosEmprestimo
        ) {
            $subquery
                ->selectRaw('1')
                ->from('emprestimos as e')
                ->whereColumn('e.id_livro', 'livros.id_livro')
                ->whereNull('e.data_devolucao')
                ->where(function ($statusQuery) use (
                    $statusFinalizadosEmprestimo
                ) {
                    $placeholders = implode(
                        ',',
                        array_fill(
                            0,
                            count($statusFinalizadosEmprestimo),
                            '?'
                        )
                    );

                    $statusQuery
                        ->whereNull('e.status_emprestimo')
                        ->orWhereRaw(
                            "LOWER(e.status_emprestimo) NOT IN ($placeholders)",
                            $statusFinalizadosEmprestimo
                        );
                });
        };

        /*
        |--------------------------------------------------------------------------
        | CONSULTA DE RESERVAS ATIVAS
        |--------------------------------------------------------------------------
        */

        $consultaReservaAtiva = function ($subquery) use (
            $statusFinalizadosReserva
        ) {
            $subquery
                ->selectRaw('1')
                ->from('reservas as r')
                ->whereColumn('r.id_livro', 'livros.id_livro')
                ->where(function ($statusQuery) use (
                    $statusFinalizadosReserva
                ) {
                    $placeholders = implode(
                        ',',
                        array_fill(
                            0,
                            count($statusFinalizadosReserva),
                            '?'
                        )
                    );

                    $statusQuery
                        ->whereNull('r.status_reserva')
                        ->orWhereRaw(
                            "LOWER(r.status_reserva) NOT IN ($placeholders)",
                            $statusFinalizadosReserva
                        );
                });
        };

        /*
        |--------------------------------------------------------------------------
        | CONSULTA PRINCIPAL DOS LIVROS
        |--------------------------------------------------------------------------
        */

        $query = Livro::query();

        // Pesquisa por título, autor ou categoria
        if ($search !== '') {
            $query->where(function ($pesquisa) use ($search) {
                $pesquisa
                    ->where('titulo_livro', 'LIKE', "%{$search}%")
                    ->orWhere('autor_livro', 'LIKE', "%{$search}%")
                    ->orWhere('categoria_livro', 'LIKE', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTROS DE DISPONIBILIDADE
        |--------------------------------------------------------------------------
        |
        | Prioridade:
        | 1. Emprestado
        | 2. Reservado
        | 3. Disponível
        |
        */

        if ($status === 'Emprestado') {

            // Livro com empréstimo ativo
            $query->whereExists($consultaEmprestimoAtivo);

        } elseif ($status === 'Reservado') {

            // Livro reservado, mas sem empréstimo ativo
            $query
                ->whereNotExists($consultaEmprestimoAtivo)
                ->whereExists($consultaReservaAtiva);

        } elseif ($status === 'Disponível') {

            // Livro sem reserva ou empréstimo ativo
            $query
                ->whereNotExists($consultaEmprestimoAtivo)
                ->whereNotExists($consultaReservaAtiva);
        }

        // Ordenação e paginação
        $livros = $query
            ->orderBy('titulo_livro')
            ->paginate(10)
            ->withQueryString();

        // Quantidade total cadastrada
        $totalLivros = Livro::count();

        return view('admin.livros', compact(
            'livros',
            'search',
            'status',
            'totalLivros'
        ));
    }


    // ============================================================
    // 2. FORMULÁRIO DE CADASTRO
    // ============================================================

    public function create()
    {
        return view('admin.livros.create');
    }


    // ============================================================
    // 3. CADASTRAR LIVRO
    // ============================================================

    public function store(Request $request)
    {
        $dados = $request->validate([
            'titulo_livro' => 'required|string|max:255',
            'autor_livro' => 'required|string|max:255',
            'categoria_livro' => 'required|string|max:100',
            'descricao_livro' => 'nullable|string',
            'capa_livro' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'capa_livro_url' => 'nullable|url|max:2048',
            'avaliacao_livro' => 'nullable|numeric|min:0|max:5',
            'status_livro' => 'nullable|in:Disponível,Emprestado',
        ]);

        // Salvar capa enviada manualmente ou baixada da API
        $caminhoCapa = null;

        if ($request->hasFile('capa_livro')) {
            $caminhoCapa = $request->file('capa_livro')
                ->store('capas', 'public');

        } elseif ($request->filled('capa_livro_url')) {
            $caminhoCapa = $this->baixarCapa(
                $request->input('capa_livro_url')
            );
        }

        // Buscar avaliação automaticamente quando não informada
        $avaliacao = $request->filled('avaliacao_livro')
            ? $dados['avaliacao_livro']
            : $this->buscarAvaliacao($dados['titulo_livro']);

        // Criar registro no banco
        Livro::create([
            'titulo_livro' => $dados['titulo_livro'],
            'autor_livro' => $dados['autor_livro'],
            'categoria_livro' => $dados['categoria_livro'],
            'descricao_livro' => $dados['descricao_livro'] ?? null,
            'capa_livro' => $caminhoCapa,
            'avaliacao_livro' => $avaliacao,
            'status_livro' => $dados['status_livro'] ?? 'Disponível',
            'data_cadastro' => now(),
        ]);

        $mensagem = 'Livro cadastrado com sucesso!';

        if ($request->filled('capa_livro_url') && !$caminhoCapa) {
            $mensagem .= ' Não foi possível baixar a capa.';
        }

        return redirect()
            ->route('admin.livros')
            ->with('success', $mensagem);
    }


    // ============================================================
    // 4. FORMULÁRIO DE EDIÇÃO
    // ============================================================

    public function edit($id)
    {
        $livro = Livro::findOrFail($id);

        return view('admin.livros.edit', compact('livro'));
    }


    // ============================================================
    // 5. ATUALIZAR LIVRO
    // ============================================================

    public function update(Request $request, $id)
    {
        $livro = Livro::findOrFail($id);

        $dados = $request->validate([
            'titulo_livro' => 'required|string|max:255',
            'autor_livro' => 'required|string|max:255',
            'categoria_livro' => 'required|string|max:100',
            'descricao_livro' => 'nullable|string',
            'capa_livro' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'capa_livro_url' => 'nullable|url|max:2048',
            'avaliacao_livro' => 'nullable|numeric|min:0|max:5',
            'status_livro' => 'nullable|in:Disponível,Emprestado',
        ]);

        // Alteração da capa
        $novaCapa = null;

        if ($request->hasFile('capa_livro')) {
            $novaCapa = $request->file('capa_livro')
                ->store('capas', 'public');

        } elseif ($request->filled('capa_livro_url')) {
            $novaCapa = $this->baixarCapa(
                $request->input('capa_livro_url')
            );
        }

        // Substituir a capa somente se a nova foi salva
        if ($novaCapa) {
            $this->excluirCapaAnterior($livro);

            $livro->capa_livro = $novaCapa;
        }

        // Atualizar informações
        $livro->titulo_livro = $dados['titulo_livro'];
        $livro->autor_livro = $dados['autor_livro'];
        $livro->categoria_livro = $dados['categoria_livro'];
        $livro->descricao_livro = $dados['descricao_livro'] ?? null;

        if ($request->filled('avaliacao_livro')) {
            $livro->avaliacao_livro = $dados['avaliacao_livro'];
        }

        if (isset($dados['status_livro'])) {
            $livro->status_livro = $dados['status_livro'];
        }

        $livro->save();

        $mensagem = 'Livro atualizado com sucesso!';

        if ($request->filled('capa_livro_url') && !$novaCapa) {
            $mensagem .= ' A capa anterior foi mantida porque a nova imagem não pôde ser baixada.';
        }

        return redirect()
            ->route('admin.livros')
            ->with('success', $mensagem);
    }


    // ============================================================
    // 6. EXCLUIR LIVRO
    // ============================================================

    public function destroy($id)
    {
        $livro = Livro::findOrFail($id);

        // Excluir arquivo da capa
        $this->excluirCapaAnterior($livro);

        // Excluir registro do banco
        $livro->delete();

        return redirect()
            ->route('admin.livros')
            ->with('success', 'Livro excluído com sucesso!');
    }


    // ============================================================
    // 7. BUSCAR LIVROS NA API DO GOOGLE BOOKS
    // ============================================================

    public function buscarApi(Request $request)
    {
        $dados = $request->validate([
            'titulo' => 'required|string|max:255',
        ]);

        $apiKey = config('services.google_books.key');

        if (!$apiKey) {
            return response()->json([
                'error' => 'Chave da API Google Books não configurada no Laravel.',
            ], 503);
        }

        // Evitar repetir consultas iguais durante 12 horas
        $cacheKey = 'google_books_' . hash(
            'sha256',
            mb_strtolower(trim($dados['titulo']))
        );

        if (Cache::has($cacheKey)) {
            return response()->json(Cache::get($cacheKey));
        }

        try {
            $response = Http::acceptJson()
                ->connectTimeout(8)
                ->timeout(20)
                ->get(
                    'https://www.googleapis.com/books/v1/volumes',
                    [
                        'q' => 'intitle:' . $dados['titulo'],
                        'maxResults' => 10,
                        'printType' => 'books',
                        'orderBy' => 'relevance',
                        'key' => $apiKey,
                    ]
                );

            if (!$response->successful()) {
                $status = $response->status();

                $erro = $response->json('error', []);

                $motivo = data_get(
                    $erro,
                    'errors.0.reason',
                    'Não informado'
                );

                $mensagemGoogle = data_get(
                    $erro,
                    'message',
                    'Sem detalhes adicionais'
                );

                Log::warning('Google Books API', [
                    'http_status' => $status,
                    'reason' => $motivo,
                    'message' => $mensagemGoogle,
                    'titulo' => $dados['titulo'],
                ]);

                if ($status === 429) {
                    $mensagem = 'Limite de consultas atingido. Verifique a cota do projeto Google Cloud ou aguarde a renovação do limite.';
                } else {
                    $mensagem = "Erro HTTP {$status} ao consultar Google Books.";
                }

                return response()->json([
                    'error' => $mensagem,
                ], $status === 429 ? 429 : 502);
            }

            $itens = $response->json('items', []);

            if (empty($itens)) {
                return response()->json([
                    'error' => 'Nenhum livro encontrado.',
                ], 404);
            }

            $livros = collect($itens)
                ->map(function ($item) {
                    $info = $item['volumeInfo'] ?? [];

                    return [
                        'titulo_livro' => $info['title'] ?? '',

                        'autor_livro' => !empty($info['authors'])
                            ? implode(', ', $info['authors'])
                            : 'Autor não informado',

                        'categoria_livro' => $info['categories'][0]
                            ?? 'Geral',

                        'descricao_livro' => $info['description'] ?? '',

                        'capa_livro_url' =>
                            $info['imageLinks']['thumbnail']
                            ?? $info['imageLinks']['smallThumbnail']
                            ?? '',

                        'avaliacao_livro' =>
                            $info['averageRating'] ?? 0.0,
                    ];
                })
                ->filter(function ($livro) {
                    return !empty($livro['titulo_livro']);
                })
                ->values();

            if ($livros->isEmpty()) {
                return response()->json([
                    'error' => 'Nenhum resultado válido encontrado.',
                ], 404);
            }

            // Guardar somente consultas bem-sucedidas
            Cache::put(
                $cacheKey,
                $livros,
                now()->addHours(12)
            );

            return response()->json($livros);

        } catch (ConnectionException $e) {
            Log::error('Conexão Google Books: ' . $e->getMessage());

            return response()->json([
                'error' => 'Falha de conexão com Google Books.',
            ], 503);

        } catch (\Throwable $e) {
            Log::error('Erro Google Books: ' . $e->getMessage());

            return response()->json([
                'error' => 'Erro interno ao consultar Google Books.',
            ], 500);
        }
    }


    // ============================================================
    // 8. BUSCAR AVALIAÇÃO AUTOMATICAMENTE
    // ============================================================

    private function buscarAvaliacao(string $titulo): float
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->get('https://www.googleapis.com/books/v1/volumes', [
                    'q' => 'intitle:' . $titulo,
                    'maxResults' => 1,
                ]);

            if (!$response->successful()) {
                return 0.0;
            }

            $avaliacao = data_get(
                $response->json(),
                'items.0.volumeInfo.averageRating'
            );

            return $avaliacao !== null
                ? (float) $avaliacao
                : 0.0;

        } catch (\Throwable $e) {
            report($e);

            return 0.0;
        }
    }


    // ============================================================
    // 9. BAIXAR E ARMAZENAR CAPA DO GOOGLE BOOKS
    // ============================================================

    private function baixarCapa(string $url): ?string
    {
        try {
            // Converter HTTP para HTTPS
            $url = preg_replace('/^http:/i', 'https:', $url);

            $partes = parse_url($url);

            $host = strtolower($partes['host'] ?? '');

            // Aceitar somente domínios de imagens do Google Books
            $dominiosPermitidos = [
                'books.google.com',
                'books.googleusercontent.com',
            ];

            if (
                ($partes['scheme'] ?? '') !== 'https' ||
                !in_array($host, $dominiosPermitidos, true)
            ) {
                return null;
            }

            $response = Http::timeout(12)->get($url);

            if (!$response->successful()) {
                return null;
            }

            $conteudoImagem = $response->body();

            // Limite de tamanho: 5 MB
            if (
                empty($conteudoImagem) ||
                strlen($conteudoImagem) > 5 * 1024 * 1024
            ) {
                return null;
            }

            // Verificar o conteúdo real da imagem
            $informacoes = @getimagesizefromstring($conteudoImagem);

            if (!$informacoes) {
                return null;
            }

            $extensoesPermitidas = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];

            $mime = $informacoes['mime'] ?? '';

            if (!isset($extensoesPermitidas[$mime])) {
                return null;
            }

            $extensao = $extensoesPermitidas[$mime];

            $nomeArquivo = 'capas/' . Str::uuid() . '.' . $extensao;

            $salvo = Storage::disk('public')->put(
                $nomeArquivo,
                $conteudoImagem
            );

            return $salvo ? $nomeArquivo : null;

        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }


    // ============================================================
    // 10. EXCLUIR CAPA ANTERIOR
    // ============================================================

    private function excluirCapaAnterior(Livro $livro): void
    {
        if (
            $livro->capa_livro &&
            Storage::disk('public')->exists($livro->capa_livro)
        ) {
            Storage::disk('public')->delete($livro->capa_livro);
        }
    }
}
