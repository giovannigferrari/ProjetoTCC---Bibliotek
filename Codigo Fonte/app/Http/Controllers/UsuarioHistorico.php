<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Emprestimo;
use App\Models\Reserva;
use Illuminate\Support\Str;

class UsuarioHistorico extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | 1. IDENTIFICAR USUÁRIO CONECTADO
        |--------------------------------------------------------------------------
        */

        $idUsuario = session('id_usuario');
        $usuario = Usuario::find($idUsuario);

        if (!$usuario) {
            abort(401, 'Usuário não autenticado.');
        }

        /*
        |--------------------------------------------------------------------------
        | 2. NORMALIZAR STATUS
        |--------------------------------------------------------------------------
        */

        $normalizarStatus = static function ($status) {
            return Str::lower(
                trim(Str::ascii((string) $status))
            );
        };

        /*
        |--------------------------------------------------------------------------
        | 3. BUSCAR TODOS OS EMPRÉSTIMOS DO USUÁRIO
        |--------------------------------------------------------------------------
        |
        | Os registros devolvidos não são excluídos do banco. Eles são apenas
        | separados da coleção que será exibida como empréstimos em aberto.
        |
        */

        $todosEmprestimos = Emprestimo::with('livro')
            ->where('id_usuario', $usuario->id_usuario)
            ->orderByDesc('data_emprestimo')
            ->orderByDesc('id_emprestimo')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 4. IDENTIFICAR EMPRÉSTIMOS DEVOLVIDOS
        |--------------------------------------------------------------------------
        |
        | Considera devolvido quando existe data_devolucao ou quando o status
        | estiver marcado como devolvido/devolvida.
        |
        */

        $foiDevolvido = static function ($emprestimo) use ($normalizarStatus) {
            $status = $normalizarStatus(
                data_get($emprestimo, 'status_emprestimo')
            );

            return !empty(data_get($emprestimo, 'data_devolucao'))
                || in_array($status, ['devolvido', 'devolvida'], true);
        };

        $emprestimosDevolvidos = $todosEmprestimos
            ->filter($foiDevolvido)
            ->values();

        $emprestimosAbertos = $todosEmprestimos
            ->reject($foiDevolvido)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 5. BUSCAR RESERVAS DO USUÁRIO
        |--------------------------------------------------------------------------
        */

        $reservas = Reserva::with('livro')
            ->where('id_usuario', $usuario->id_usuario)
            ->orderByDesc('data_reserva')
            ->orderByDesc('id_reserva')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 6. IDENTIFICAR RESERVAS FINALIZADAS
        |--------------------------------------------------------------------------
        */

        $statusFinalizados = [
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

        /*
        |--------------------------------------------------------------------------
        | 7. FILTRAR RESERVAS PENDENTES
        |--------------------------------------------------------------------------
        */

        $reservasPendentes = $reservas
            ->filter(function ($reserva) use ($normalizarStatus, $statusFinalizados) {
                $status = $normalizarStatus(
                    data_get($reserva, 'status_reserva')
                );

                return !in_array($status, $statusFinalizados, true);
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 8. ENVIAR DADOS PARA A VIEW
        |--------------------------------------------------------------------------
        */

        return view('usuario.historico', [
            'usuario' => $usuario,
            'emprestimos' => $emprestimosAbertos,
            'totalDevolvidos' => $emprestimosDevolvidos->count(),
            'reservasPendentes' => $reservasPendentes,
        ]);
    }
}
