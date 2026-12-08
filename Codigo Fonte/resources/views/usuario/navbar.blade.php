
<nav class="navbar bg-white border-bottom px-3 px-md-4 py-3">

    <div class="container-fluid p-0">

        {{-- BARRA DE PESQUISA --}}
        <div class="flex-grow-1 me-3" style="max-width: 600px;">

            <div class="input-group">

                <span class="input-group-text bg-light border-0">
                    <i class="bi bi-search text-secondary"></i>
                </span>

                <input
                    type="search"
                    name="busca"
                    class="form-control bg-light border-0 shadow-none"
                    placeholder="Pesquisar livros, autores, categorias..."
                    aria-label="Pesquisar">

            </div>

        </div>

        {{-- AVATAR DO USUÁRIO --}}
        <div class="d-flex align-items-center">

            <a href="{{ route('usuario.perfil') }}"
               class="rounded-circle overflow-hidden d-flex align-items-center justify-content-center border shadow-sm text-decoration-none"
               style="width: 44px; height: 44px; background: #f1f3f5;"
               title="Meu perfil"
               aria-label="Meu perfil">

                @if(!empty($avatarUrl))

                    <img
                        src="{{ $avatarUrl }}"
                        alt="{{ $usuarioNavbar->nome_usuario ?? 'Foto do usuário' }}"
                        class="w-100 h-100"
                        style="object-fit: cover;"
                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none');">

                    {{-- AVATAR PADRÃO CASO A IMAGEM FALHE --}}
                    <i class="bi bi-person-fill fs-3 text-secondary d-none"></i>

                @else

                    {{-- AVATAR PADRÃO --}}
                    <i class="bi bi-person-fill fs-3 text-secondary"></i>

                @endif

            </a>

        </div>

    </div>

</nav>
