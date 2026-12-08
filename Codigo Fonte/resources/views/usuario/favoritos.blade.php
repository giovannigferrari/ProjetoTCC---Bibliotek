
@extends('layouts.app')

@section('title', 'Meus Favoritos')

@section('content')

<div class="d-flex min-vh-100 bg-light">

    {{-- SIDEBAR --}}
    <div class="position-sticky top-0 d-none d-lg-block"
         style="height: 100vh; z-index: 100;">

        @include('usuario.sidebar')

    </div>

    <main class="flex-grow-1 min-w-0">

        {{-- NAVBAR --}}
        @include('usuario.navbar')

        <div class="container-fluid px-3 px-md-4 py-4">

            {{-- MENSAGEM --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm">

                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>
            @endif


            {{-- CABEÇALHO --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded-4 d-flex align-items-center justify-content-center"
                         style="width: 56px; height: 56px; background: #fdeee9; color: #E25C3C;">

                        <i class="bi bi-heart-fill fs-3"></i>

                    </div>

                    <div>

                        <h2 class="fw-bold text-dark mb-1">
                            Meus Favoritos
                        </h2>

                        <p class="text-muted mb-0">

                            {{ $favoritos->total() }}
                            {{ $favoritos->total() === 1 ? 'livro salvo' : 'livros salvos' }}

                        </p>

                    </div>

                </div>

                <a href="{{ route('usuario.biblioteca') }}"
                   class="btn btn-outline-dark rounded-pill px-4">

                    <i class="bi bi-arrow-left me-2"></i>
                    Voltar à biblioteca

                </a>

            </div>


            {{-- PESQUISA --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-body p-3">

                    <form method="GET"
                          action="{{ route('usuario.favoritos') }}"
                          class="d-flex flex-column flex-md-row gap-2">

                        <input type="text"
                               name="busca"
                               class="form-control"
                               placeholder="Pesquisar por título ou autor..."
                               value="{{ request('busca') }}">

                        <button type="submit"
                                class="btn text-white px-4"
                                style="background: #E25C3C;">

                            <i class="bi bi-search me-1"></i>
                            Buscar

                        </button>

                        <a href="{{ route('usuario.favoritos') }}"
                           class="btn btn-outline-secondary">

                            Limpar

                        </a>

                    </form>

                </div>

            </div>


            {{-- LIVROS FAVORITOS --}}
            @if($favoritos->count() > 0)

                <div class="row g-4">

                    @foreach($favoritos as $livro)

                        @php
                            $capa = $livro->capa_livro ?? null;

                            if ($capa) {
                                if (
                                    \Illuminate\Support\Str::startsWith(
                                        $capa,
                                        ['http://', 'https://']
                                    )
                                ) {
                                    $capaUrl = $capa;
                                } else {
                                    $capa = preg_replace(
                                        '#^(storage/|public/)#',
                                        '',
                                        ltrim($capa, '/')
                                    );

                                    $capaUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($capa);
                                }
                            } else {
                                $capaUrl = null;
                            }

                            $status = $livro->status_livro ?? 'Não informado';
                        @endphp

                        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">

                                {{-- CAPA --}}
                                <div class="position-relative bg-light d-flex align-items-center justify-content-center"
                                     style="height: 230px;">

                                    @if($capaUrl)

                                        <img src="{{ $capaUrl }}"
                                             alt="Capa de {{ $livro->titulo_livro }}"
                                             class="w-100 h-100"
                                             style="object-fit: contain;"
                                             onerror="this.style.display='none';">

                                    @else

                                        <i class="bi bi-book text-secondary display-3"></i>

                                    @endif

                                    {{-- CORAÇÃO --}}
                                    <form method="POST"
                                          action="{{ route('usuario.favoritos.toggle', $livro->id_livro) }}"
                                          class="position-absolute top-0 end-0 m-3">

                                        @csrf

                                        <button type="submit"
                                                class="btn btn-light rounded-circle shadow-sm"
                                                style="width: 42px; height: 42px;"
                                                title="Remover dos favoritos"
                                                onclick="return confirm('Deseja remover este livro dos favoritos?')">

                                            <i class="bi bi-heart-fill text-danger fs-5"></i>

                                        </button>

                                    </form>

                                </div>


                                {{-- INFORMAÇÕES --}}
                                <div class="card-body d-flex flex-column p-3">

                                    <span class="badge bg-light text-secondary border align-self-start mb-2">

                                        {{ $livro->categoria_livro ?? 'Geral' }}

                                    </span>

                                    <h5 class="fw-bold text-dark mb-2">

                                        {{ $livro->titulo_livro ?? 'Livro sem título' }}

                                    </h5>

                                    <p class="text-muted small mb-2">

                                        <i class="bi bi-person me-1"></i>
                                        {{ $livro->autor_livro ?? 'Autor não informado' }}

                                    </p>

                                    <p class="small text-muted">

                                        Status:
                                        <strong>{{ $status }}</strong>

                                    </p>

                                    <div class="mt-auto">

                                        <a href="{{ route('usuario.livros.show', $livro->id_livro) }}"
                                           class="btn btn-outline-dark rounded-pill w-100">

                                            <i class="bi bi-eye me-2"></i>
                                            Ver detalhes

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- PAGINAÇÃO --}}
                <div class="d-flex justify-content-center mt-4">

                    {{ $favoritos->links() }}

                </div>

            @else

                {{-- ESTADO VAZIO --}}
                <div class="card border-0 shadow-sm rounded-4 bg-white">

                    <div class="card-body text-center py-5">

                        <i class="bi bi-heart display-1 text-secondary opacity-50"></i>

                        <h4 class="fw-bold text-dark mt-3">
                            Você ainda não possui favoritos
                        </h4>

                        <p class="text-muted">
                            Explore a biblioteca e clique no coração dos livros que deseja salvar.
                        </p>

                        <a href="{{ route('usuario.biblioteca') }}"
                           class="btn text-white rounded-pill px-4"
                           style="background: #E25C3C;">

                            <i class="bi bi-book me-2"></i>
                            Explorar biblioteca

                        </a>

                    </div>

                </div>

            @endif

        </div>

    </main>

</div>

@endsection
