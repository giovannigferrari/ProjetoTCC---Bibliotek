<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. IDENTIFICAR O USUÁRIO CONECTADO
    |--------------------------------------------------------------------------
    */

    private function obterIdUsuario(): ?int
    {
        // Recuperar identificador específico do usuário.
        $id = session('usuario_id')
            ?? session('id_usuario');

        // Recuperar ID armazenado no objeto da sessão.
        if (!$id) {

            $usuarioSessao = session('usuario');

            if (is_numeric($usuarioSessao)) {

                $id = $usuarioSessao;

            } else {

                $id = data_get($usuarioSessao, 'id_usuario');

            }
        }

        // Verificar autenticação Laravel.
        if (!$id && Auth::check()) {

            $usuarioAuth = Auth::user();

            if (
                method_exists($usuarioAuth, 'getTable') &&
                $usuarioAuth->getTable() === 'usuarios'
            ) {

                $id = $usuarioAuth->id_usuario
                    ?? $usuarioAuth->getKey();

            }
        }

        if (!is_numeric($id) || (int) $id <= 0) {
            return null;
        }

        return (int) $id;
    }


    /*
    |--------------------------------------------------------------------------
    | 2. CARREGAR PÁGINA INICIAL
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | 2.1. BUSCAR LIVROS
        |--------------------------------------------------------------------------
        */

        $livros = Livro::query()
            ->orderBy('titulo_livro')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 2.2. IDENTIFICAR USUÁRIO
        |--------------------------------------------------------------------------
        */

        $idUsuario = $this->obterIdUsuario();


        /*
        |--------------------------------------------------------------------------
        | 2.3. BUSCAR FAVORITOS DO USUÁRIO
        |--------------------------------------------------------------------------
        |
        | Cada usuário possui sua própria lista de favoritos.
        | Os IDs serão utilizados no Blade para preencher
        | o coração dos livros já favoritados.
        |
        */

        $livrosFavoritadosIds = [];

        if (
            $idUsuario !== null &&
            Schema::hasTable('favoritos') &&
            Schema::hasColumn('favoritos', 'id_usuario') &&
            Schema::hasColumn('favoritos', 'id_livro')
        ) {

            $livrosFavoritadosIds = DB::table('favoritos')
                ->where('id_usuario', $idUsuario)
                ->pluck('id_livro')
                ->map(function ($id) {
                    return (int) $id;
                })
                ->all();

        }


        /*
        |--------------------------------------------------------------------------
        | 2.4. CONFIGURAR CARROSSEL PRINCIPAL
        |--------------------------------------------------------------------------
        */

        $slides = [

            [
                'titulo' => 'Bem-vindo à BIBLIO-TEK',
                'texto' => 'Explore nosso acervo digital e descubra novas oportunidades de conhecimento.',
                'botao' => 'Explorar acervo',
                'link' => '#acervo',
                'cor' => '#EA580C',
                'imagem' => null,
            ],

            [
                'titulo' => 'Conhecimento ao seu alcance',
                'texto' => 'Encontre livros de diferentes categorias e amplie seus conhecimentos.',
                'botao' => 'Ver categorias',
                'link' => '#acervo',
                'cor' => '#2563EB',
                'imagem' => null,
            ],

            [
                'titulo' => 'Explore nossa biblioteca',
                'texto' => 'Consulte títulos, autores e avaliações dos livros disponíveis.',
                'botao' => 'Conhecer livros',
                'link' => '#acervo',
                'cor' => '#059669',
                'imagem' => null,
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | 2.5. RESUMOS DA BIBLIOTECA
        |--------------------------------------------------------------------------
        */

        $totalLivros = $livros->count();

        // Normalizar o status para aceitar versões com ou sem acento.
        $livrosDisponiveis = $livros
            ->filter(function ($livro) {

                $status = Str::lower(
                    Str::ascii(
                        trim((string) $livro->status_livro)
                    )
                );

                return $status === 'disponivel';

            })
            ->count();

        $totalCategorias = $livros
            ->pluck('categoria_livro')
            ->filter()
            ->map(function ($categoria) {
                return trim((string) $categoria);
            })
            ->filter()
            ->unique()
            ->count();


        $resumos = [

            [
                'titulo' => 'Livros cadastrados',
                'valor' => $totalLivros,
                'icone' => 'bi-book',
                'cor' => '#4F46E5',
                'fundo' => '#EEF2FF',
            ],

            [
                'titulo' => 'Livros disponíveis',
                'valor' => $livrosDisponiveis,
                'icone' => 'bi-bookmark-check',
                'cor' => '#059669',
                'fundo' => '#ECFDF5',
            ],

            [
                'titulo' => 'Categorias disponíveis',
                'valor' => $totalCategorias,
                'icone' => 'bi-grid',
                'cor' => '#EA580C',
                'fundo' => '#FFF7ED',
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | 2.6. AGRUPAR LIVROS POR CATEGORIA
        |--------------------------------------------------------------------------
        */

        $livrosPorCategoria = $livros
            ->groupBy(function ($livro) {

                $categoria = trim(
                    (string) $livro->categoria_livro
                );

                return $categoria !== ''
                    ? $categoria
                    : 'Outros';

            });


        /*
        |--------------------------------------------------------------------------
        | 2.7. ENVIAR DADOS PARA A VIEW
        |--------------------------------------------------------------------------
        */

        return view('home', compact(

            'livros',

            'slides',

            'resumos',

            'livrosPorCategoria',

            'livrosFavoritadosIds'

        ));
    }
}
