<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UsuarioBiblioteca extends Controller
{
    // ============================================================
    // BIBLIOTECA GERAL
    // ============================================================

    public function index()
    {
        // Inicializar variáveis
        $totalLivros = 0;
        $livrosPopulares = collect();
        $tccs = collect();
        $destaques = collect();

        // ========================================================
        // 1. CONSULTAR LIVROS
        // ========================================================

        if (Schema::hasTable('livros')) {

            $query = Livro::query();

            // Ordenar pela avaliação
            if (Schema::hasColumn('livros', 'avaliacao_livro')) {
                $query->orderByDesc('avaliacao_livro');
            }

            // Recuperar livros
            $livrosPopulares = $query->get();

            // Total de livros cadastrados
            $totalLivros = $livrosPopulares->count();
        }

        // ========================================================
        // 2. CONSULTAR TCCs
        // ========================================================

        if (Schema::hasTable('tccs')) {

            $queryTccs = DB::table('tccs');

            if (Schema::hasColumn('tccs', 'id_tcc')) {
                $queryTccs->orderByDesc('id_tcc');
            }

            $tccs = $queryTccs->get();

            // Verificar coluna de destaque
            $colunaDestaque = null;

            foreach ([
                'destaque_tcc',
                'destaque',
                'is_destaque'
            ] as $coluna) {

                if (Schema::hasColumn('tccs', $coluna)) {
                    $colunaDestaque = $coluna;
                    break;
                }
            }

            // Selecionar TCCs destacados
            if ($colunaDestaque) {

                $destaques = DB::table('tccs')
                    ->where($colunaDestaque, 1)
                    ->orderByDesc('id_tcc')
                    ->limit(6)
                    ->get();

            } else {

                // Sem coluna de destaque, mostrar os mais recentes
                $destaques = $tccs->take(3);
            }
        }

        // ========================================================
        // 3. RETORNAR PARA A VIEW
        // ========================================================

        return view('usuario.biblioteca', compact(
            'totalLivros',
            'livrosPopulares',
            'tccs',
            'destaques'
        ));
    }
}

