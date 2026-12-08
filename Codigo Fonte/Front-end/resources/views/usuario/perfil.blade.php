
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BIBLIO-TEK | Meu Perfil</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    {{-- Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    {{-- Tailwind sem preflight --}}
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
        :root {
            --navy: #0A1128;
            --orange: #EA580C;
            --background: #F4F6FA;
            --text: #172033;
            --muted: #64748B;
            --border: #E5E7EB;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .profile-main {
            width: 100%;
            max-width: 1450px;
            margin: 0 auto;
            padding: 30px;
        }

        /* BANNER */

        .profile-banner {
            height: 180px;
            background: var(--navy);
            position: relative;
            overflow: hidden;
        }

        .profile-circle {
            position: absolute;
            border: 1px solid rgba(99, 102, 241, .25);
            border-radius: 50%;
        }

        .profile-info {
            padding: 0 30px 25px;
            position: relative;
        }

        /* AVATAR */

        .profile-avatar {
            width: 135px;
            height: 135px;
            border: 5px solid white;
            border-radius: 20px;
            object-fit: cover;
            background: #EEF2FF;
            box-shadow: 0 4px 12px rgba(0,0,0,.12);
        }

        .profile-name {
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .profile-detail {
            color: var(--muted);
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .profile-edit-button {
            padding: 11px 18px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
            color: #374151;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .profile-edit-button:hover {
            background: #FFF7ED;
            border-color: var(--orange);
            color: var(--orange);
        }

        /* ESTATÍSTICAS */

        .profile-stat {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 23px;
            box-shadow: 0 3px 10px rgba(15,23,42,.035);
            transition: .2s;
        }

        .profile-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15,23,42,.07);
        }

        .profile-stat-number {
            color: var(--navy);
            font-size: 34px;
            font-weight: 800;
        }

        .profile-stat-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
        }

        .profile-stat-icon {
            width: 47px;
            height: 47px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* PAINÉIS */

        .profile-panel {
            height: 100%;
            padding: 25px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(15,23,42,.035);
        }

        .profile-panel-title {
            color: var(--navy);
            font-size: 18px;
            font-weight: 700;
        }

        .profile-panel-subtitle {
            color: var(--muted);
            font-size: 12px;
        }

        /* FAVORITOS */

        .profile-book-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px;
            position: relative;
            transition: .2s;
            height: 100%;
        }

        .profile-book-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15,23,42,.07);
        }

        .profile-book-cover {
            height: 180px;
            background: #F1F5F9;
            border-radius: 9px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .profile-book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-item-title {
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .profile-item-description {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        /* RESERVAS */

        .profile-reservation-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 10px;
            border-bottom: 1px solid #F1F5F9;
            transition: .2s;
        }

        .profile-reservation-item:last-child {
            border-bottom: none;
        }

        .profile-reservation-item:hover {
            background: #F8FAFC;
            border-radius: 10px;
        }

        .profile-reservation-icon {
            width: 48px;
            height: 58px;
            min-width: 48px;
            border-radius: 9px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .profile-status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .profile-status-green {
            background: #DCFCE7;
            color: #166534;
        }

        .profile-status-red {
            background: #FEE2E2;
            color: #991B1B;
        }

        .profile-status-yellow {
            background: #FEF3C7;
            color: #92400E;
        }

        .profile-status-gray {
            background: #F1F5F9;
            color: #475569;
        }

        /* MODAL */

        .profile-modal {
            background: rgba(0,0,0,.55);
            backdrop-filter: blur(3px);
        }

        .profile-modal-content {
            max-height: 90vh;
            overflow-y: auto;
        }

        .profile-input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #D1D5DB;
            border-radius: 9px;
            background: white;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        .profile-input:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(234,88,12,.12);
        }

        .profile-label {
            display: block;
            margin-bottom: 7px;
            color: #374151;
            font-size: 12px;
            font-weight: 600;
        }

        .profile-button-primary {
            background: var(--navy);
            color: white;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .profile-button-primary:hover {
            background: var(--orange);
        }

        .profile-button-secondary {
            background: white;
            color: #475569;
            border: 1px solid var(--border);
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 767px) {
            .profile-main {
                padding: 20px 14px;
            }

            .profile-banner {
                height: 145px;
            }

            .profile-info {
                padding: 0 17px 20px;
            }

            .profile-avatar {
                width: 105px;
                height: 105px;
            }

            .profile-name {
                font-size: 20px;
            }

            .profile-stat {
                padding: 18px;
            }

            .profile-stat-number {
                font-size: 29px;
            }

            .profile-panel {
                padding: 18px;
            }

            .profile-reservation-item {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

@php
    /*
    |--------------------------------------------------------------------------
    | DADOS DO PERFIL
    |--------------------------------------------------------------------------
    */

    $nomeUsuario = $usuario->nome_exibicao ?? 'Usuário';
    $emailUsuario = $usuario->email_exibicao ?? '';
    $turmaUsuario = $usuario->turma_exibicao ?? '';

    $avatar = $usuario->avatar_exibicao ?? null;

    $avatarUrl = null;

    if ($avatar) {
        $avatarUrl = \Illuminate\Support\Str::startsWith(
            $avatar,
            ['http://', 'https://']
        )
            ? $avatar
            : \Illuminate\Support\Facades\Storage::disk('public')->url($avatar);
    }

    $podeAlterarAvatar = $podeAlterarAvatar ?? false;
    $podeEditarTurma = $podeEditarTurma ?? false;


    /*
    |--------------------------------------------------------------------------
    | ESTATÍSTICAS
    |--------------------------------------------------------------------------
    */

    $totalEmprestimos = $totalEmprestimos ?? 0;
    $totalFavoritos = $totalFavoritos ?? 0;
    $totalReservas = $totalReservas ?? 0;


    /*
    |--------------------------------------------------------------------------
    | LISTAGENS
    |--------------------------------------------------------------------------
    */

    $ultimosFavoritos = $ultimosFavoritos ?? collect();
    $ultimasReservas = $ultimasReservas ?? collect();


    /*
    |--------------------------------------------------------------------------
    | INDICADORES
    |--------------------------------------------------------------------------
    */

    $estatisticas = [
        [
            'titulo' => 'Empréstimos',
            'valor' => $totalEmprestimos,
            'icone' => 'fa-book-open',
            'fundo' => '#EEF2FF',
            'cor' => '#312E81',
        ],
        [
            'titulo' => 'Favoritos',
            'valor' => $totalFavoritos,
            'icone' => 'fa-heart',
            'fundo' => '#FFF7ED',
            'cor' => '#EA580C',
        ],
        [
            'titulo' => 'Reservas',
            'valor' => $totalReservas,
            'icone' => 'fa-calendar-check',
            'fundo' => '#ECFDF5',
            'cor' => '#059669',
        ],
    ];
@endphp


<div class="flex min-h-screen bg-slate-50 position-sticky">

    {{-- SIDEBAR --}}
    @include('usuario.sidebar')

    <div class="flex-1 min-w-0 flex flex-col">

        {{-- NAVBAR --}}
        @include('usuario.navbar')

        <main class="flex-1 profile-main">

            {{-- =================================================
                 1. MENSAGENS
            ================================================== --}}

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl text-sm flex justify-between items-center gap-3">

                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>

                    <button type="button"
                            onclick="this.parentElement.remove()"
                            aria-label="Fechar mensagem">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">

                    <strong class="block mb-2">
                        Verifique os seguintes campos:
                    </strong>

                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- =================================================
                 2. CARTÃO DO PERFIL
            ================================================== --}}

            <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">

                {{-- BANNER --}}

                <div class="profile-banner flex items-center justify-end pr-10">

                    <div class="profile-circle"
                         style="width:260px;height:260px;right:-40px;top:-50px;">
                    </div>

                    <div class="profile-circle"
                         style="width:175px;height:175px;right:55px;top:5px;">
                    </div>

                    <div class="profile-circle"
                         style="width:120px;height:120px;right:145px;bottom:-35px;">
                    </div>

                    <div class="relative text-white/10 text-7xl mr-8">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                </div>


                {{-- INFORMAÇÕES --}}

                <div class="profile-info">

                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">

                        {{-- AVATAR E DADOS --}}

                        <div class="flex flex-col sm:flex-row sm:items-end gap-4 -mt-16 relative z-10">

                            <div class="relative flex-shrink-0">

                                @if($avatarUrl)

                                    <img
                                        src="{{ $avatarUrl }}"
                                        alt="Foto de {{ $nomeUsuario }}"
                                        class="profile-avatar"
                                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                    >

                                    <div class="profile-avatar items-center justify-center text-indigo-900 text-4xl"
                                         style="display:none;">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                @else

                                    <div class="profile-avatar flex items-center justify-center text-indigo-900 text-4xl">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                @endif

                                <button
                                    type="button"
                                    onclick="abrirModalPerfil()"
                                    aria-label="Editar foto do perfil"
                                    class="absolute bottom-1 right-1 bg-orange-600 hover:bg-orange-700 text-white w-9 h-9 rounded-full shadow flex items-center justify-center transition"
                                >
                                    <i class="fa-solid fa-camera text-sm"></i>
                                </button>

                            </div>


                            {{-- DADOS PESSOAIS --}}

                            <div class="pb-1 min-w-0">

                                <h1 class="profile-name">
                                    {{ $nomeUsuario }}
                                </h1>

                                <div class="profile-detail flex flex-wrap items-center gap-x-4 gap-y-2 mt-2">

                                    @if($emailUsuario)
                                        <span>
                                            <i class="fa-regular fa-envelope mr-1"></i>
                                            {{ $emailUsuario }}
                                        </span>
                                    @endif

                                    @if($turmaUsuario)
                                        <span>
                                            <i class="fa-regular fa-id-card mr-1"></i>
                                            {{ $turmaUsuario }}
                                        </span>
                                    @endif

                                </div>
                            </div>
                        </div>


                        {{-- BOTÃO EDITAR --}}

                        <div class="md:mb-1">

                            <button
                                type="button"
                                onclick="abrirModalPerfil()"
                                class="profile-edit-button"
                            >
                                <i class="fa-solid fa-pen mr-2"></i>
                                Editar perfil
                            </button>

                        </div>

                    </div>

                </div>

            </section>


            {{-- =================================================
                 3. ESTATÍSTICAS
            ================================================== --}}

            <section class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

                @foreach($estatisticas as $estatistica)

                    <div class="profile-stat flex flex-col items-center text-center">

                        <div class="profile-stat-icon mb-3"
                             style="background:{{ $estatistica['fundo'] }};color:{{ $estatistica['cor'] }};">

                            <i class="fa-solid {{ $estatistica['icone'] }}"></i>

                        </div>

                        <span class="profile-stat-number">
                            {{ number_format($estatistica['valor'], 0, ',', '.') }}
                        </span>

                        <span class="profile-stat-label mt-1">
                            {{ $estatistica['titulo'] }}
                        </span>

                    </div>

                @endforeach

            </section>


            {{-- =================================================
                 4. FAVORITOS E HISTÓRICO DE RESERVAS
            ================================================== --}}

            <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">


                {{-- FAVORITOS --}}

                <div class="profile-panel">

                    <div class="flex items-center justify-between gap-3 mb-5">

                        <div>
                            <h2 class="profile-panel-title">
                                <i class="fa-solid fa-heart text-orange-600 mr-2"></i>
                                Meus favoritos
                            </h2>

                            <p class="profile-panel-subtitle mt-1">
                                Livros que você salvou na sua lista.
                            </p>
                        </div>

                        @if(\Illuminate\Support\Facades\Route::has('usuario.favoritos'))

                            <a href="{{ route('usuario.favoritos') }}"
                               class="text-xs font-semibold text-orange-600 hover:underline whitespace-nowrap">

                                Ver todos
                                <i class="fa-solid fa-arrow-right ml-1"></i>

                            </a>

                        @endif

                    </div>


                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        @forelse($ultimosFavoritos as $livro)

                            @php
                                $capa = $livro->capa_livro ?? null;
                                $capaUrl = null;

                                if ($capa) {
                                    $capaUrl = \Illuminate\Support\Str::startsWith(
                                        $capa,
                                        ['http://', 'https://']
                                    )
                                        ? $capa
                                        : asset(
                                            'storage/' .
                                            ltrim(
                                                str_replace(
                                                    ['storage/', 'public/', '/storage/', '/public/'],
                                                    '',
                                                    $capa
                                                ),
                                                '/'
                                            )
                                        );
                                }
                            @endphp


                            <div class="profile-book-card">

                                {{-- REMOVER FAVORITO --}}

                                <form
                                    action="{{ route('usuario.favoritos.toggle', $livro->id_livro) }}"
                                    method="POST"
                                    class="absolute top-3 right-3 z-10"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="bg-white shadow rounded-full w-9 h-9 flex items-center justify-center text-red-500 hover:bg-red-50"
                                        title="Remover dos favoritos"
                                    >
                                        <i class="fa-solid fa-heart"></i>
                                    </button>

                                </form>


                                {{-- CAPA --}}

                                <div class="profile-book-cover">

                                    @if($capaUrl)

                                        <img
                                            src="{{ $capaUrl }}"
                                            alt="{{ $livro->titulo_livro ?? 'Capa do livro' }}"
                                            loading="lazy"
                                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                        >

                                        <div class="w-full h-full items-center justify-center text-gray-400 text-4xl"
                                             style="display:none;">
                                            <i class="fa-solid fa-book"></i>
                                        </div>

                                    @else

                                        <i class="fa-solid fa-book text-gray-400 text-4xl"></i>

                                    @endif

                                </div>


                                {{-- INFORMAÇÕES --}}

                                <h3 class="profile-item-title">
                                    {{ $livro->titulo_livro ?? 'Livro sem título' }}
                                </h3>

                                <p class="profile-item-description">
                                    {{ $livro->autor_livro ?? 'Autor não informado' }}
                                </p>

                                <div class="mt-3">
                                    <span class="text-xs font-semibold text-orange-600">
                                        <i class="fa-solid fa-heart mr-1"></i>
                                        Favoritado
                                    </span>
                                </div>

                            </div>

                        @empty

                            <div class="col-span-full text-center py-10">

                                <i class="fa-regular fa-heart text-5xl text-gray-300 mb-3"></i>

                                <h3 class="font-bold text-gray-700">
                                    Nenhum livro nos favoritos
                                </h3>

                                <p class="text-xs text-gray-500 mt-2">
                                    Explore a biblioteca e favorite os livros que deseja acompanhar.
                                </p>

                            </div>

                        @endforelse

                    </div>

                </div>


                {{-- HISTÓRICO DE RESERVAS --}}

                <div class="profile-panel">

                    <div class="flex items-center justify-between gap-3 mb-5">

                        <div>
                            <h2 class="profile-panel-title">
                                <i class="fa-solid fa-calendar-check text-green-600 mr-2"></i>
                                Histórico de reservas
                            </h2>

                            <p class="profile-panel-subtitle mt-1">
                                Acompanhe suas solicitações de reserva.
                            </p>
                        </div>

                    </div>


                    <div>

                        @forelse($ultimasReservas as $reserva)

                            @php
                                $status = $reserva->status_reserva ?? 'Em análise';

                                $statusNormalizado = mb_strtolower(
                                    trim((string) $status)
                                );

                                if (in_array($statusNormalizado, [
                                    'aprovada',
                                    'aprovado',
                                    'confirmada',
                                    'confirmado',
                                    'concluída',
                                    'concluido'
                                ])) {

                                    $classeStatus = 'profile-status-green';

                                } elseif (in_array($statusNormalizado, [
                                    'cancelada',
                                    'cancelado',
                                    'rejeitada',
                                    'rejeitado',
                                    'recusada',
                                    'recusado'
                                ])) {

                                    $classeStatus = 'profile-status-red';

                                } elseif (in_array($statusNormalizado, [
                                    'pendente',
                                    'em análise',
                                    'em analise',
                                    'aguardando'
                                ])) {

                                    $classeStatus = 'profile-status-yellow';

                                } else {

                                    $classeStatus = 'profile-status-gray';

                                }

                                $dataReserva = $reserva->data_reserva ?? null;
                            @endphp


                            <div class="profile-reservation-item">

                                {{-- ÍCONE --}}

                                <div class="profile-reservation-icon bg-green-50 text-green-600">

                                    <i class="fa-solid fa-book text-xl"></i>

                                </div>


                                {{-- DADOS DA RESERVA --}}

                                <div class="min-w-0 flex-1">

                                    <h3 class="profile-item-title">
                                        {{ $reserva->titulo_livro ?? 'Livro não identificado' }}
                                    </h3>

                                    <p class="profile-item-description">

                                        <i class="fa-regular fa-calendar mr-1"></i>

                                        @if($dataReserva)
                                            {{ $dataReserva }}
                                        @else
                                            Data não informada
                                        @endif

                                    </p>

                                </div>


                                {{-- STATUS --}}

                                <div class="text-right">

                                    <span class="profile-status {{ $classeStatus }}">
                                        {{ $status }}
                                    </span>

                                </div>

                            </div>


                        @empty

                            <div class="text-center py-10">

                                <i class="fa-regular fa-calendar-xmark text-5xl text-gray-300 mb-3"></i>

                                <h3 class="font-bold text-gray-700">
                                    Nenhuma reserva encontrada
                                </h3>

                                <p class="text-xs text-gray-500 mt-2">
                                    Suas reservas aparecerão aqui quando você solicitar um livro.
                                </p>

                            </div>

                        @endforelse

                    </div>

                </div>

            </section>


            {{-- =================================================
                 5. RODAPÉ
            ================================================== --}}

            <footer class="text-center text-gray-400 text-xs mt-8 py-5 border-t border-gray-200">
                © {{ date('Y') }} BIBLIO-TEK — Sistema de Biblioteca Digital.
            </footer>

        </main>

    </div>

</div>


{{-- ========================================================
     6. MODAL DE EDIÇÃO
======================================================== --}}

<div
    id="edit-modal"
    class="profile-modal fixed inset-0 hidden items-center justify-center z-50 px-4 py-6"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-title"
>

    <div class="profile-modal-content bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl relative">

        {{-- FECHAR --}}

        <button
            type="button"
            onclick="fecharModalPerfil()"
            aria-label="Fechar modal"
            class="absolute top-5 right-5 text-gray-400 hover:text-gray-700"
        >
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>


        <h2 id="modal-title" class="text-xl font-bold text-[#0a1128] mb-2">
            Editar perfil
        </h2>

        <p class="text-sm text-gray-500 mb-6">
            Atualize suas informações pessoais.
        </p>


        {{-- FORMULÁRIO --}}

        <form
            action="{{ route('usuario.perfil.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-5"
        >

            @csrf
            @method('PUT')


            {{-- NOME --}}

            <div>

                <label for="name" class="profile-label">
                    Nome completo
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $nomeUsuario) }}"
                    maxlength="255"
                    required
                    class="profile-input"
                    placeholder="Digite seu nome completo"
                >

                @error('name')
                    <p class="text-xs text-red-600 mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- EMAIL --}}

            <div>

                <label for="email" class="profile-label">
                    E-mail
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $emailUsuario) }}"
                    maxlength="255"
                    required
                    class="profile-input"
                    placeholder="Digite seu e-mail"
                >

                @error('email')
                    <p class="text-xs text-red-600 mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- TURMA --}}

            @if($podeEditarTurma)

                <div>

                    <label for="turma" class="profile-label">
                        Turma
                    </label>

                    <input
                        type="text"
                        id="turma"
                        name="turma"
                        value="{{ old('turma', $turmaUsuario) }}"
                        maxlength="100"
                        class="profile-input"
                        placeholder="Informe sua turma"
                    >

                    @error('turma')
                        <p class="text-xs text-red-600 mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            @endif


            {{-- AVATAR --}}

            @if($podeAlterarAvatar)

                <div>

                    <label for="avatar" class="profile-label">
                        Foto de perfil
                    </label>

                    <input
                        type="file"
                        id="avatar"
                        name="avatar"
                        accept="image/jpeg,image/png,image/webp"
                        class="profile-input"
                    >

                    <p class="text-xs text-gray-500 mt-2">
                        JPG, PNG ou WEBP. Tamanho máximo de 2 MB.
                    </p>

                    @error('avatar')
                        <p class="text-xs text-red-600 mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            @else

                <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg text-xs text-amber-800">

                    <i class="fa-solid fa-circle-info mr-1"></i>

                    Seu cadastro não possui uma coluna de foto de perfil.

                </div>

            @endif


            {{-- BOTÕES --}}

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">

                <button
                    type="button"
                    onclick="fecharModalPerfil()"
                    class="profile-button-secondary"
                >
                    Cancelar
                </button>

                <button
                    type="submit"
                    class="profile-button-primary"
                >
                    <i class="fa-solid fa-floppy-disk mr-2"></i>
                    Salvar alterações
                </button>

            </div>

        </form>

    </div>

</div>


{{-- ========================================================
     7. JAVASCRIPT
======================================================== --}}

<script>
    const modalPerfil = document.getElementById('edit-modal');


    // Abrir modal.

    function abrirModalPerfil() {
        if (!modalPerfil) {
            return;
        }

        modalPerfil.classList.remove('hidden');
        modalPerfil.classList.add('flex');

        document.body.classList.add('overflow-hidden');
    }


    // Fechar modal.

    function fecharModalPerfil() {
        if (!modalPerfil) {
            return;
        }

        modalPerfil.classList.add('hidden');
        modalPerfil.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');
    }


    // Fechar ao clicar fora.

    if (modalPerfil) {
        modalPerfil.addEventListener('click', function(event) {
            if (event.target === modalPerfil) {
                fecharModalPerfil();
            }
        });
    }


    // Fechar com ESC.

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            fecharModalPerfil();
        }
    });


    // Reabrir modal quando houver erros.

    @if($errors->any())
        abrirModalPerfil();
    @endif
</script>

</body>
</html>
