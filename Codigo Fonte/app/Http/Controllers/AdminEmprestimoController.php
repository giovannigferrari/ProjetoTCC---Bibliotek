<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Livro;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminEmprestimoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. LISTAR AGENDAMENTOS E EMPRÉSTIMOS
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | AGENDAMENTOS QUE AGUARDAM ENTREGA
        |--------------------------------------------------------------------------
        */

        $statusFinalizadosReserva = $this->statusFinalizadosReserva();

        $agendamentos = Reserva::with([
                'livro',
                'usuario',
            ])
            ->orderByDesc('data_reserva')
            ->orderByDesc('id_reserva')
            ->get()
            ->filter(function ($reserva) use (
                $statusFinalizadosReserva
            ) {

                $status = $this->normalizarStatus(
                    $reserva->status_reserva
                );

                return !in_array(
                    $status,
                    $statusFinalizadosReserva,
                    true
                );

            })
            ->values();


        /*
        |--------------------------------------------------------------------------
        | TODOS OS EMPRÉSTIMOS
        |--------------------------------------------------------------------------
        |
        | Mantemos o histórico completo para os indicadores.
        | O Blade apresenta somente os empréstimos em aberto.
        |
        */

        $emprestimos = Emprestimo::with([
                'livro',
                'usuario',
            ])
            ->orderByDesc('data_emprestimo')
            ->orderByDesc('id_emprestimo')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | ENVIAR PARA A VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.emprestimos', [
            'agendamentos' => $agendamentos,
            'emprestimos' => $emprestimos,
            'prazoPadrao' => 7,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 2. CONFIRMAR ENTREGA DO LIVRO
    |--------------------------------------------------------------------------
    */

    public function confirmarEntrega(Request $request, $id)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDAR PRAZO
        |--------------------------------------------------------------------------
        */

        $dados = $request->validate([
            'prazo_dias' => [
                'required',
                'integer',
                'min:1',
                'max:90',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | PROCESSAR CONFIRMAÇÃO
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($id, $dados) {

            /*
            | Localizar e bloquear reserva.
            */

            $reserva = Reserva::where(
                'id_reserva',
                $id
            )
                ->lockForUpdate()
                ->firstOrFail();


            /*
            | Verificar status permitido.
            */

            $status = $this->normalizarStatus(
                $reserva->status_reserva
            );

            $statusPermitidos = [
                'pendente',
                'aprovada',
                'aprovado',
                'confirmada',
                'confirmado',
                'agendada',
                'aguardando retirada',
            ];

            if (!in_array($status, $statusPermitidos, true)) {

                throw ValidationException::withMessages([
                    'reserva' => 'Esta reserva não está disponível para confirmação de entrega.',
                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | BLOQUEAR LIVRO
            |--------------------------------------------------------------------------
            */

            $livro = Livro::where(
                'id_livro',
                $reserva->id_livro
            )
                ->lockForUpdate()
                ->firstOrFail();


            /*
            |--------------------------------------------------------------------------
            | VERIFICAR EMPRÉSTIMOS ATIVOS DO LIVRO
            |--------------------------------------------------------------------------
            */

            $statusFinalizadosEmprestimo = $this->statusFinalizadosEmprestimo();

            $emprestimosExistentes = Emprestimo::where(
                'id_livro',
                $reserva->id_livro
            )
                ->whereNull('data_devolucao')
                ->get();

            $existeEmprestimoAtivo = $emprestimosExistentes
                ->contains(function ($emprestimo) use (
                    $statusFinalizadosEmprestimo
                ) {

                    $statusEmprestimo = $this->normalizarStatus(
                        $emprestimo->status_emprestimo
                    );

                    return !in_array(
                        $statusEmprestimo,
                        $statusFinalizadosEmprestimo,
                        true
                    );

                });

            if ($existeEmprestimoAtivo) {

                throw ValidationException::withMessages([
                    'reserva' => 'Este livro já possui um empréstimo ativo.',
                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | DEFINIR DATA INICIAL E FINAL
            |--------------------------------------------------------------------------
            */

            $dataInicio = today();

            $dataFim = $dataInicio->copy()->addDays(
                (int) $dados['prazo_dias']
            );


            /*
            |--------------------------------------------------------------------------
            | CADASTRAR EMPRÉSTIMO
            |--------------------------------------------------------------------------
            */

            Emprestimo::create([
                'id_usuario' => $reserva->id_usuario,
                'id_livro' => $reserva->id_livro,
                'data_emprestimo' => $dataInicio->toDateString(),
                'data_prevista_devolucao' => $dataFim->toDateString(),
                'data_devolucao' => null,
                'status_emprestimo' => 'Em andamento',
            ]);


            /*
            |--------------------------------------------------------------------------
            | ATUALIZAR RESERVA
            |--------------------------------------------------------------------------
            */

            $reserva->status_reserva = 'Emprestada';
            $reserva->save();


            /*
            |--------------------------------------------------------------------------
            | ATUALIZAR STATUS DO LIVRO
            |--------------------------------------------------------------------------
            */

            $livro->status_livro = 'Emprestado';
            $livro->save();

        });


        /*
        |--------------------------------------------------------------------------
        | MENSAGEM DE CONFIRMAÇÃO
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('admin.emprestimos')
            ->with(
                'success',
                'Entrega confirmada! O empréstimo foi iniciado por ' .
                $dados['prazo_dias'] .
                ' dias.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 3. REGISTRAR DEVOLUÇÃO
    |--------------------------------------------------------------------------
    |
    | Salva a data e o horário reais da devolução.
    | Após o redirecionamento, o Blade não apresenta mais esse
    | empréstimo na tabela de empréstimos em aberto.
    |
    */

    public function devolver(Request $request, $id)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDAR FORMULÁRIO
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'acao' => 'required|in:devolver',
        ]);


        /*
        |--------------------------------------------------------------------------
        | PROCESSAR DEVOLUÇÃO
        |--------------------------------------------------------------------------
        */

        $resultado = DB::transaction(function () use ($id) {

            /*
            | Localizar e bloquear empréstimo.
            */

            $emprestimo = Emprestimo::where(
                'id_emprestimo',
                $id
            )
                ->lockForUpdate()
                ->firstOrFail();


            /*
            | Verificar se já foi devolvido.
            */

            $statusAtual = $this->normalizarStatus(
                $emprestimo->status_emprestimo
            );

            if (
                $emprestimo->data_devolucao ||
                in_array(
                    $statusAtual,
                    ['devolvido', 'devolvida'],
                    true
                )
            ) {
                return 'ja_devolvido';
            }


            /*
            | Impedir devolução de registros encerrados.
            */

            if (
                in_array(
                    $statusAtual,
                    $this->statusEmprestimoNaoAtivo(),
                    true
                )
            ) {
                return 'nao_ativo';
            }


            /*
            |--------------------------------------------------------------------------
            | LOCALIZAR LIVRO
            |--------------------------------------------------------------------------
            */

            $livro = Livro::where(
                'id_livro',
                $emprestimo->id_livro
            )
                ->lockForUpdate()
                ->firstOrFail();


            /*
            |--------------------------------------------------------------------------
            | REGISTRAR DEVOLUÇÃO
            |--------------------------------------------------------------------------
            */

            $emprestimo->data_devolucao = now();

            $emprestimo->status_emprestimo = 'Devolvido';

            $emprestimo->save();


            /*
            |--------------------------------------------------------------------------
            | VERIFICAR OUTROS EMPRÉSTIMOS ATIVOS
            |--------------------------------------------------------------------------
            */

            $statusFinalizadosEmprestimo = $this->statusFinalizadosEmprestimo();

            $outrosEmprestimos = Emprestimo::where(
                'id_livro',
                $emprestimo->id_livro
            )
                ->where(
                    'id_emprestimo',
                    '<>',
                    $emprestimo->id_emprestimo
                )
                ->whereNull('data_devolucao')
                ->get();

            $outroEmprestimoAtivo = $outrosEmprestimos
                ->contains(function ($outro) use (
                    $statusFinalizadosEmprestimo
                ) {

                    $statusOutro = $this->normalizarStatus(
                        $outro->status_emprestimo
                    );

                    return !in_array(
                        $statusOutro,
                        $statusFinalizadosEmprestimo,
                        true
                    );

                });


            /*
            |--------------------------------------------------------------------------
            | VERIFICAR RESERVAS ATIVAS
            |--------------------------------------------------------------------------
            */

            $statusFinalizadosReserva = $this->statusFinalizadosReserva();

            $reservasDoLivro = Reserva::where(
                'id_livro',
                $emprestimo->id_livro
            )
                ->get();

            $reservaAtiva = $reservasDoLivro
                ->contains(function ($reserva) use (
                    $statusFinalizadosReserva
                ) {

                    $statusReserva = $this->normalizarStatus(
                        $reserva->status_reserva
                    );

                    return !in_array(
                        $statusReserva,
                        $statusFinalizadosReserva,
                        true
                    );

                });


            /*
            |--------------------------------------------------------------------------
            | ATUALIZAR DISPONIBILIDADE DO LIVRO
            |--------------------------------------------------------------------------
            |
            | Prioridade:
            | 1. Outro empréstimo ativo: Emprestado
            | 2. Reserva ativa: Reservado
            | 3. Sem movimentações: Disponível
            |
            */

            if ($outroEmprestimoAtivo) {

                $livro->status_livro = 'Emprestado';

            } elseif ($reservaAtiva) {

                $livro->status_livro = 'Reservado';

            } else {

                $livro->status_livro = 'Disponível';

            }

            $livro->save();


            /*
            |--------------------------------------------------------------------------
            | DEVOLUÇÃO CONCLUÍDA
            |--------------------------------------------------------------------------
            */

            return 'sucesso';

        });


        /*
        |--------------------------------------------------------------------------
        | MENSAGENS
        |--------------------------------------------------------------------------
        */

        if ($resultado === 'ja_devolvido') {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Este empréstimo já possui uma devolução registrada.'
                );
        }

        if ($resultado === 'nao_ativo') {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Este empréstimo está encerrado e não pode receber uma nova devolução.'
                );
        }


        return redirect()
            ->route('admin.emprestimos')
            ->with(
                'success',
                'Devolução registrada com sucesso! O livro foi devolvido à biblioteca.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 4. NORMALIZAR STATUS
    |--------------------------------------------------------------------------
    */

    private function normalizarStatus($status): string
    {
        return Str::lower(
            trim(
                Str::ascii((string) $status)
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 5. STATUS FINAIS DE EMPRÉSTIMO
    |--------------------------------------------------------------------------
    */

    private function statusFinalizadosEmprestimo(): array
    {
        return [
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
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | 6. STATUS NÃO ATIVOS DE EMPRÉSTIMO
    |--------------------------------------------------------------------------
    */

    private function statusEmprestimoNaoAtivo(): array
    {
        return [
            'cancelado',
            'cancelada',
            'encerrado',
            'encerrada',
            'finalizado',
            'finalizada',
            'concluido',
            'concluida',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | 7. STATUS FINAIS DE RESERVA
    |--------------------------------------------------------------------------
    */

    private function statusFinalizadosReserva(): array
    {
        return [
            'cancelada',
            'cancelado',
            'recusada',
            'recusado',
            'concluida',
            'concluido',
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
    }
}
