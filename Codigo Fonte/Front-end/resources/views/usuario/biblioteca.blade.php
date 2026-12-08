
@extends('layouts.app')

@section('title', 'Biblioteca')

@php
    $livrosPopulares = $livrosPopulares ?? collect();
    $tccs = $tccs ?? collect();
    $destaques = $destaques ?? $tccs;

    $totalLivros = $totalLivros ?? $livrosPopulares->count();
    $totalTccs = $totalTccs ?? $destaques->count();

    // Gera URLs de capas e arquivos.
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

        return \Illuminate\Support\Facades\Storage::disk('public')->url($arquivo);
    };
@endphp

@section('content')

<div class="d-flex min-vh-100 bg-light">

    {{-- SIDEBAR --}}
    <div class="position-sticky top-0 d-none d-lg-block"
         style="height: 100vh; z-index: 100;">

        @include('usuario.sidebar')

    </div>

    {{-- CONTEÚDO PRINCIPAL --}}
    <main class="flex-grow-1 overflow-y-auto min-w-0">

        {{-- NAVBAR --}}
        @include('usuario.navbar')

        <div class="container-fluid px-3 px-md-4 py-4">

            {{-- MENSAGENS --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4">

                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4">

                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>
            @endif

            {{-- CABEÇALHO --}}
            <div class="mb-5 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded-4 d-flex align-items-center justify-content-center shadow-sm"
                         style="width: 56px; height: 56px; background-color: #fdeee9; color: #E25C3C;">

                        <i class="bi bi-journal-richtext fs-3"></i>

                    </div>

                    <div>
                        <h2 class="fw-bold text-dark mb-1 fs-3">
                            Biblioteca do Sistema
                        </h2>

                        <p class="text-muted mb-0">
                            Explore o acervo completo de livros e trabalhos acadêmicos.
                        </p>
                    </div>

                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">

                    {{-- BOTÃO MEUS FAVORITOS --}}
                    <a href="{{ route('usuario.favoritos') }}"
                       class="btn btn-outline-danger rounded-pill px-3 py-2 fw-semibold">

                        <i class="bi bi-heart-fill me-2"></i>
                        Meus favoritos

                    </a>

                    {{-- ABAS --}}

                            <ul class="nav nav-pills bibliotek-tabs" role="tablist">

                                <li class="nav-item" role="presentation">

                                    <button class="nav-link active rounded-pill px-4 py-2 fw-semibold"
                                            id="livros-tab"
                                            data-bs-toggle="tab"
                                            data-bs-target="#livros-pane"
                                            type="button"
                                            role="tab"
                                            aria-controls="livros-pane"
                                            aria-selected="true">

                                        <i class="bi bi-book me-1"></i>
                                        Livros

                                    </button>

                                </li>

                                <li class="nav-item" role="presentation">

                                    <button class="nav-link rounded-pill px-4 py-2 fw-semibold"
                                            id="tccs-tab"
                                            data-bs-toggle="tab"
                                            data-bs-target="#tccs-pane"
                                            type="button"
                                            role="tab"
                                            aria-controls="tccs-pane"
                                            aria-selected="false">

                                        <i class="bi bi-mortarboard me-1"></i>
                                        TCCs

                                    </button>

                        </li>

                    </ul>

                </div>

            </div>


            {{-- CONTEÚDO DAS ABAS --}}
            <div class="tab-content" id="bibliotecaTabContent">

                {{-- =================================================
                     ABA LIVROS
                ================================================== --}}
                <div class="tab-pane fade show active"
                     id="livros-pane"
                     role="tabpanel">

                    <div class="mb-4 d-flex align-items-center justify-content-between gap-2 flex-wrap">

                        <div>
                            <h4 class="fw-bold text-dark mb-1">
                                Livros Mais Bem Avaliados
                            </h4>

                            <p class="text-muted small mb-0">
                                Confira os livros disponíveis no acervo da biblioteca.
                            </p>
                        </div>

                        <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">
                            <i class="bi bi-book-half text-muted me-1"></i>
                            {{ $totalLivros }} livros cadastrados
                        </span>

                    </div>


                    @if($livrosPopulares->isNotEmpty())

                        <div class="row g-4 mb-5">

                            @foreach($livrosPopulares as $livro)

                                @php
                                    $capaUrl = $urlArquivo($livro->capa_livro ?? null);

                                    $statusLivro = $livro->status_livro ?? 'Disponível';

                                    $avaliacao = (float) ($livro->avaliacao_livro ?? 0);

                                    $estaFavoritado = (bool) ($livro->favorito ?? false);

                                    $urlDetalhesLivro = route(
                                        'usuario.livros.show',
                                        $livro->id_livro
                                    );
                                @endphp

                                <div class="col-12 col-sm-6 col-lg-3">

                                    <div class="card bg-white border-0 shadow-sm rounded-4 overflow-hidden h-100 position-relative p-3 card-hover"
                                         style="transition: all 0.25s ease;">

                                        {{-- SELO POPULAR --}}
                                        <span class="position-absolute top-0 start-0 m-3 badge bg-warning text-dark fw-semibold px-2 py-2 shadow-sm"
                                              style="z-index: 3;">

                                            <i class="bi bi-fire me-1"></i>
                                            Popular

                                        </span>


                                        {{-- BOTÃO FAVORITO --}}
                                        <form method="POST"
                                              action="{{ route('usuario.favoritos.toggle', $livro->id_livro) }}"
                                              class="position-absolute top-0 end-0 m-3"
                                              style="z-index: 5;">

                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                                                    style="width: 42px; height: 42px;"
                                                    title="{{ $estaFavoritado ? 'Remover dos favoritos' : 'Adicionar aos favoritos' }}"
                                                    aria-label="{{ $estaFavoritado ? 'Remover dos favoritos' : 'Adicionar aos favoritos' }}">

                                                @if($estaFavoritado)

                                                    <i class="bi bi-heart-fill text-danger fs-5"></i>

                                                @else

                                                    <i class="bi bi-heart text-dark fs-5"></i>

                                                @endif

                                            </button>

                                        </form>


                                        {{-- LINK PARA DETALHES --}}
                                        <a href="{{ $urlDetalhesLivro }}"
                                           class="text-decoration-none text-reset d-flex flex-column flex-grow-1">

                                            {{-- CAPA --}}
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center mb-3 position-relative overflow-hidden"
                                                 style="height: 200px;">

                                                @if($capaUrl)

                                                    <img src="{{ $capaUrl }}"
                                                         alt="Capa de {{ $livro->titulo_livro }}"
                                                         class="w-100 h-100 object-fit-cover rounded-3"
                                                         loading="lazy"
                                                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none');">

                                                    <div class="d-none text-secondary opacity-50">
                                                        <i class="bi bi-book display-4"></i>
                                                    </div>

                                                @else

                                                    <div class="text-secondary opacity-50">
                                                        <i class="bi bi-book display-4"></i>
                                                    </div>

                                                @endif

                                            </div>


                                            {{-- CATEGORIA --}}
                                            <span class="badge bg-light text-secondary border mb-2 fw-normal px-2 py-1 align-self-start">

                                                {{ $livro->categoria_livro ?? 'Geral' }}

                                            </span>


                                            {{-- TÍTULO --}}
                                            <h5 class="fw-bold text-dark mb-1 text-truncate"
                                                title="{{ $livro->titulo_livro }}">

                                                {{ $livro->titulo_livro ?? 'Livro sem título' }}

                                            </h5>


                                            {{-- AUTOR --}}
                                            <p class="text-muted small mb-3 text-truncate">

                                                Autor:
                                                {{ $livro->autor_livro ?: 'Não informado' }}

                                            </p>


                                            {{-- STATUS E AVALIAÇÃO --}}
                                            <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">

                                                <span class="badge rounded-pill px-2 py-1
                                                    {{ mb_strtolower($statusLivro) === 'disponível' || mb_strtolower($statusLivro) === 'disponivel'
                                                        ? 'bg-success-subtle text-success'
                                                        : 'bg-danger-subtle text-danger' }}">

                                                    {{ $statusLivro }}

                                                </span>

                                                <span class="small text-warning fw-bold d-flex align-items-center gap-1">

                                                    <i class="bi bi-star-fill"></i>

                                                    {{ number_format($avaliacao, 1, ',', '.') }}

                                                </span>

                                            </div>

                                        </a>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted mb-5 bg-white">

                            <div class="py-4">

                                <i class="bi bi-book fs-1 d-block mb-3 text-secondary opacity-50"></i>

                                <h5 class="fw-bold text-dark">
                                    Nenhum livro cadastrado
                                </h5>

                                <p class="mb-0 small text-muted">
                                    Ainda não existem livros disponíveis na biblioteca.
                                </p>

                            </div>

                        </div>

                    @endif

                </div>


                {{-- =================================================
                     ABA TCCs
                ================================================== --}}
                <div class="tab-pane fade"
                     id="tccs-pane"
                     role="tabpanel">

                    <div class="mb-4 d-flex align-items-center justify-content-between gap-2 flex-wrap">

                        <div>
                            <h4 class="fw-bold text-dark mb-1">
                                TCCs em Destaque
                            </h4>

                            <p class="text-muted small mb-0">
                                Consulte os trabalhos acadêmicos disponíveis.
                            </p>
                        </div>

                        <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">

                            <i class="bi bi-mortarboard text-muted me-1"></i>
                            {{ $totalTccs }} TCCs cadastrados

                        </span>

                    </div>


                    @if($destaques->isNotEmpty())

                        <div class="row g-4 mb-5">

                            @foreach($destaques as $tcc)

                                @php
                                    $capaTccUrl = $urlArquivo($tcc->capa_tcc ?? null);

                                    $arquivoPdfUrl = $urlArquivo($tcc->arquivo_pdf ?? null);

                                    $urlDetalhesTcc = route(
                                        'usuario.tccs.show',
                                        $tcc->id_tcc
                                    );
                                @endphp

                                <div class="col-12 col-md-6 col-xl-4">

                                    <div class="card bg-white border-0 shadow-sm rounded-4 overflow-hidden h-100 position-relative card-hover"
                                         style="transition: all 0.25s ease;">

                                        {{-- SELO DESTAQUE --}}
                                        <span class="position-absolute top-0 start-0 m-3 badge bg-warning text-dark fw-semibold px-3 py-2 shadow-sm"
                                              style="z-index: 2;">

                                            <i class="bi bi-star-fill me-1"></i>
                                            Destaque

                                        </span>


                                        {{-- CONTEÚDO CLICÁVEL --}}
                                        <a href="{{ $urlDetalhesTcc }}"
                                           class="text-decoration-none text-reset d-block">

                                            {{-- CAPA --}}
                                            <div class="bg-dark position-relative overflow-hidden"
                                                 style="height: 180px;">

                                                @if($capaTccUrl)

                                                    <img src="{{ $capaTccUrl }}"
                                                         alt="Capa do TCC"
                                                         class="w-100 h-100 object-fit-cover"
                                                         loading="lazy"
                                                         onerror="this.style.display='none';">

                                                @else

                                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white bg-secondary">

                                                        <i class="bi bi-file-earmark-pdf fs-1"></i>

                                                    </div>

                                                @endif

                                            </div>


                                            {{-- INFORMAÇÕES --}}
                                            <div class="card-body p-4 pb-2">

                                                <h5 class="fw-bold text-dark mb-2 text-truncate"
                                                    title="{{ $tcc->titulo_tcc ?? '' }}">

                                                    {{ $tcc->titulo_tcc ?? 'TCC sem título' }}

                                                </h5>

                                                <div class="small text-muted mb-3">

                                                    <p class="mb-1 text-truncate">
                                                        <strong>Autor:</strong>
                                                        {{ $tcc->autor_tcc ?? 'Não informado' }}
                                                    </p>

                                                    <p class="mb-1 text-truncate">
                                                        <strong>Orientador:</strong>
                                                        {{ $tcc->orientador_tcc ?? 'Não informado' }}
                                                    </p>

                                                    <p class="mb-0 text-truncate">
                                                        <strong>Curso:</strong>
                                                        {{ $tcc->curso_tcc ?? 'Não informado' }}
                                                    </p>

                                                </div>

                                                <div class="d-flex gap-2 mb-2 flex-wrap">

                                                    @if(!empty($tcc->turma_tcc))
                                                        <span class="badge bg-light text-secondary border fw-normal">
                                                            {{ $tcc->turma_tcc }}
                                                        </span>
                                                    @endif

                                                    @if(!empty($tcc->ano_tcc))
                                                        <span class="badge bg-light text-secondary border fw-normal">
                                                            {{ $tcc->ano_tcc }}
                                                        </span>
                                                    @endif

                                                </div>

                                            </div>

                                        </a>


                                        {{-- AÇÕES --}}
                                        <div class="card-footer bg-white border-0 px-4 pt-0 pb-4">

                                            <div class="d-flex gap-2 pt-3 border-top">

                                                @if($arquivoPdfUrl)

                                                    <a href="{{ $arquivoPdfUrl }}"
                                                       target="_blank"
                                                       rel="noopener noreferrer"
                                                       class="btn btn-dark flex-fill py-2 rounded-3 fw-medium">

                                                        <i class="bi bi-eye me-1"></i>
                                                        Visualizar

                                                    </a>

                                                @else

                                                    <button type="button"
                                                            class="btn btn-secondary flex-fill py-2 rounded-3"
                                                            disabled>

                                                        Indisponível

                                                    </button>

                                                @endif


                                                <a href="{{ route('usuario.tccs.download', $tcc->id_tcc) }}"
                                                   class="btn text-white flex-fill py-2 rounded-3 fw-medium"
                                                   style="background: #E25C3C;">

                                                    <i class="bi bi-download me-1"></i>
                                                    Download

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted bg-white">

                            <div class="py-4">

                                <i class="bi bi-mortarboard fs-1 d-block mb-3 text-secondary opacity-50"></i>

                                <h5 class="fw-bold text-dark">
                                    Nenhum TCC em destaque
                                </h5>

                                <p class="mb-0 small text-muted">
                                    Ainda não existem trabalhos acadêmicos disponíveis nesta seção.
                                </p>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </main>

</div>


{{-- ESTILOS --}}
<style>

/* ========================================
   CORES DAS ABAS - BIBLIO-TEK
======================================== */

.bibliotek-tabs .nav-link {
    color: #090D28;
    background-color: transparent;
    border: none;
    transition: all 0.25s ease;
}

/* Aba selecionada */
.bibliotek-tabs .nav-link.active {
    background-color: #E25C3C !important;
    color: #ffffff !important;
    box-shadow: 0 3px 8px rgba(226, 92, 60, 0.20);
}

/* Hover nas abas não selecionadas */
.bibliotek-tabs .nav-link:hover:not(.active) {
    background-color: #FDEEE9;
    color: #E25C3C;
}

/* Efeito de foco */
.bibliotek-tabs .nav-link:focus {
    box-shadow: none;
}

.bibliotek-tabs .nav-link.active:focus {
    box-shadow: 0 3px 8px rgba(226, 92, 60, 0.20);
}

/* ========================================
   EFEITO DOS CARDS
======================================== */

.card-hover {
    transition: all 0.25s ease;
}

.card-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.08) !important;
}

</style>


{{-- JAVASCRIPT DAS ABAS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const abaSalva = sessionStorage.getItem('bibliotecaAba');

    if (abaSalva) {
        const botao = document.querySelector(
            '[data-bs-target="' + abaSalva + '"]'
        );

        if (botao && window.bootstrap) {
            bootstrap.Tab.getOrCreateInstance(botao).show();
        }
    }

    document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (botao) {

        botao.addEventListener('shown.bs.tab', function (event) {

            const destino = event.target.getAttribute('data-bs-target');

            sessionStorage.setItem('bibliotecaAba', destino);

        });

    });

});
</script>

@endsection
