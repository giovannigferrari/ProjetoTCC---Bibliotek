
@extends('layouts.app')

@section('title', 'Histórico')

@php
    /*
    |--------------------------------------------------------------------------
    | 1. DADOS RECEBIDOS DO CONTROLLER
    |--------------------------------------------------------------------------
    */

    $emprestimos = collect($emprestimos ?? []);
    $reservasPendentes = collect($reservasPendentes ?? []);

    /*
    |--------------------------------------------------------------------------
    | 2. NORMALIZAÇÃO DE STATUS
    |--------------------------------------------------------------------------
    */

    $normalizarStatus = function ($status) {
        return \Illuminate\Support\Str::lower(
            trim(\Illuminate\Support\Str::ascii((string) $status))
        );
    };

    /*
    |--------------------------------------------------------------------------
    | 3. FORMATAÇÃO DE DATAS
    |--------------------------------------------------------------------------
    */

    $formatarData = function ($data, $formato = 'd/m/Y') {

        if (empty($data)) {
            return null;
        }

        try {
            return \Illuminate\Support\Carbon::parse($data)
                ->format($formato);
        } catch (\Throwable $e) {
            return null;
        }
    };

    /*
    |--------------------------------------------------------------------------
    | 4. VERIFICAR EMPRÉSTIMOS DEVOLVIDOS
    |--------------------------------------------------------------------------
    */

    $foiDevolvido = function ($emprestimo) use ($normalizarStatus) {

        $status = $normalizarStatus(
            data_get($emprestimo, 'status_emprestimo')
        );

        return !empty(data_get($emprestimo, 'data_devolucao'))
            || in_array($status, ['devolvido', 'devolvida'], true);
    };

    /*
    |--------------------------------------------------------------------------
    | 5. VERIFICAR EMPRÉSTIMOS ATRASADOS
    |--------------------------------------------------------------------------
    */

    $estaAtrasado = function ($emprestimo) use (
        $foiDevolvido,
        $normalizarStatus
    ) {

        if ($foiDevolvido($emprestimo)) {
            return false;
        }

        $status = $normalizarStatus(
            data_get($emprestimo, 'status_emprestimo')
        );

        if (in_array($status, ['atrasado', 'atrasada'], true)) {
            return true;
        }

        $dataPrevista = data_get(
            $emprestimo,
            'data_prevista_devolucao'
        );

        if (empty($dataPrevista)) {
            return false;
        }

        try {
            return \Illuminate\Support\Carbon::parse($dataPrevista)
                ->startOfDay()
                ->lt(today());
        } catch (\Throwable $e) {
            return false;
        }
    };

    /*
    |--------------------------------------------------------------------------
    | 6. INDICADORES DOS EMPRÉSTIMOS
    |--------------------------------------------------------------------------
    */

    $emAndamento = $emprestimos->filter(function ($emprestimo) use (
        $foiDevolvido,
        $estaAtrasado
    ) {
        return !$foiDevolvido($emprestimo)
            && !$estaAtrasado($emprestimo);
    });

    $atrasados = $emprestimos->filter(function ($emprestimo) use (
        $estaAtrasado
    ) {
        return $estaAtrasado($emprestimo);
    });

    $devolvidos = $emprestimos->filter(function ($emprestimo) use (
        $foiDevolvido
    ) {
        return $foiDevolvido($emprestimo);
    });

    /*
    |--------------------------------------------------------------------------
    | 7. LOCALIZAÇÃO DAS CAPAS
    |--------------------------------------------------------------------------
    */

    $urlArquivo = function ($arquivo) {

        if (empty($arquivo)) {
            return null;
        }

        if (\Illuminate\Support\Str::startsWith(
            $arquivo,
            ['http://', 'https://']
        )) {
            return $arquivo;
        }

        $arquivo = preg_replace(
            '#^(storage/|public/)#',
            '',
            ltrim($arquivo, '/')
        );

        return \Illuminate\Support\Facades\Storage::disk('public')
            ->url($arquivo);
    };

    /*
    |--------------------------------------------------------------------------
    | 8. APARÊNCIA DOS STATUS DAS RESERVAS
    |--------------------------------------------------------------------------
    */

    $classeStatusReserva = function ($status) use ($normalizarStatus) {

        $status = $normalizarStatus($status);

        if (in_array($status, [
            'aprovada',
            'aprovado',
            'confirmada',
            'confirmado',
            'disponivel',
        ], true)) {
            return 'bg-success-subtle text-success';
        }

        if (in_array($status, [
            'cancelada',
            'cancelado',
            'recusada',
            'recusado',
        ], true)) {
            return 'bg-danger-subtle text-danger';
        }

        return 'bg-warning-subtle text-warning';
    };

