<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UsuarioTccs extends Controller
{
    // ============================================================
    // 1. VERIFICAR COLUNAS
    // ============================================================

    private function colunaExiste(string $tabela, string $coluna): bool
    {
        return Schema::hasTable($tabela)
            && Schema::hasColumn($tabela, $coluna);
    }


    // ============================================================
    // 2. EXIBIR BIBLIOTECA GERAL
    // ============================================================

    public function index()
    {
        // --------------------------------------------------------
        // LIVROS
        // --------------------------------------------------------

        $totalLivros = 0;

        $livrosPopulares = collect();

        if (Schema::hasTable('livros')) {

            // Quantidade total de livros
            $totalLivros = DB::table('livros')->count();

            // Consultar livros cadastrados
            $query = DB::table('livros');

            // Ordenar pela avaliação, quando disponível
            if ($this->colunaExiste('livros', 'avaliacao_livro')) {
                $query->orderByDesc('avaliacao_livro');
            }

            // Ordenar pelo identificador como critério secundário
            if ($this->colunaExiste('livros', 'id_livro')) {
                $query->orderByDesc('id_livro');
            }

            // Recuperar até 8 livros
            $livrosPopulares = $query
                ->limit(8)
                ->get();
        }


        // --------------------------------------------------------
        // TCCS CADASTRADOS
        // --------------------------------------------------------

        $tccs = collect();

        $destaques = collect();

        if (Schema::hasTable('tccs')) {

            $queryTccs = DB::table('tccs');

            // Ordenar pelos TCCs mais recentes
            if ($this->colunaExiste('tccs', 'id_tcc')) {
                $queryTccs->orderByDesc('id_tcc');
            } elseif ($this->colunaExiste('tccs', 'created_at')) {
                $queryTccs->orderByDesc('created_at');
            }

            // Recuperar os registros cadastrados
            $tccs = $queryTccs->get();

            // Verificar se existe uma coluna de destaque
            $colunaDestaque = null;

            foreach ([
                'destaque_tcc',
                'destaque',
                'is_destaque'
            ] as $coluna) {

                if ($this->colunaExiste('tccs', $coluna)) {
                    $colunaDestaque = $coluna;
                    break;
                }
            }

            if ($colunaDestaque) {

                // Exibir somente TCCs marcados como destaque
                $destaques = DB::table('tccs')
                    ->where($colunaDestaque, 1)
                    ->orderByDesc('id_tcc')
                    ->limit(6)
                    ->get();

            } else {

                // Sem coluna de destaque:
                // exibir os 3 TCCs mais recentes.
                $destaques = $tccs->take(3);
            }
        }


        // --------------------------------------------------------
        // ENVIAR DADOS PARA A VIEW
        // --------------------------------------------------------

        return view('usuario.biblioteca', compact(
            'totalLivros',
            'livrosPopulares',
            'tccs',
            'destaques'
        ));
    }
}
