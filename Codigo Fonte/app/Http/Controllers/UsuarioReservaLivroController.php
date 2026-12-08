<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Livro;
use App\Models\Reserva;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UsuarioReservaLivroController extends Controller
{
    // =========================================================
    // 1. RECUPERAR USUÁRIO AUTENTICADO
    // =========================================================

    private function usuarioLogado(): ?Usuario
    {
        // Compatibilidade com as duas chaves utilizadas no login.
        $idUsuario = session('id_usuario') ?? session('usuario_id');

        if (!$idUsuario) {
            return null;
        }

        $usuario = Usuario::where(
            'id_usuario',
            $idUsuario
        )->first();

        if (!$usuario) {
            session()->forget([
                'id_usuario',
                'usuario_id',
                'usuario_nome',
                'usuario_email',
                'usuario_tipo',
                'usuario_logado',
            ]);
        }

        return $usuario;
    }


    // =========================================================
    // 2. NORMALIZAR STATUS
    // =========================================================

    private function normalizarStatus(?string $status): string
    {
        return Str::ascii(
            mb_strtolower(trim((string) $status))
        );
    }


    // =========================================================
    // 3. EXIBIR DETALHES DO LIVRO
    // =========================================================

    public function livro($id)
    {
        $livro = Livro::where(
            'id_livro',
            $id
        )->firstOrFail();

        // Verificar reservas pendentes ou aprovadas.
        $reservaAtiva = $livro->reservasAtivas()->exists();

        // Verificar disponibilidade.
        $status = $this->normalizarStatus(
            $livro->status_livro
        );

        $podeReservar =
            $status === 'disponivel' &&
            !$reservaAtiva;

        // Preparar URL da capa.
        $capaUrl = $this->urlArquivo(
            $livro->capa_livro
        );

        // Organizar informações cadastrais.
        $dadosCadastro = $this->montarDadosCadastro(
            $livro
        );

        return view(
            'usuario.livros.show',
            compact(
                'livro',
                'capaUrl',
                'dadosCadastro',
                'reservaAtiva',
                'podeReservar'
            )
        );
    }


    // =========================================================
    // 4. MONTAR URL DA CAPA DO LIVRO
    // =========================================================

    private function urlArquivo(?string $arquivo): ?string
    {
        if (empty($arquivo)) {
            return null;
        }

        $arquivo = trim(
            str_replace('\\', '/', $arquivo)
        );

        // Arquivo externo.
        if (Str::startsWith($arquivo, [
            'http://',
            'https://'
        ])) {
            return $arquivo;
        }

        $arquivo = ltrim($arquivo, '/');

        // Arquivo dentro de public/storage.
        if (Str::startsWith($arquivo, 'storage/')) {
            return asset($arquivo);
        }

        // Remover prefixo public/.
        if (Str::startsWith($arquivo, 'public/')) {
            $arquivo = substr($arquivo, 7);
        }

        // Verificar no armazenamento público.
        if (Storage::disk('public')->exists($arquivo)) {
            return Storage::disk('public')->url($arquivo);
        }

        // Verificar diretamente na pasta public.
        if (file_exists(public_path($arquivo))) {
            return asset($arquivo);
        }

        return Storage::disk('public')->url($arquivo);
    }


    // =========================================================
    // 5. ORGANIZAR INFORMAÇÕES CADASTRAIS
    // =========================================================

    private function montarDadosCadastro(Livro $livro): array
    {
        $atributos = $livro->getAttributes();

        $campos = [
            'ISBN' => [
                'isbn_livro'
            ],

            'Editora' => [
                'editora_livro'
            ],

            'Número de páginas' => [
                'paginas_livro',
                'numero_paginas_livro'
            ],

            'Ano de publicação' => [
                'ano_publicacao_livro',
                'ano_livro'
            ],

            'Exemplares' => [
                'quantidade_exemplares_livro',
                'quantidade_livro'
            ],
        ];

        $dados = [];

        foreach ($campos as $rotulo => $possiveisColunas) {

            foreach ($possiveisColunas as $coluna) {

                if (
                    array_key_exists($coluna, $atributos) &&
                    !is_null($atributos[$coluna]) &&
                    trim((string) $atributos[$coluna]) !== ''
                ) {
                    $dados[$rotulo] = $atributos[$coluna];

                    break;
                }
            }
        }

        return $dados;
    }


    // =========================================================
    // 6. LISTAR RESERVAS DO USUÁRIO
    // =========================================================

    public function index()
    {
        $usuario = $this->usuarioLogado();

        if (!$usuario) {
            return redirect()
                ->route('login')
                ->with('error', 'Faça login para consultar suas reservas.');
        }

        $reservas = Reserva::with('livro')
            ->where('id_usuario', $usuario->id_usuario)
            ->orderByDesc('data_reserva')
            ->paginate(10);

        return view(
            'usuario.reservas.index',
            compact('reservas')
        );
    }


    // =========================================================
    // 7. EXIBIR MINHAS RESERVAS
    // =========================================================

    public function minhasReservas()
    {
        return $this->index();
    }


    // =========================================================
    // 8. EXIBIR HISTÓRICO DE EMPRÉSTIMOS E RESERVAS
    // =========================================================

    public function historico()
    {
        /*
        |--------------------------------------------------------------------------
        | 8.1. IDENTIFICAR USUÁRIO AUTENTICADO
        |--------------------------------------------------------------------------
        */

        $usuario = $this->usuarioLogado();

        if (!$usuario) {
            return redirect()
                ->route('login')
                ->with('error', 'Faça login para consultar seu histórico.');
        }


        /*
        |--------------------------------------------------------------------------
        | 8.2. BUSCAR EMPRÉSTIMOS DO USUÁRIO
        |--------------------------------------------------------------------------
        |
        | Busca os empréstimos vinculados ao usuário autenticado.
        | O relacionamento livro permite carregar os dados das obras.
        |
        */

        $emprestimos = Emprestimo::with('livro')
            ->where('id_usuario', $usuario->id_usuario)
            ->orderByDesc('data_emprestimo')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 8.3. BUSCAR RESERVAS DO USUÁRIO
        |--------------------------------------------------------------------------
        |
        | Utiliza os campos confirmados no Model Reserva:
        | id_usuario, data_reserva e status_reserva.
        |
        */

        $reservas = Reserva::with('livro')
            ->where('id_usuario', $usuario->id_usuario)
            ->orderByDesc('data_reserva')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 8.4. FILTRAR SOMENTE RESERVAS PENDENTES
        |--------------------------------------------------------------------------
        */

        $reservasPendentes = $reservas->filter(function ($reserva) {

            $status = $this->normalizarStatus(
                $reserva->status_reserva
            );

            return $status === 'pendente';

        })->values();


        /*
        |--------------------------------------------------------------------------
        | 8.5. RETORNAR DADOS PARA A VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'usuario.historico',
            compact(
                'emprestimos',
                'reservasPendentes'
            )
        );
    }


    // =========================================================
    // 9. EXIBIR DETALHES DE UMA RESERVA
    // =========================================================

    public function show($id)
    {
        $usuario = $this->usuarioLogado();

        if (!$usuario) {
            return redirect()
                ->route('login')
                ->with('error', 'Faça login para consultar sua reserva.');
        }

        // Impedir acesso às reservas de outros usuários.
        $reserva = Reserva::with('livro')
            ->where('id_usuario', $usuario->id_usuario)
            ->findOrFail($id);

        return view(
            'usuario.reservas.show',
            compact('reserva')
        );
    }


    // =========================================================
    // 10. REGISTRAR RESERVA COM DATA DE RETIRADA
    // E DEVOLUÇÃO APÓS SETE DIAS
    // =========================================================

    public function store(Request $request, $id)
    {
        $usuario = $this->usuarioLogado();

        if (!$usuario) {
            return redirect()
                ->route('login')
                ->with('error', 'Faça login para reservar um livro.');
        }

        // Validar a data escolhida no calendário.
        $dados = $request->validate([
            'data_reserva' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],
        ], [
            'data_reserva.required' => 'Selecione a data da reserva.',
            'data_reserva.date_format' => 'Informe uma data válida.',
            'data_reserva.after_or_equal' => 'A data não pode ser anterior a hoje.',
        ]);

        // Data de retirada.
        $dataRetirada = Carbon::createFromFormat(
            'Y-m-d',
            $dados['data_reserva']
        )->startOfDay();

        // Devolução prevista após sete dias corridos.
        $dataDevolucao = $dataRetirada->copy()->addDays(7);

        // Registrar reserva em uma transação.
        $resultado = DB::transaction(function () use (
            $id,
            $usuario,
            $dataRetirada,
            $dataDevolucao
        ) {

            // Bloquear o livro durante a operação.
            $livro = Livro::where('id_livro', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Verificar disponibilidade.
            $status = $this->normalizarStatus(
                $livro->status_livro
            );

            if ($status !== 'disponivel') {
                return [
                    'sucesso' => false,
                    'mensagem' => 'Este livro não está disponível para reserva.'
                ];
            }

            // Verificar se existe reserva ativa.
            $reservaAtiva = $livro->reservasAtivas()->exists();

            if ($reservaAtiva) {
                return [
                    'sucesso' => false,
                    'mensagem' => 'Este livro já possui uma reserva ativa.'
                ];
            }

            // Criar a reserva.
            Reserva::create([
                'id_livro' => $livro->id_livro,
                'id_usuario' => $usuario->id_usuario,
                'data_reserva' => $dataRetirada,
                'data_devolucao' => $dataDevolucao->toDateString(),
                'status_reserva' => 'Pendente',
            ]);

            // Atualizar status do livro.
            $livro->status_livro = 'Reservado';
            $livro->save();

            return [
                'sucesso' => true,
                'mensagem' =>
                    'Reserva solicitada com sucesso! ' .
                    'Retirada: ' . $dataRetirada->format('d/m/Y') .
                    '. Devolução prevista: ' .
                    $dataDevolucao->format('d/m/Y') .
                    '. Prazo: 7 dias corridos.'
            ];
        });

        // Retornar para os detalhes do livro.
        return redirect()
            ->route('usuario.livros.show', $id)
            ->with(
                $resultado['sucesso'] ? 'success' : 'error',
                $resultado['mensagem']
            );
    }


    // =========================================================
    // 11. CANCELAR RESERVA
    // =========================================================

    public function cancelar($id)
    {
        $usuario = $this->usuarioLogado();

        if (!$usuario) {
            return redirect()
                ->route('login')
                ->with('error', 'Faça login para cancelar sua reserva.');
        }

        $reservaInicial = Reserva::where(
            'id_reserva',
            $id
        )
            ->where('id_usuario', $usuario->id_usuario)
            ->firstOrFail();

        $resultado = DB::transaction(function () use (
            $id,
            $usuario,
            $reservaInicial
        ) {

            // Bloquear o livro primeiro.
            $livro = Livro::where(
                'id_livro',
                $reservaInicial->id_livro
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Recuperar a reserva do próprio usuário.
            $reserva = Reserva::where(
                'id_reserva',
                $id
            )
                ->where('id_usuario', $usuario->id_usuario)
                ->lockForUpdate()
                ->firstOrFail();

            $status = $this->normalizarStatus(
                $reserva->status_reserva
            );

            // Somente reservas pendentes podem ser canceladas.
            if ($status !== 'pendente') {
                return [
                    'sucesso' => false,
                    'mensagem' => 'Somente reservas pendentes podem ser canceladas.'
                ];
            }

            // Atualizar reserva.
            $reserva->status_reserva = 'Cancelada';
            $reserva->save();

            // Verificar outras reservas ativas.
            $outraReservaAtiva = $livro->reservasAtivas()->exists();

            // Atualizar disponibilidade do livro.
            $livro->status_livro = $outraReservaAtiva
                ? 'Reservado'
                : 'Disponível';

            $livro->save();

            return [
                'sucesso' => true,
                'mensagem' => 'Reserva cancelada com sucesso.'
            ];
        });

        return redirect()
            ->route('usuario.reservas.index')
            ->with(
                $resultado['sucesso'] ? 'success' : 'error',
                $resultado['mensagem']
            );
    }


    // =========================================================
    // 12. VERIFICAR DISPONIBILIDADE DO LIVRO
    // =========================================================

    public function verificarDisponibilidade($id)
    {
        $usuario = $this->usuarioLogado();

        if (!$usuario) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Usuário não autenticado.'
            ], 401);
        }

        $livro = Livro::where(
            'id_livro',
            $id
        )->first();

        if (!$livro) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Livro não encontrado.'
            ], 404);
        }

        $reservaAtiva = $livro->reservasAtivas()->exists();

        $disponivel =
            $this->normalizarStatus($livro->status_livro) === 'disponivel'
            && !$reservaAtiva;

        return response()->json([
            'sucesso' => true,
            'disponivel' => $disponivel,
            'status' => $livro->status_livro,
            'mensagem' => $disponivel
                ? 'Livro disponível para reserva.'
                : 'Livro indisponível para reserva.'
        ]);
    }
}
