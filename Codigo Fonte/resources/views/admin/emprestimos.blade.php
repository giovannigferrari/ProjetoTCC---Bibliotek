
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BIBLIO-TEK | Gerenciar Empréstimos</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    {{-- Fonte Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    {{-- Tailwind sem reset --}}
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
        body {
            font-family: 'Poppins', sans-serif;
            background: #F8FAFC;
        }

        .page-title {
            color: #090D28;
            font-size: 25px;
            font-weight: 700;
        }

        .page-subtitle {
            color: #64748B;
            font-size: 13px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #090D28;
        }

        .section-subtitle {
            color: #64748B;
            font-size: 12px;
        }

        /* CARDS */

        .stat-card {
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .03);
            transition: .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, .06);
        }

        .stat-number {
            color: #090D28;
            font-size: 32px;
            font-weight: 700;
        }

        .stat-description {
            font-size: 11px;
            color: #64748B;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
            font-size: 21px;
        }

        /* TABELAS */

        .table-card {
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .03);
        }

        .table-custom {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .table-custom thead th {
            background: #F8FAFC;
            padding: 16px 18px;
            color: #64748B;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .03em;
            white-space: nowrap;
            border-bottom: 1px solid #E5E7EB;
        }

        .table-custom tbody td {
            padding: 17px 18px;
            border-bottom: 1px solid #F1F5F9;
            vertical-align: middle;
            font-size: 12px;
            color: #475569;
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        .table-custom tbody tr:hover {
            background: #FAFBFC;
        }

        .book-cover {
            width: 42px;
            height: 54px;
            object-fit: cover;
            border-radius: 7px;
            background: #F1F5F9;
            border: 1px solid #E5E7EB;
            flex-shrink: 0;
        }

        /* STATUS */

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-andamento {
            background: #EFF6FF;
            color: #1D4ED8;
        }

        .status-atrasado {
            background: #FEF2F2;
            color: #DC2626;
        }

        .status-devolvido {
            background: #ECFDF5;
            color: #047857;
        }

        .status-encerrado {
            background: #F1F5F9;
            color: #475569;
        }

        /* INPUTS */

        .search-input {
            width: 100%;
            padding: 12px 15px 12px 43px;
            font-size: 12px;
            background: #F8FAFC;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            outline: none;
            transition: .2s;
        }

        .search-input:focus {
            border-color: #EA580C;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(234, 88, 12, .08);
        }

        .btn-confirmar {
            background: #090D28;
            color: #fff;
            border: none;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-confirmar:hover {
            background: #EA580C;
            color: white;
        }

        .btn-devolver {
            background: #EA580C;
            color: #fff;
            border: none;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-devolver:hover {
            background: #C2410C;
            color: white;
        }

        /* ESTADO VAZIO */

        .empty-state {
            text-align: center;
            padding: 45px 20px;
        }

        .empty-state i {
            color: #CBD5E1;
            font-size: 36px;
        }

        .empty-state h3 {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-top: 12px;
        }

        .empty-state p {
            font-size: 12px;
            color: #94A3B8;
        }

        /* MENSAGENS */

        .alert-message {
            padding: 15px 18px;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        /* RODAPÉ */

        .page-footer {
            border-top: 1px solid #E5E7EB;
            padding-top: 18px;
            color: #94A3B8;
            font-size: 11px;
        }

        @media (max-width: 767px) {
            .page-title {
                font-size: 21px;
            }

            .stat-number {
                font-size: 28px;
            }

            .stat-card {
                padding: 17px;
            }
        }
    </style>
</head>


@php

    /*
    |--------------------------------------------------------------------------
    | DADOS RECEBIDOS
    |--------------------------------------------------------------------------
    */

    $agendamentos = collect($agendamentos ?? []);
    $emprestimos = collect($emprestimos ?? []);

    $prazoPadrao = max(1, min(90, (int) ($prazoPadrao ?? 7)));


    /*
    |--------------------------------------------------------------------------
    | FORMATAÇÃO DE DATA
    |--------------------------------------------------------------------------
    */

    $formatarData = function ($data) {

        if (!$data) {
            return 'Não informada';
        }

        try {
            return \Illuminate\Support\Carbon::parse($data)->format('d/m/Y');
        } catch (\Throwable $e) {
            return 'Não informada';
        }
    };


    /*
    |--------------------------------------------------------------------------
    | IDENTIFICAR STATUS
    |--------------------------------------------------------------------------
    */

    $identificarStatus = function ($emprestimo) {

        $status = \Illuminate\Support\Str::lower(
            trim(
                \Illuminate\Support\Str::ascii(
                    (string) $emprestimo->status_emprestimo
                )
            )
        );

        // Devolvido
        if (
            $emprestimo->data_devolucao ||
            in_array($status, ['devolvido', 'devolvida'], true)
        ) {
            return 'devolvido';
        }

        // Encerrado
        if (in_array($status, [
            'cancelado',
            'cancelada',
            'encerrado',
            'encerrada',
            'finalizado',
            'finalizada',
            'concluido',
            'concluida',
        ], true)) {
            return 'encerrado';
        }

        // Atrasado
        if (in_array($status, ['atrasado', 'atrasada'], true)) {
            return 'atrasado';
        }

        if ($emprestimo->data_prevista_devolucao) {

            try {

                if (
                    \Illuminate\Support\Carbon::parse(
                        $emprestimo->data_prevista_devolucao
                    )->startOfDay()->lt(today())
                ) {
                    return 'atrasado';
                }

            } catch (\Throwable $e) {
                // Mantém o status atual.
            }
        }

        return 'andamento';
    };


    /*
    |--------------------------------------------------------------------------
    | INDICADORES
    |--------------------------------------------------------------------------
    */

    $emAndamento = $emprestimos->filter(
        fn($item) => $identificarStatus($item) === 'andamento'
    );

    $atrasados = $emprestimos->filter(
        fn($item) => $identificarStatus($item) === 'atrasado'
    );

    $devolvidos = $emprestimos->filter(
        fn($item) => $identificarStatus($item) === 'devolvido'
    );


    /*
    |--------------------------------------------------------------------------
    | SOMENTE EMPRÉSTIMOS EM ABERTO
    |--------------------------------------------------------------------------
    |
    | Os registros devolvidos continuam no banco e entram no indicador
    | histórico, mas não aparecem na tabela principal.
    |
    */

    $emprestimosEmAberto = $emprestimos
        ->filter(function ($item) use ($identificarStatus) {

            return in_array(
                $identificarStatus($item),
                ['andamento', 'atrasado'],
                true
            );

        })
        ->values();


    /*
    |--------------------------------------------------------------------------
    | CAPAS
    |--------------------------------------------------------------------------
    */

    $urlArquivo = function ($arquivo) {

        if (!$arquivo) {
            return null;
        }

        if (
            \Illuminate\Support\Str::startsWith(
                $arquivo,
                ['http://', 'https://']
            )
        ) {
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

@endphp


<body class="bg-slate-50 font-sans antialiased">

<div class="flex min-h-screen bg-slate-50">

    {{-- SIDEBAR --}}
    @include('admin.sidebar')


    {{-- CONTEÚDO PRINCIPAL --}}
    <main class="flex-1 min-w-0 flex flex-col p-4 sm:p-6 lg:p-8">

        {{-- HEADER --}}

        <header class="flex items-center justify-between mb-8 max-w-7xl mx-auto w-full">

            <div class="flex items-center gap-3">

                <span class="w-1 h-6 bg-orange-600 rounded-full inline-block"></span>

                <div>
                    <h1 class="text-sm font-semibold text-slate-800">
                        Gerenciar Empréstimos
                    </h1>

                    <p class="text-xs text-slate-400">
                        Administração da biblioteca
                    </p>
                </div>

            </div>

            <div class="flex items-center gap-4">

                <div class="hidden sm:block text-right">

                    <p class="text-xs font-semibold text-slate-700">
                        {{ now()->format('d/m/Y') }}
                    </p>

                    <p class="text-xs text-slate-400">
                        {{ now()->format('H:i') }}
                    </p>

                </div>

                <span class="bg-orange-600 text-white text-xs font-medium px-3.5 py-2 rounded-full">
                    <i class="bi bi-shield-lock me-1"></i>
                    Administrador
                </span>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf

                    <button type="submit"
                            class="text-sm text-slate-500 hover:text-orange-600 transition">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Sair
                    </button>
                </form>

            </div>

        </header>


        <div class="max-w-7xl mx-auto w-full">

            {{-- TÍTULO --}}

            <div class="mb-7">

                <h2 class="page-title">
                    Gerenciamento de Empréstimos
                </h2>

                <p class="page-subtitle mt-1">
                    Gerencie retiradas, confirme entregas e registre devoluções.
                </p>

            </div>


            {{-- MENSAGENS --}}

            @if(session('success'))

                <div class="alert-message bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center gap-3">

                    <i class="bi bi-check-circle-fill text-lg"></i>

                    <span>{{ session('success') }}</span>

                </div>

            @endif

            @if(session('error'))

                <div class="alert-message bg-red-50 border border-red-200 text-red-700 flex items-center gap-3">

                    <i class="bi bi-exclamation-circle-fill text-lg"></i>

                    <span>{{ session('error') }}</span>

                </div>

            @endif

            @if($errors->any())

                <div class="alert-message bg-red-50 border border-red-200 text-red-700">

                    <strong class="block mb-2">
                        Não foi possível concluir a operação:
                    </strong>

                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif


            {{-- =====================================================
                 INDICADORES
            ====================================================== --}}

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-9">

                {{-- EM ANDAMENTO --}}

                <div class="stat-card">

                    <div class="flex justify-between items-start">

                        <div>

                            <span class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded-full">
                                <i class="bi bi-book"></i>
                                Em andamento
                            </span>

                            <h2 class="stat-number mt-4">
                                {{ $emAndamento->count() }}
                            </h2>

                            <p class="stat-description">
                                Livros atualmente emprestados
                            </p>

                        </div>

                        <div class="stat-icon bg-blue-50 text-blue-600">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>

                    </div>

                </div>


                {{-- ATRASADOS --}}

                <div class="stat-card">

                    <div class="flex justify-between items-start">

                        <div>

                            <span class="inline-flex items-center gap-2 bg-red-100 text-red-600 text-xs font-semibold px-3 py-1.5 rounded-full">
                                <i class="bi bi-exclamation-circle"></i>
                                Atrasados
                            </span>

                            <h2 class="stat-number mt-4">
                                {{ $atrasados->count() }}
                            </h2>

                            <p class="stat-description">
                                Livros com prazo vencido
                            </p>

                        </div>

                        <div class="stat-icon bg-red-50 text-red-600">
                            <i class="bi bi-clock-history"></i>
                        </div>

                    </div>

                </div>


                {{-- DEVOLVIDOS --}}

                <div class="stat-card">

                    <div class="flex justify-between items-start">

                        <div>

                            <span class="inline-flex items-center gap-2 bg-emerald-100 text-emerald-700 text-xs font-semibold px-3 py-1.5 rounded-full">
                                <i class="bi bi-check-circle"></i>
                                Devolvidos
                            </span>

                            <h2 class="stat-number mt-4">
                                {{ $devolvidos->count() }}
                            </h2>

                            <p class="stat-description">
                                Total de devoluções registradas
                            </p>

                        </div>

                        <div class="stat-icon bg-emerald-50 text-emerald-600">
                            <i class="bi bi-journal-check"></i>
                        </div>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 AGENDAMENTOS
            ====================================================== --}}

            <section class="mb-10">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">

                    <div>

                        <h2 class="section-title">
                            Agendamentos para retirada
                        </h2>

                        <p class="section-subtitle mt-1">
                            Confirme a entrega física do livro para iniciar o empréstimo.
                        </p>

                    </div>

                    <span class="inline-flex items-center gap-2 bg-orange-50 text-orange-700 text-xs font-semibold px-4 py-2 rounded-full">
                        <i class="bi bi-calendar-check"></i>
                        {{ $agendamentos->count() }} aguardando entrega
                    </span>

                </div>


                <div class="table-card">

                    {{-- PESQUISA --}}

                    <div class="p-4 border-b border-slate-100">

                        <div class="relative max-w-xl">

                            <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                            <input
                                type="text"
                                id="buscarAgendamento"
                                placeholder="Pesquisar por livro ou usuário..."
                                class="search-input"
                            >

                        </div>

                    </div>


                    {{-- TABELA DE AGENDAMENTOS --}}

                    <div class="overflow-x-auto">

                        <table class="table-custom">

                            <thead>
                                <tr>
                                    <th>Livro</th>
                                    <th>Usuário</th>
                                    <th>Retirada agendada</th>
                                    <th>Devolução solicitada</th>
                                    <th>Prazo do empréstimo</th>
                                    <th>Confirmação</th>
                                </tr>
                            </thead>

                            <tbody id="listaAgendamentos">

                                @forelse($agendamentos as $reserva)

                                    @php
                                        $livro = $reserva->livro;
                                        $usuario = $reserva->usuario;

                                        $titulo = data_get(
                                            $livro,
                                            'titulo_livro',
                                            'Livro não encontrado'
                                        );

                                        $nomeUsuario = data_get(
                                            $usuario,
                                            'nome_usuario',
                                            'Usuário não encontrado'
                                        );

                                        $capa = $urlArquivo(
                                            data_get($livro, 'capa_livro')
                                        );

                                        $pesquisa = \Illuminate\Support\Str::lower(
                                            \Illuminate\Support\Str::ascii(
                                                $titulo . ' ' . $nomeUsuario
                                            )
                                        );

                                        $formId = 'confirmar-entrega-' . $reserva->id_reserva;
                                    @endphp

                                    <tr class="linha-agendamento hover:bg-slate-50 transition-colors"
                                        data-search="{{ $pesquisa }}">

                                        {{-- LIVRO --}}

                                        <td>

                                            <div class="flex items-center gap-3">

                                                @if($capa)
                                                    <img
                                                        src="{{ $capa }}"
                                                        class="book-cover"
                                                        alt="Capa do livro"
                                                    >
                                                @else
                                                    <div class="book-cover flex items-center justify-center text-slate-400">
                                                        <i class="bi bi-book text-xl"></i>
                                                    </div>
                                                @endif

                                                <div>

                                                    <p class="font-semibold text-slate-800">
                                                        {{ $titulo }}
                                                    </p>

                                                    <p class="text-xs text-slate-400">
                                                        Reserva #{{ $reserva->id_reserva }}
                                                    </p>

                                                </div>

                                            </div>

                                        </td>


                                        {{-- USUÁRIO --}}

                                        <td>
                                            {{ $nomeUsuario }}
                                        </td>


                                        {{-- RETIRADA AGENDADA --}}

                                        <td class="whitespace-nowrap">
                                            <i class="bi bi-calendar-event me-1 text-slate-400"></i>
                                            {{ $formatarData($reserva->data_reserva) }}
                                        </td>


                                        {{-- DEVOLUÇÃO SOLICITADA --}}

                                        <td class="whitespace-nowrap">
                                            {{ $formatarData($reserva->data_devolucao) }}
                                        </td>


                                        {{-- PRAZO --}}

                                        <td>

                                            <form
                                                id="{{ $formId }}"
                                                action="{{ route('admin.emprestimos.confirmar-entrega', $reserva->id_reserva) }}"
                                                method="POST"
                                                class="flex items-center gap-2"
                                            >

                                                @csrf

                                                <input
                                                    type="number"
                                                    name="prazo_dias"
                                                    value="{{ $prazoPadrao }}"
                                                    min="1"
                                                    max="90"
                                                    required
                                                    class="w-20 bg-slate-50 rounded-lg px-2 py-2 text-sm text-center border border-slate-200 focus:border-orange-500 focus:outline-none"
                                                    title="Quantidade de dias do empréstimo"
                                                >

                                                <span class="text-xs text-slate-400">
                                                    dias
                                                </span>

                                            </form>

                                        </td>


                                        {{-- CONFIRMAR ENTREGA --}}

                                        <td>

                                            <button
                                                type="submit"
                                                form="{{ $formId }}"
                                                class="btn-confirmar"
                                                onclick="return confirm('Confirma que o livro foi fisicamente entregue ao usuário? O prazo do empréstimo começará nesta data.')"
                                            >
                                                <i class="bi bi-check-circle me-1"></i>
                                                Confirmar entrega
                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6">

                                            <div class="empty-state">
                                                <i class="bi bi-calendar-check"></i>

                                                <h3>
                                                    Nenhum agendamento aguardando retirada
                                                </h3>

                                                <p>
                                                    Quando os usuários solicitarem reservas, elas aparecerão aqui.
                                                </p>
                                            </div>

                                        </td>
                                    </tr>

                                @endforelse


                                {{-- NENHUM RESULTADO DA PESQUISA --}}

                                @if($agendamentos->isNotEmpty())
                                    <tr id="nenhumAgendamento" class="hidden">
                                        <td colspan="6"
                                            class="text-center py-10 text-sm text-slate-400">
                                            Nenhum agendamento encontrado.
                                        </td>
                                    </tr>
                                @endif

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>


            {{-- =====================================================
                 EMPRÉSTIMOS EM ABERTO
            ====================================================== --}}

            <section>

                <div class="mb-4">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                        <div>

                            <h2 class="section-title">
                                Empréstimos iniciados
                            </h2>

                            <p class="section-subtitle mt-1">
                                Exibe somente os livros que ainda estão emprestados.
                            </p>

                        </div>

                        <span class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 text-xs font-semibold px-4 py-2 rounded-full">
                            <i class="bi bi-book"></i>
                            {{ $emprestimosEmAberto->count() }} empréstimos em aberto
                        </span>

                    </div>

                </div>


                <div class="table-card">

                    <div class="overflow-x-auto">

                        <table class="table-custom" style="min-width: 1100px;">

                            <thead>
                                <tr>
                                    <th>Livro</th>
                                    <th>Usuário</th>
                                    <th>Data da entrega</th>
                                    <th>Prazo final</th>
                                    <th>Status</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>


                            <tbody>

                                @forelse($emprestimosEmAberto as $emprestimo)

                                    @php
                                        $livro = $emprestimo->livro;
                                        $usuario = $emprestimo->usuario;

                                        $titulo = data_get(
                                            $livro,
                                            'titulo_livro',
                                            'Livro não encontrado'
                                        );

                                        $nomeUsuario = data_get(
                                            $usuario,
                                            'nome_usuario',
                                            'Usuário não encontrado'
                                        );

                                        $capa = $urlArquivo(
                                            data_get($livro, 'capa_livro')
                                        );

                                        $status = $identificarStatus($emprestimo);

                                        $formDevolucao = 'devolver-emprestimo-' . $emprestimo->id_emprestimo;
                                    @endphp


                                    <tr class="hover:bg-slate-50 transition-colors">

                                        {{-- LIVRO --}}

                                        <td>

                                            <div class="flex items-center gap-3">

                                                @if($capa)
                                                    <img
                                                        src="{{ $capa }}"
                                                        class="book-cover"
                                                        alt="Capa do livro"
                                                    >
                                                @else
                                                    <div class="book-cover flex items-center justify-center text-slate-400">
                                                        <i class="bi bi-book text-lg"></i>
                                                    </div>
                                                @endif

                                                <span class="font-semibold text-slate-800">
                                                    {{ $titulo }}
                                                </span>

                                            </div>

                                        </td>


                                        {{-- USUÁRIO --}}

                                        <td>
                                            {{ $nomeUsuario }}
                                        </td>


                                        {{-- DATA DA ENTREGA --}}

                                        <td class="whitespace-nowrap">
                                            {{ $formatarData($emprestimo->data_emprestimo) }}
                                        </td>


                                        {{-- PRAZO FINAL --}}

                                        <td class="whitespace-nowrap">

                                            <span class="{{ $status === 'atrasado' ? 'text-red-600 font-semibold' : 'text-slate-500' }}">
                                                {{ $formatarData($emprestimo->data_prevista_devolucao) }}
                                            </span>

                                        </td>


                                        {{-- STATUS --}}

                                        <td>

                                            @if($status === 'andamento')

                                                <span class="status-badge status-andamento">
                                                    <i class="bi bi-book"></i>
                                                    Em andamento
                                                </span>

                                            @elseif($status === 'atrasado')

                                                <span class="status-badge status-atrasado">
                                                    <i class="bi bi-exclamation-circle"></i>
                                                    Atrasado
                                                </span>

                                            @endif

                                        </td>


                                        {{-- REGISTRAR DEVOLUÇÃO --}}

                                        <td>

                                            <form
                                                id="{{ $formDevolucao }}"
                                                action="{{ route('admin.emprestimos.devolver', $emprestimo->id_emprestimo) }}"
                                                method="POST"
                                                onsubmit="return confirm('Confirma a devolução deste livro à biblioteca?')"
                                            >

                                                @csrf

                                                <input
                                                    type="hidden"
                                                    name="acao"
                                                    value="devolver"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn-devolver"
                                                >
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    Registrar devolução
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6">

                                            <div class="empty-state">

                                                <i class="bi bi-check-circle"></i>

                                                <h3>
                                                    Nenhum empréstimo em aberto
                                                </h3>

                                                <p>
                                                    Todos os empréstimos foram devolvidos ou não existem empréstimos ativos no momento.
                                                </p>

                                            </div>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>


            {{-- RODAPÉ --}}

            <footer class="page-footer mt-8">

                <p>
                    BIBLIO-TEK · Gerenciamento de empréstimos
                </p>

            </footer>

        </div>

    </main>

</div>


{{-- =====================================================
     PESQUISA DE AGENDAMENTOS
====================================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const campoBusca = document.getElementById('buscarAgendamento');

    const linhas = document.querySelectorAll('.linha-agendamento');

    const nenhumResultado = document.getElementById('nenhumAgendamento');

    if (!campoBusca) {
        return;
    }

    function normalizarTexto(texto) {
        return texto
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    function atualizarPesquisa() {

        const pesquisa = normalizarTexto(campoBusca.value);

        let quantidade = 0;

        linhas.forEach(function (linha) {

            const texto = normalizarTexto(
                linha.dataset.search || ''
            );

            const mostrar = texto.includes(pesquisa);

            linha.classList.toggle('hidden', !mostrar);

            if (mostrar) {
                quantidade++;
            }

        });

        if (nenhumResultado) {
            nenhumResultado.classList.toggle(
                'hidden',
                quantidade > 0
            );
        }
    }

    campoBusca.addEventListener('input', atualizarPesquisa);

});
</script>


{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