@endphp


@section('content')

<div class="d-flex min-vh-100 bg-light">

    {{-- SIDEBAR --}}

    <div class="position-sticky top-0 flex-shrink-0"
         style="height: 100vh;">

        @include('usuario.sidebar')

    </div>


    {{-- CONTEÚDO PRINCIPAL --}}

    <main class="flex-grow-1" style="min-width: 0;">

        {{-- NAVBAR --}}

        @include('usuario.navbar')


        <div class="container-fluid px-4 px-lg-5 py-4">

            {{-- =================================================
                 CABEÇALHO
            ================================================== --}}

            <div class="mb-4">

                <h2 class="fw-bold mb-2" style="color: #090D28;">
                    Meu Histórico
                </h2>

                <p class="text-secondary mb-0">
                    Acompanhe seus empréstimos, livros devolvidos
                    e solicitações de reservas da biblioteca.
                </p>

            </div>


            {{-- =================================================
                 INDICADORES DOS EMPRÉSTIMOS
            ================================================== --}}

            <div class="row g-3 mb-5">

                {{-- EM ANDAMENTO --}}

                <div class="col-12 col-md-4">

                    <div class="card border-0 shadow-sm rounded-4 h-100">

                        <div class="card-body p-4">

                            <div class="d-flex align-items-center justify-content-between">

                                <div>

                                    <p class="text-secondary mb-2">
                                        Em andamento
                                    </p>

                                    <h2 class="fw-bold mb-0"
                                        style="color: #090D28;">
                                        {{ $emAndamento->count() }}
                                    </h2>

                                    <small class="text-secondary">
                                        Livros com você
                                    </small>

                                </div>

                                <div class="rounded-3 p-3"
                                     style="background: #fff0e8;">

                                    <i class="bi bi-book-half fs-3"
                                       style="color: #ea580c;"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ATRASADOS --}}

                <div class="col-12 col-md-4">

                    <div class="card border-0 shadow-sm rounded-4 h-100">

                        <div class="card-body p-4">

                            <div class="d-flex align-items-center justify-content-between">

                                <div>

                                    <p class="text-secondary mb-2">
                                        Atrasados
                                    </p>

                                    <h2 class="fw-bold mb-0 text-danger">
                                        {{ $atrasados->count() }}
                                    </h2>

                                    <small class="text-secondary">
                                        Livros com devolução pendente
                                    </small>

                                </div>

                                <div class="rounded-3 p-3 bg-danger-subtle">

                                    <i class="bi bi-exclamation-circle fs-3 text-danger"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- DEVOLVIDOS --}}

                <div class="col-12 col-md-4">

                    <div class="card border-0 shadow-sm rounded-4 h-100">

                        <div class="card-body p-4">

                            <div class="d-flex align-items-center justify-content-between">

                                <div>

                                    <p class="text-secondary mb-2">
                                        Devolvidos
                                    </p>

                                    <h2 class="fw-bold mb-0 text-success">
                                        {{ $devolvidos->count() }}
                                    </h2>

                                    <small class="text-secondary">
                                        Livros já entregues
                                    </small>

                                </div>

                                <div class="rounded-3 p-3 bg-success-subtle">

                                    <i class="bi bi-check-circle fs-3 text-success"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 MEUS EMPRÉSTIMOS
            ================================================== --}}

            <div class="mb-5">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div>

                        <h4 class="fw-bold mb-1"
                            style="color: #090D28;">
                            Meus empréstimos
                        </h4>

                        <p class="text-secondary small mb-0">
                            Acompanhe os livros retirados na biblioteca.
                        </p>

                    </div>

                    <span class="badge rounded-pill px-3 py-2"
                          style="background: #fff0e8; color: #ea580c;">
                        {{ $emprestimos->count() }} registros
                    </span>

                </div>


                @forelse($emprestimos as $emprestimo)

                    @php

                        $livro = $emprestimo->livro;

                        $capaUrl = $urlArquivo(
                            data_get($livro, 'capa_livro')
                        );

                        $foiDevolvidoAtual = $foiDevolvido($emprestimo);
                        $estaAtrasadoAtual = $estaAtrasado($emprestimo);

                        $statusOriginal = trim(
                            (string) data_get(
                                $emprestimo,
                                'status_emprestimo'
                            )
                        );

                        $statusLabel = $foiDevolvidoAtual
                            ? 'Devolvido'
                            : (
                                $estaAtrasadoAtual
                                    ? 'Atrasado'
                                    : ($statusOriginal ?: 'Em andamento')
                            );

                        $statusClasse = $foiDevolvidoAtual
                            ? 'bg-success-subtle text-success'
                            : (
                                $estaAtrasadoAtual
                                    ? 'bg-danger-subtle text-danger'
                                    : 'bg-primary-subtle text-primary'
                            );

                    @endphp


                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">

                        <div class="row g-0">

                            {{-- CAPA --}}

                            <div class="col-4 col-md-2">

                                @if($capaUrl)

                                    <img
                                        src="{{ $capaUrl }}"
                                        alt="Capa do livro"
                                        class="w-100 h-100"
                                        style="min-height: 180px; object-fit: cover;"
                                        loading="lazy"
                                    >

                                @else

                                    <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center"
                                         style="min-height: 180px;">

                                        <i class="bi bi-book text-secondary display-4"></i>

                                    </div>

                                @endif

                            </div>


                            {{-- INFORMAÇÕES --}}

                            <div class="col-8 col-md-10">

                                <div class="card-body p-3 p-md-4">

                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">

                                        <div>

                                            <h5 class="fw-bold mb-1"
                                                style="color: #090D28;">

                                                {{ data_get($livro, 'titulo_livro', 'Livro não encontrado') }}

                                            </h5>

                                            <p class="text-secondary small mb-0">

                                                Autor:
                                                {{ data_get($livro, 'autor_livro', 'Não informado') }}

                                            </p>

                                        </div>

                                        <span class="badge rounded-pill px-3 py-2 {{ $statusClasse }}">
                                            {{ $statusLabel }}
                                        </span>

                                    </div>

                                    <hr class="my-3">


                                    <div class="row g-3">

                                        <div class="col-6 col-lg-4">

                                            <small class="text-secondary">
                                                <i class="bi bi-calendar-event me-1"></i>
                                                Retirada
                                            </small>

                                            <div class="fw-semibold small">

                                                {{ $formatarData(
                                                    data_get($emprestimo, 'data_emprestimo')
                                                ) ?? 'Não informada' }}

                                            </div>

                                        </div>


                                        <div class="col-6 col-lg-4">

                                            <small class="text-secondary">
                                                <i class="bi bi-calendar-check me-1"></i>
                                                Devolução prevista
                                            </small>

                                            <div class="fw-semibold small">

                                                {{ $formatarData(
                                                    data_get($emprestimo, 'data_prevista_devolucao')
                                                ) ?? 'Não informada' }}

                                            </div>

                                        </div>


                                        <div class="col-12 col-lg-4">

                                            <small class="text-secondary">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Devolução realizada
                                            </small>

                                            <div class="fw-semibold small">

                                                {{ $foiDevolvidoAtual
                                                    ? ($formatarData(data_get($emprestimo, 'data_devolucao')) ?? 'Data não informada')
                                                    : 'Ainda não devolvido'
                                                }}

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="card border-0 shadow-sm rounded-4 bg-white text-center p-5">

                        <i class="bi bi-journal-bookmark text-secondary display-4 mb-3"></i>

                        <h5 class="fw-bold" style="color: #090D28;">
                            Nenhum empréstimo registrado
                        </h5>

                        <p class="text-secondary mb-0">
                            Quando você retirar um livro e o empréstimo
                            for registrado, ele aparecerá aqui.
                        </p>

                    </div>

                @endforelse

            </div>


            {{-- =================================================
                 RESERVAS PENDENTES
            ================================================== --}}

            <div class="mt-5">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div>

                        <h4 class="fw-bold mb-1"
                            style="color: #090D28;">
                            Reservas pendentes
                        </h4>

                        <p class="text-secondary small mb-0">
                            Acompanhe suas solicitações de livros.
                        </p>

                    </div>

                    <span class="badge rounded-pill px-3 py-2"
                          style="background: #fff0e8; color: #ea580c;">

                        {{ $reservasPendentes->count() }} registros

                    </span>

                </div>


                @forelse($reservasPendentes as $reserva)

                    @php

                        $livroReserva = $reserva->livro;

                        $capaReserva = $urlArquivo(
                            data_get($livroReserva, 'capa_livro')
                        );

                        $statusReserva = trim(
                            (string) data_get(
                                $reserva,
                                'status_reserva',
                                'Pendente'
                            )
                        );

                        $statusClasseReserva = $classeStatusReserva(
                            $statusReserva
                        );

                    @endphp


                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">

                        <div class="card-body p-3 p-md-4">

                            <div class="d-flex align-items-center gap-3">

                                {{-- CAPA --}}

                                @if($capaReserva)

                                    <img
                                        src="{{ $capaReserva }}"
                                        alt="Capa de {{ data_get($livroReserva, 'titulo_livro', 'Livro') }}"
                                        class="rounded-3 flex-shrink-0"
                                        style="width: 65px; height: 90px; object-fit: cover;"
                                        loading="lazy"
                                    >

                                @else

                                    <div class="rounded-3 bg-light d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width: 65px; height: 90px;">

                                        <i class="bi bi-book text-secondary fs-3"></i>

                                    </div>

                                @endif


                                {{-- DADOS DO LIVRO E DA RESERVA --}}

                                <div class="flex-grow-1">

                                    <h6 class="fw-bold mb-1"
                                        style="color: #090D28;">

                                        {{ data_get(
                                            $livroReserva,
                                            'titulo_livro',
                                            'Livro não encontrado'
                                        ) }}

                                    </h6>

                                    <small class="text-secondary d-block">

                                        Autor:
                                        {{ data_get(
                                            $livroReserva,
                                            'autor_livro',
                                            'Não informado'
                                        ) }}

                                    </small>

                                    <small class="text-secondary d-block">

                                        <i class="bi bi-calendar-event me-1"></i>

                                        Data da reserva:

                                        {{ $formatarData(
                                            data_get($reserva, 'data_reserva')
                                        ) ?? 'Não informada' }}

                                    </small>

                                    <small class="text-secondary d-block">

                                        <i class="bi bi-calendar-check me-1"></i>

                                        Devolução prevista:

                                        {{ $formatarData(
                                            data_get($reserva, 'data_devolucao')
                                        ) ?? 'Não informada' }}

                                    </small>

                                    <small class="text-secondary d-block">

                                        Código da reserva:
                                        #{{ $reserva->id_reserva }}

                                    </small>

                                </div>


                                {{-- STATUS REAL DO BANCO --}}

                                <div class="text-end">

                                    <span class="badge rounded-pill px-3 py-2 {{ $statusClasseReserva }}">

                                        {{ $statusReserva }}

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">

                        <p class="text-secondary mb-0">

                            <i class="bi bi-info-circle me-2"></i>

                            Você não possui reservas pendentes.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </main>

</div>

@endsection
