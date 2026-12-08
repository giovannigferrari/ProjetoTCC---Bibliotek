<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminHomeController extends Controller
{
    // ============================================================
    // 1. VERIFICAR SE UMA COLUNA EXISTE
    // ============================================================

    private function colunaExistente(string $tabela, array $opcoes): ?string
    {
        if (!Schema::hasTable($tabela)) {
            return null;
        }

        foreach ($opcoes as $coluna) {
            if (Schema::hasColumn($tabela, $coluna)) {
                return $coluna;
            }
        }

        return null;
    }


    // ============================================================
    // 2. CONTAR REGISTROS POR PERÍODO
    // ============================================================

    private function contarNoPeriodo(
        string $tabela,
        ?string $colunaData,
        string $periodo
    ): int {
        if (
            !Schema::hasTable($tabela) ||
            !$colunaData
        ) {
            return 0;
        }

        $query = DB::table($tabela);

        if ($periodo === 'mes') {
            $query->whereBetween($colunaData, [
                now()->startOfMonth(),
                now()->endOfMonth()
            ]);
        } elseif ($periodo === 'hoje') {
            $query->whereDate($colunaData, today());
        } else {
            return 0;
        }

        return $query->count();
    }


    // ============================================================
    // 3. CONTAR REGISTROS POR STATUS
    // ============================================================

    private function contarPorStatus(
        string $tabela,
        ?string $colunaStatus,
        array $status,
        ?string $colunaData = null,
        ?string $periodo = null
    ): int {
        if (
            !Schema::hasTable($tabela) ||
            !$colunaStatus
        ) {
            return 0;
        }

        $query = DB::table($tabela)
            ->whereIn(
                DB::raw('LOWER(`' . $colunaStatus . '`)'),
                array_map('mb_strtolower', $status)
            );

        if ($periodo === 'mes') {
            if (!$colunaData) {
                return 0;
            }

            $query->whereBetween($colunaData, [
                now()->startOfMonth(),
                now()->endOfMonth()
            ]);
        }

        if ($periodo === 'hoje') {
            if (!$colunaData) {
                return 0;
            }

            $query->whereDate($colunaData, today());
        }

        return $query->count();
    }


    // ============================================================
    // 4. DASHBOARD ADMINISTRATIVO
    // ============================================================

    public function index()
    {
        // --------------------------------------------------------
        // LIVROS
        // --------------------------------------------------------

        $totalLivros = 0;
        $livrosMes = 0;
        $livrosPorCategoria = collect();

        if (Schema::hasTable('livros')) {

            $totalLivros = DB::table('livros')->count();

            $colunaDataLivro = $this->colunaExistente(
                'livros',
                ['data_cadastro', 'created_at']
            );

            $livrosMes = $this->contarNoPeriodo(
                'livros',
                $colunaDataLivro,
                'mes'
            );

            // Recuperar apenas as colunas existentes.
            $camposLivro = [
                'id_livro',
                'titulo_livro',
                'autor_livro',
                'categoria_livro',
                'status_livro',
                'favorito',
            ];

            $camposLivro = array_values(array_filter(
                $camposLivro,
                fn ($campo) => Schema::hasColumn('livros', $campo)
            ));

            $queryLivros = DB::table('livros')
                ->select($camposLivro);

            if (Schema::hasColumn('livros', 'categoria_livro')) {
                $queryLivros->orderBy('categoria_livro');
            }

            if (Schema::hasColumn('livros', 'titulo_livro')) {
                $queryLivros->orderBy('titulo_livro');
            }

            $livros = $queryLivros->get();

            // Agrupar os livros por categoria.
            $livrosPorCategoria = $livros->groupBy(
                fn ($livro) => $livro->categoria_livro ?: 'Geral'
            );
        }


        // --------------------------------------------------------
        // EMPRÉSTIMOS
        // --------------------------------------------------------

        $emprestimosAtivos = 0;
        $emprestimosHoje = 0;

        $tabelaEmprestimos = 'emprestimos';

        if (Schema::hasTable($tabelaEmprestimos)) {

            $colunaStatusEmprestimo = $this->colunaExistente(
                $tabelaEmprestimos,
                ['status_emprestimo', 'status']
            );

            $colunaDataEmprestimo = $this->colunaExistente(
                $tabelaEmprestimos,
                [
                    'data_emprestimo',
                    'data_retirada',
                    'created_at'
                ]
            );

            $emprestimosAtivos = $this->contarPorStatus(
                $tabelaEmprestimos,
                $colunaStatusEmprestimo,
                [
                    'ativo',
                    'ativa',
                    'emprestado',
                    'em andamento'
                ]
            );

            $emprestimosHoje = $this->contarNoPeriodo(
                $tabelaEmprestimos,
                $colunaDataEmprestimo,
                'hoje'
            );
        }


        // --------------------------------------------------------
        // PENDÊNCIAS
        // --------------------------------------------------------

        $pendencias = 0;
        $pendenciasResolvidasMes = 0;

        $tabelaPendencias = Schema::hasTable('pendencias')
            ? 'pendencias'
            : (Schema::hasTable('emprestimos') ? 'emprestimos' : null);

        if ($tabelaPendencias) {

            $colunaStatusPendencia = $this->colunaExistente(
                $tabelaPendencias,
                ['status_pendencia', 'status_emprestimo', 'status']
            );

            $colunaDataResolucao = $this->colunaExistente(
                $tabelaPendencias,
                [
                    'data_resolucao',
                    'data_devolucao'
                ]
            );

            $pendencias = $this->contarPorStatus(
                $tabelaPendencias,
                $colunaStatusPendencia,
                [
                    'pendente',
                    'atrasado',
                    'atrasada',
                    'vencido',
                    'vencida'
                ]
            );

            $pendenciasResolvidasMes = $this->contarPorStatus(
                $tabelaPendencias,
                $colunaStatusPendencia,
                [
                    'resolvido',
                    'resolvida',
                    'concluido',
                    'concluída',
                    'devolvido',
                    'devolvida'
                ],
                $colunaDataResolucao,
                'mes'
            );
        }


        // --------------------------------------------------------
        // TCCS
        // --------------------------------------------------------

        $totalTccs = 0;
        $tccsMes = 0;

        if (Schema::hasTable('tccs')) {

            $totalTccs = DB::table('tccs')->count();

            $colunaDataTcc = $this->colunaExistente(
                'tccs',
                [
                    'created_at',
                    'data_cadastro',
                    'data_envio'
                ]
            );

            $tccsMes = $this->contarNoPeriodo(
                'tccs',
                $colunaDataTcc,
                'mes'
            );
        }


        // --------------------------------------------------------
        // RESERVAS
        // --------------------------------------------------------

        $reservasAtivas = 0;
        $reservasHoje = 0;

        $tabelaReservas = null;

        foreach (['reservas', 'reserva', 'reservas_livros'] as $tabela) {

            if (Schema::hasTable($tabela)) {
                $tabelaReservas = $tabela;
                break;
            }
        }

        if ($tabelaReservas) {

            $colunaStatusReserva = $this->colunaExistente(
                $tabelaReservas,
                ['status_reserva', 'status']
            );

            $colunaDataReserva = $this->colunaExistente(
                $tabelaReservas,
                [
                    'data_reserva',
                    'created_at',
                    'data_cadastro'
                ]
            );

            $reservasAtivas = $this->contarPorStatus(
                $tabelaReservas,
                $colunaStatusReserva,
                [
                    'ativa',
                    'ativo',
                    'pendente',
                    'confirmada',
                    'reservada',
                    'reservado'
                ]
            );

            $reservasHoje = $this->contarNoPeriodo(
                $tabelaReservas,
                $colunaDataReserva,
                'hoje'
            );
        }


        // --------------------------------------------------------
        // ENVIAR INFORMAÇÕES PARA O DASHBOARD
        // --------------------------------------------------------

        return view('admin.home', compact(

            'totalLivros',
            'livrosMes',
            'livrosPorCategoria',

            'emprestimosAtivos',
            'emprestimosHoje',

            'pendencias',
            'pendenciasResolvidasMes',

            'totalTccs',
            'tccsMes',

            'reservasAtivas',
            'reservasHoje'

        ));
    }
}
