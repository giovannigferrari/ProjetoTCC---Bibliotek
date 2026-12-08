
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BIBLIO-TEK | Dashboard</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    {{-- Fonte Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    {{-- Tailwind para preservar a sidebar --}}
    <script>
        window.tailwind = window.tailwind || {};

        window.tailwind.config = {
            corePlugins: {
                preflight: false
            }
        };
    </script>

    <script src="https://cdn.tailwindcss.com"></script>


    <style>

        /* =====================================================
           1. CONFIGURAÇÕES GERAIS
        ===================================================== */

        :root {
            --navy: #090D28;
            --navy-light: #172044;
            --orange: #EA580C;

            --background: #F4F6FA;
            --white: #FFFFFF;

            --text: #172033;
            --muted: #475569;
            --muted-light: #64748B;

            --border: #E2E8F0;

            --success: #15803D;
            --danger: #DC2626;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            width: 100%;
        }

        .dashboard-content {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 28px 30px;
        }


        /* =====================================================
           2. CABEÇALHO
        ===================================================== */

        .top-header {
            min-height: 82px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 14px 30px;
        }

        .header-accent {
            width: 5px;
            height: 42px;
            flex-shrink: 0;
            background: var(--orange);
            border-radius: 10px;
        }

        .header-title {
            color: var(--navy);
            font-size: 21px;
            font-weight: 700;
            margin: 0;
        }

        .header-subtitle {
            color: var(--muted);
            font-size: 14px;
            margin: 4px 0 0;
        }

        .header-date {
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
        }

        .header-time {
            color: var(--muted);
            font-size: 13px;
        }

        .admin-badge {
            background: #FFF1E8;
            color: #9A3412;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 14px;
            border-radius: 30px;
        }


        /* =====================================================
           3. TÍTULOS DAS SEÇÕES
        ===================================================== */

        .section-title {
            color: var(--navy);
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .section-description {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }


        /* =====================================================
           4. CARDS DOS INDICADORES
        ===================================================== */

        .stat-card {
            height: 100%;
            min-height: 155px;
            padding: 19px;

            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 15px;

            box-shadow: 0 3px 10px rgba(15, 23, 42, .035);

            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 24px rgba(15, 23, 42, .08);
        }

        .stat-label {
            color: var(--muted);
            font-size: 15px;
            font-weight: 600;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .stat-number {
            color: var(--navy);
            font-size: 39px;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -1px;
            margin-bottom: 10px;
        }

        .stat-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
            margin: 0;
        }

        .stat-icon {
            width: 49px;
            height: 49px;
            min-width: 49px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;
            font-size: 24px;
        }

        .icon-indigo {
            background: #EEF2FF;
            color: #4338CA;
        }

        .icon-blue {
            background: #EFF6FF;
            color: #1D4ED8;
        }

        .icon-purple {
            background: #FAF5FF;
            color: #7E22CE;
        }

        .icon-orange {
            background: #FFF7ED;
            color: #C2410C;
        }

        .icon-green {
            background: #ECFDF5;
            color: #15803D;
        }


        /* =====================================================
           5. PAINÉIS
        ===================================================== */

        .dashboard-panel {
            height: 100%;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 15px;

            box-shadow: 0 3px 10px rgba(15, 23, 42, .035);
        }

        .panel-header {
            padding: 23px;
            border-bottom: 1px solid var(--border);
        }

        .panel-body {
            padding: 23px;
        }


        /* =====================================================
           6. SITUAÇÃO DO ACERVO
        ===================================================== */

        .availability-row {
            margin-bottom: 27px;
        }

        .availability-label {
            color: var(--text);
            font-size: 15px;
            font-weight: 600;
        }

        .availability-number {
            font-size: 19px;
            font-weight: 800;
        }

        .progress {
            height: 13px;
            background: #E9EDF4;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-bar {
            border-radius: 20px;
        }

        .progress-caption {
            color: var(--muted);
            font-size: 13px;
            margin-top: 9px;
        }


        /* =====================================================
           7. RESUMO NUMÉRICO
        ===================================================== */

        .summary-box {
            height: 100%;
            min-height: 105px;
            padding: 16px;

            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .summary-number {
            color: var(--navy);
            font-size: 29px;
            font-weight: 800;
            line-height: 1.1;
            margin: 0;
        }


        /* =====================================================
           8. RESUMO OPERACIONAL
        ===================================================== */

        .operation-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;

            padding: 16px 0;

            border-bottom: 1px solid #E9EDF4;
        }

        .operation-row:last-child {
            border-bottom: none;
        }

        .operation-label {
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
            line-height: 1.5;
        }

        .operation-value {
            color: var(--navy);
            font-size: 18px;
            font-weight: 800;
            white-space: nowrap;
        }


        /* =====================================================
           9. ACESSOS RÁPIDOS
        ===================================================== */

        .quick-action {
            display: flex;
            align-items: center;
            gap: 11px;

            min-height: 69px;
            padding: 13px;

            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 11px;

            text-decoration: none;

            transition: .2s ease;
        }

        .quick-action:hover {
            background: #FFF7ED;
            border-color: var(--orange);
            transform: translateY(-2px);
        }

        .quick-action-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #FFF1E8;
            color: var(--orange);

            border-radius: 9px;
            font-size: 21px;
        }

        .quick-action span {
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.4;
        }


        /* =====================================================
           10. AVISO ADMINISTRATIVO
        ===================================================== */

        .attention-box {
            padding: 17px;

            background: #FFF7ED;
            border: 1px solid #FED7AA;
            border-left: 4px solid var(--orange);

            border-radius: 10px;
        }

        .attention-title {
            color: #9A3412;
            font-size: 14px;
            font-weight: 700;
        }

        .attention-box p {
            color: #7C2D12;
            font-size: 13px;
            line-height: 1.7;
            margin: 5px 0 0;
        }


        /* =====================================================
           11. RODAPÉ
        ===================================================== */

        .dashboard-footer {
            border-top: 1px solid var(--border);
            padding-top: 20px;
            color: var(--muted);
            font-size: 13px;
        }


        /* =====================================================
           12. RESPONSIVIDADE
        ===================================================== */

        @media (max-width: 1399.98px) {

            .dashboard-content {
                padding: 25px;
            }

            .stat-card {
                min-height: 145px;
            }

        }


        @media (max-width: 767px) {

            .top-header {
                padding: 13px 16px;
            }

            .dashboard-content {
                padding: 20px 15px;
            }

            .header-title {
                font-size: 19px;
            }

            .header-subtitle {
                font-size: 12px;
            }

            .section-title {
                font-size: 18px;
            }

            .section-description {
                font-size: 13px;
            }

            .stat-card {
                min-height: 130px;
                padding: 17px;
            }

            .stat-number {
                font-size: 34px;
            }

            .stat-label {
                font-size: 14px;
            }

            .stat-description {
                font-size: 12px;
            }

            .stat-icon {
                width: 43px;
                height: 43px;
                min-width: 43px;
                font-size: 20px;
            }

            .availability-label {
                font-size: 13px;
            }

            .availability-number {
                font-size: 16px;
            }

            .summary-box {
                padding: 11px;
                min-height: 95px;
            }

            .summary-label {
                font-size: 11px;
            }

            .summary-number {
                font-size: 23px;
            }

            .operation-label {
                font-size: 12px;
            }

            .operation-value {
                font-size: 15px;
            }

            .quick-action {
                min-height: 65px;
                padding: 9px;
                gap: 8px;
            }

            .quick-action span {
                font-size: 12px;
            }

            .panel-header {
                padding: 18px;
            }

            .panel-body {
                padding: 18px;
            }

            .dashboard-footer {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 7px;
            }

        }


        @media (max-width: 380px) {

            .stat-number {
                font-size: 30px;
            }

            .summary-number {
                font-size: 20px;
            }

            .summary-label {
                font-size: 10px;
            }

        }

    </style>

</head>


<body>

@php

    /*
    |--------------------------------------------------------------------------
    | 1. DADOS DO DASHBOARD
    |--------------------------------------------------------------------------
    */

    $totalLivros = $totalLivros ?? 0;
    $livrosMes = $livrosMes ?? 0;

    $emprestimosAtivos = $emprestimosAtivos ?? 0;
    $emprestimosHoje = $emprestimosHoje ?? 0;

    $reservasAtivas = $reservasAtivas ?? 0;
    $reservasHoje = $reservasHoje ?? 0;

    $pendencias = $pendencias ?? 0;
    $pendenciasResolvidasMes = $pendenciasResolvidasMes ?? 0;

    $totalTccs = $totalTccs ?? 0;
    $tccsMes = $tccsMes ?? 0;

    $livrosDisponiveis = $livrosDisponiveis ?? null;

    $hoje = now();


    /*
    |--------------------------------------------------------------------------
    | 2. CALCULAR PERCENTUAIS
    |--------------------------------------------------------------------------
    */

    $calcularPercentual = function ($quantidade) use ($totalLivros) {

        if ($totalLivros <= 0) {
            return 0;
        }

        return min(
            100,
            max(0, round(($quantidade / $totalLivros) * 100))
        );

    };

    $percentualEmprestimos = $calcularPercentual($emprestimosAtivos);

    $percentualReservas = $calcularPercentual($reservasAtivas);

    $percentualDisponiveis = $livrosDisponiveis !== null
        ? $calcularPercentual($livrosDisponiveis)
        : 0;


    /*
    |--------------------------------------------------------------------------
    | 3. INDICADORES PRINCIPAIS
    |--------------------------------------------------------------------------
    */

    $indicadores = [

        [
            'titulo' => 'Livros cadastrados',
            'valor' => $totalLivros,
            'descricao' => '+' . $livrosMes . ' cadastrados neste mês',
            'icone' => 'bi-book',
            'cor' => 'indigo',
        ],

        [
            'titulo' => 'Empréstimos ativos',
            'valor' => $emprestimosAtivos,
            'descricao' => '+' . $emprestimosHoje . ' iniciados hoje',
            'icone' => 'bi-arrow-left-right',
            'cor' => 'blue',
        ],

        [
            'titulo' => 'Reservas ativas',
            'valor' => $reservasAtivas,
            'descricao' => '+' . $reservasHoje . ' registradas hoje',
            'icone' => 'bi-bookmark-check',
            'cor' => 'purple',
        ],

        [
            'titulo' => 'Pendências',
            'valor' => $pendencias,
            'descricao' => $pendenciasResolvidasMes . ' resolvidas neste mês',
            'icone' => 'bi-exclamation-circle',
            'cor' => 'orange',
        ],

        [
            'titulo' => 'TCCs cadastrados',
            'valor' => $totalTccs,
            'descricao' => '+' . $tccsMes . ' cadastrados neste mês',
            'icone' => 'bi-mortarboard',
            'cor' => 'green',
        ],

    ];

@endphp



<div class="flex min-h-screen bg-slate-50">

    {{-- =====================================================
         SIDEBAR
    ====================================================== --}}

    @include('admin.sidebar')


    <div class="main-content d-flex flex-column">


        {{-- =====================================================
             4. CABEÇALHO
        ====================================================== --}}

        <header class="top-header d-flex justify-content-between align-items-center gap-3">

            <div class="d-flex align-items-center gap-3">

                <span class="header-accent"></span>

                <div>

                    <h1 class="header-title">
                        Dashboard
                    </h1>

                    <p class="header-subtitle">
                        Painel administrativo da BIBLIO-TEK
                    </p>

                </div>

            </div>


            <div class="d-flex align-items-center gap-3">

                {{-- DATA E HORÁRIO --}}

                <div class="text-end d-none d-sm-block">

                    <p class="header-date mb-0">
                        {{ $hoje->format('d/m/Y') }}
                    </p>

                    <p class="header-time mb-0">
                        {{ $hoje->format('H:i') }}
                    </p>

                </div>


                {{-- IDENTIFICAÇÃO DO ADMINISTRADOR --}}

                <span class="admin-badge d-none d-sm-inline-block">

                    <i class="bi bi-shield-lock me-1"></i>

                    Administrador

                </span>


                {{-- SAIR --}}

                <form action="{{ route('logout') }}"
                      method="POST"
                      class="mb-0">

                    @csrf

                    <button type="submit"
                            class="btn btn-light border text-secondary px-3 py-2">

                        <i class="bi bi-box-arrow-right"></i>

                        <span class="d-none d-md-inline ms-1">
                            Sair
                        </span>

                    </button>

                </form>

            </div>

        </header>



        {{-- =====================================================
             5. CONTEÚDO PRINCIPAL
        ====================================================== --}}

        <main class="dashboard-content flex-grow-1">


            {{-- =================================================
                 6. INDICADORES DA BIBLIOTECA
            ================================================== --}}

            <section class="mb-5">

                {{-- CINCO CARDS EM UMA ÚNICA LINHA EM TELAS GRANDES --}}

                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-5 g-3">

                    @foreach($indicadores as $indicador)

                        <div class="col">

                            <div class="stat-card">

                                <div class="d-flex justify-content-between align-items-start gap-2">

                                    <div class="flex-grow-1">

                                        <p class="stat-label">
                                            {{ $indicador['titulo'] }}
                                        </p>


                                        <h3 class="stat-number
                                            @if($indicador['cor'] === 'orange') text-danger
                                            @elseif($indicador['cor'] === 'green') text-success
                                            @endif">

                                            {{ number_format($indicador['valor'], 0, ',', '.') }}

                                        </h3>


                                        <p class="stat-description">
                                            {{ $indicador['descricao'] }}
                                        </p>

                                    </div>


                                    <div class="stat-icon icon-{{ $indicador['cor'] }}">

                                        <i class="bi {{ $indicador['icone'] }}"></i>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </section>



            {{-- =================================================
                 7. PAINÉIS INFERIORES
            ================================================== --}}

            <div class="row g-4">


                {{-- =================================================
                     SITUAÇÃO DO ACERVO
                ================================================== --}}

                <div class="col-12 col-xl-7">

                    <section class="dashboard-panel">

                        <div class="panel-header">

                            <h3 class="section-title">

                                <i class="bi bi-bar-chart-line me-2 text-primary"></i>

                                Situação do acervo

                            </h3>

                            <p class="section-description">
                                Acompanhamento da disponibilidade e movimentação dos livros.
                            </p>

                        </div>


                        <div class="panel-body">


                            {{-- EMPRÉSTIMOS ATIVOS --}}

                            <div class="availability-row">

                                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">

                                    <span class="availability-label">

                                        <i class="bi bi-arrow-left-right me-2 text-primary"></i>

                                        Empréstimos ativos

                                    </span>

                                    <span class="availability-number text-primary">

                                        {{ number_format($emprestimosAtivos, 0, ',', '.') }}

                                    </span>

                                </div>


                                <div class="progress"
                                     role="progressbar"
                                     aria-label="Percentual de empréstimos"
                                     aria-valuenow="{{ $percentualEmprestimos }}"
                                     aria-valuemin="0"
                                     aria-valuemax="100">

                                    <div class="progress-bar bg-primary"
                                         style="width: {{ $percentualEmprestimos }}%">

                                    </div>

                                </div>


                                <p class="progress-caption">

                                    {{ $percentualEmprestimos }}% do total de livros cadastrados.

                                </p>

                            </div>



                            {{-- RESERVAS ATIVAS --}}

                            <div class="availability-row">

                                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">

                                    <span class="availability-label">

                                        <i class="bi bi-bookmark-check me-2"
                                           style="color: #7E22CE;"></i>

                                        Reservas ativas

                                    </span>

                                    <span class="availability-number"
                                          style="color: #7E22CE;">

                                        {{ number_format($reservasAtivas, 0, ',', '.') }}

                                    </span>

                                </div>


                                <div class="progress"
                                     role="progressbar"
                                     aria-label="Percentual de reservas"
                                     aria-valuenow="{{ $percentualReservas }}"
                                     aria-valuemin="0"
                                     aria-valuemax="100">

                                    <div class="progress-bar"
                                         style="width: {{ $percentualReservas }}%; background: #7E22CE;">

                                    </div>

                                </div>


                                <p class="progress-caption">

                                    {{ $percentualReservas }}% do total de livros cadastrados.

                                </p>

                            </div>



                            {{-- LIVROS DISPONÍVEIS --}}

                            @if($livrosDisponiveis !== null)

                                <div class="availability-row">

                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">

                                        <span class="availability-label">

                                            <i class="bi bi-check-circle me-2 text-success"></i>

                                            Livros disponíveis

                                        </span>

                                        <span class="availability-number text-success">

                                            {{ number_format($livrosDisponiveis, 0, ',', '.') }}

                                        </span>

                                    </div>


                                    <div class="progress"
                                         role="progressbar"
                                         aria-label="Percentual de livros disponíveis"
                                         aria-valuenow="{{ $percentualDisponiveis }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">

                                        <div class="progress-bar bg-success"
                                             style="width: {{ $percentualDisponiveis }}%">

                                        </div>

                                    </div>


                                    <p class="progress-caption">

                                        {{ $percentualDisponiveis }}% do total de livros cadastrados.

                                    </p>

                                </div>

                            @endif



                            {{-- RESUMO NUMÉRICO DO ACERVO --}}

                            <div class="row g-3 mt-4 pt-4 border-top">


                                {{-- TOTAL DE LIVROS --}}

                                <div class="col-4">

                                    <div class="summary-box">

                                        <p class="summary-label">
                                            Total de livros
                                        </p>

                                        <h4 class="summary-number">

                                            {{ number_format($totalLivros, 0, ',', '.') }}

                                        </h4>

                                    </div>

                                </div>


                                {{-- EMPRESTADOS --}}

                                <div class="col-4">

                                    <div class="summary-box"
                                         style="background: #EFF6FF; border-color: #BFDBFE;">

                                        <p class="summary-label text-primary">
                                            Emprestados
                                        </p>

                                        <h4 class="summary-number text-primary">

                                            {{ number_format($emprestimosAtivos, 0, ',', '.') }}

                                        </h4>

                                    </div>

                                </div>


                                {{-- RESERVADOS --}}

                                <div class="col-4">

                                    <div class="summary-box"
                                         style="background: #FAF5FF; border-color: #E9D5FF;">

                                        <p class="summary-label"
                                           style="color: #7E22CE;">

                                            Reservados

                                        </p>

                                        <h4 class="summary-number"
                                            style="color: #7E22CE;">

                                            {{ number_format($reservasAtivas, 0, ',', '.') }}

                                        </h4>

                                    </div>

                                </div>


                            </div>

                        </div>

                    </section>

                </div>



                {{-- =================================================
                     ACOMPANHAMENTO ADMINISTRATIVO
                ================================================== --}}

                <div class="col-12 col-xl-5">

                    <section class="dashboard-panel">

                        <div class="panel-header">

                            <h3 class="section-title">

                                <i class="bi bi-clipboard-data me-2 text-primary"></i>

                                Acompanhamento administrativo

                            </h3>

                            <p class="section-description">
                                Movimentações recentes e atalhos do sistema.
                            </p>

                        </div>


                        <div class="panel-body">


                            {{-- RESUMO OPERACIONAL --}}

                            <h4 class="section-title mb-2">
                                Resumo operacional
                            </h4>


                            <div class="operation-row">

                                <span class="operation-label">
                                    Empréstimos iniciados hoje
                                </span>

                                <span class="operation-value">

                                    {{ number_format($emprestimosHoje, 0, ',', '.') }}

                                </span>

                            </div>


                            <div class="operation-row">

                                <span class="operation-label">
                                    Reservas registradas hoje
                                </span>

                                <span class="operation-value">

                                    {{ number_format($reservasHoje, 0, ',', '.') }}

                                </span>

                            </div>


                            <div class="operation-row">

                                <span class="operation-label">
                                    Pendências em aberto
                                </span>

                                <span class="operation-value"
                                      style="color: {{ $pendencias > 0 ? '#C2410C' : '#15803D' }};">

                                    {{ number_format($pendencias, 0, ',', '.') }}

                                </span>

                            </div>


                            <div class="operation-row mb-4">

                                <span class="operation-label">
                                    Pendências resolvidas neste mês
                                </span>

                                <span class="operation-value text-success">

                                    {{ number_format($pendenciasResolvidasMes, 0, ',', '.') }}

                                </span>

                            </div>



                            {{-- ACESSOS RÁPIDOS --}}

                            <div class="border-top pt-4">

                                <h4 class="section-title mb-3">
                                    Acessos rápidos
                                </h4>


                                <div class="row g-3">


                                    {{-- LIVROS --}}

                                    @if(\Illuminate\Support\Facades\Route::has('admin.livros'))

                                        <div class="col-6">

                                            <a href="{{ route('admin.livros') }}"
                                               class="quick-action">

                                                <div class="quick-action-icon">

                                                    <i class="bi bi-book"></i>

                                                </div>

                                                <span>
                                                    Gerenciar livros
                                                </span>

                                            </a>

                                        </div>

                                    @endif



                                    {{-- EMPRÉSTIMOS --}}

                                    @if(\Illuminate\Support\Facades\Route::has('admin.emprestimos'))

                                        <div class="col-6">

                                            <a href="{{ route('admin.emprestimos') }}"
                                               class="quick-action">

                                                <div class="quick-action-icon">

                                                    <i class="bi bi-arrow-left-right"></i>

                                                </div>

                                                <span>
                                                    Empréstimos
                                                </span>

                                            </a>

                                        </div>

                                    @endif



                                    {{-- TCCS --}}

                                    @if(\Illuminate\Support\Facades\Route::has('admin.tccs'))

                                        <div class="col-6">

                                            <a href="{{ route('admin.tccs') }}"
                                               class="quick-action">

                                                <div class="quick-action-icon">

                                                    <i class="bi bi-mortarboard"></i>

                                                </div>

                                                <span>
                                                    Gerenciar TCCs
                                                </span>

                                            </a>

                                        </div>

                                    @endif



                                    {{-- USUÁRIOS --}}

                                    @if(\Illuminate\Support\Facades\Route::has('admin.usuarios'))

                                        <div class="col-6">

                                            <a href="{{ route('admin.usuarios') }}"
                                               class="quick-action">

                                                <div class="quick-action-icon">

                                                    <i class="bi bi-people"></i>

                                                </div>

                                                <span>
                                                    Gerenciar usuários
                                                </span>

                                            </a>

                                        </div>

                                    @endif


                                </div>

                            </div>

                        </div>

                    </section>

                </div>


            </div>



            {{-- =================================================
                 8. RODAPÉ
            ================================================== --}}

            <footer class="dashboard-footer d-flex justify-content-between align-items-center mt-5">

                <span>
                    BIBLIO-TEK | Sistema de gerenciamento de biblioteca digital
                </span>

                <span>
                    © {{ $hoje->format('Y') }}
                </span>

            </footer>


        </main>

    </div>

</div>



{{-- =====================================================
     9. BOOTSTRAP JAVASCRIPT
====================================================== --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
