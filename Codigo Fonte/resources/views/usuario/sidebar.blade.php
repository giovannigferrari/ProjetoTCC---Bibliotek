
<style>
    /* =========================================
       SIDEBAR BIBLIO-TEK
    ========================================= */

    .bibliotek-sidebar {
        width: 256px;
        min-width: 256px;
        min-height: 100vh;
        background-color: #090D28;
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex-shrink: 0;
        color: #ffffff;
        box-sizing: border-box;
        user-select: none;
        border-right: 1px solid rgba(148, 163, 184, 0.12);
    }


    /* =========================================
       LOGO
    ========================================= */

    .sidebar-brand {
        margin-bottom: 32px;
        padding: 8px 4px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
    }

    .sidebar-logo {
        display: block;
        width: 100%;
        max-width: 220px;
        height: auto;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .sidebar-brand:hover .sidebar-logo {
        transform: scale(1.03);
    }

    .sidebar-subtitle {
        margin-top: 8px;
        color: #f97316;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }


    /* =========================================
       LINKS DE NAVEGAÇÃO
    ========================================= */

    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .sidebar-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;

        padding: 12px 16px;
        border-radius: 12px;

        color: #9ca3af !important;
        background-color: transparent;

        text-decoration: none;
        font-size: 14px;
        font-weight: 500;

        overflow: hidden;
        transition: all 0.2s ease-in-out;
    }


    /* Ícones */

    .sidebar-link i {
        font-size: 19px;
        color: #9ca3af;
        transition: all 0.2s ease-in-out;
    }


    /* Efeito de hover */

    .sidebar-link:hover:not(.active) {
        background-color: rgba(30, 41, 59, 0.75);
        color: #ffffff !important;
        transform: translateX(4px);
    }

    .sidebar-link:hover:not(.active) i {
        color: #f97316;
        transform: scale(1.1);
    }


    /* Barra lateral no hover */

    .sidebar-link::before {
        content: "";
        position: absolute;
        left: 0;
        top: 50%;

        width: 4px;
        height: 0;

        background-color: #f97316;
        border-radius: 0 4px 4px 0;

        transform: translateY(-50%);
        transition: height 0.2s ease-in-out;
    }

    .sidebar-link:hover:not(.active)::before {
        height: 24px;
    }


    /* =========================================
       ITEM ATIVO
    ========================================= */

    .sidebar-link.active {
        background-color: #ea580c;
        color: #ffffff !important;

        box-shadow: 0 8px 18px rgba(234, 88, 12, 0.25);
    }

    .sidebar-link.active i {
        color: #ffffff;
    }


    /* =========================================
       RODAPÉ / SAIR
    ========================================= */

    .sidebar-footer {
        padding-top: 16px;
        border-top: 1px solid rgba(148, 163, 184, 0.15);
    }

    .sidebar-logout {
        width: 100%;
        border: none;
        background: transparent;

        display: flex;
        align-items: center;
        gap: 14px;

        padding: 12px 16px;
        border-radius: 12px;

        color: #9ca3af;
        font-size: 14px;
        font-weight: 500;

        text-align: left;
        transition: all 0.2s ease-in-out;
    }

    .sidebar-logout i {
        font-size: 19px;
        transition: all 0.2s ease-in-out;
    }

    .sidebar-logout:hover {
        background-color: rgba(239, 68, 68, 0.10);
        color: #f87171;
    }

    .sidebar-logout:hover i {
        color: #f87171;
        transform: translateX(-3px);
    }


    /* =========================================
       RESPONSIVIDADE
    ========================================= */

    @media (max-width: 768px) {
        .bibliotek-sidebar {
            width: 220px;
            min-width: 220px;
        }

        .sidebar-logo {
            max-width: 190px;
        }
    }

</style>


{{-- =========================================
     SIDEBAR DO USUÁRIO
========================================= --}}

<aside class="bibliotek-sidebar">

    <div>

        {{-- LOGO BIBLIO-TEK --}}
        <a href="{{ route('usuario.home') }}"
           class="sidebar-brand">

            <img
                src="{{ asset('images/bibliotek-logo.png') }}"
                alt="BIBLIO-TEK"
                class="sidebar-logo"
            >

            <span class="sidebar-subtitle">
                Área do Usuário
            </span>

        </a>


        {{-- MENU DE NAVEGAÇÃO --}}
        <nav class="sidebar-nav">

            {{-- Início --}}
            <a href="{{ route('usuario.home') }}"
               class="sidebar-link {{ request()->routeIs('usuario.home') ? 'active' : '' }}">

                <i class="bi bi-grid-fill"></i>

                <span>Início</span>

            </a>


            {{-- Favoritos --}}
            <a href="{{ route('usuario.favoritos') }}"
               class="sidebar-link {{ request()->routeIs('usuario.favoritos') ? 'active' : '' }}">

                <i class="bi bi-heart"></i>

                <span>Favoritos</span>

            </a>


            {{-- Histórico --}}
            <a href="{{ route('usuario.historico') }}"
               class="sidebar-link {{ request()->routeIs('usuario.historico') ? 'active' : '' }}">

                <i class="bi bi-clock-history"></i>

                <span>Histórico</span>

            </a>


            {{-- Biblioteca --}}
            <a href="{{ route('usuario.biblioteca') }}"
               class="sidebar-link {{ request()->routeIs('usuario.biblioteca') ? 'active' : '' }}">

                <i class="bi bi-book"></i>

                <span>Biblioteca</span>

            </a>


            {{-- Perfil --}}
            <a href="{{ route('usuario.perfil') }}"
               class="sidebar-link {{ request()->routeIs('usuario.perfil') ? 'active' : '' }}">

                <i class="bi bi-person"></i>

                <span>Perfil</span>

            </a>

        </nav>

    </div>


    {{-- =====================================
         RODAPÉ
    ===================================== --}}

    <div class="sidebar-footer">

        {{-- BOTÃO SAIR --}}
        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit" class="sidebar-logout">

                <i class="bi bi-box-arrow-left"></i>

                <span>Sair</span>

            </button>

        </form>

    </div>

</aside>
