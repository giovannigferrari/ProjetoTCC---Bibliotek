
@extends('layouts.app')

@section('title', 'Biblioteca Geral')

@section('content')

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    // =========================================================
    // DADOS DA BIBLIOTECA
    // =========================================================

    $livrosPopulares = $livrosPopulares ?? collect();
    $tccs = $tccs ?? collect();
    $destaques = $destaques ?? collect();

    $totalLivros = $totalLivros ?? $livrosPopulares->count();
    $totalTccs = $tccs->count();

    // Montar URL de imagens armazenadas localmente ou externamente.
    $urlArquivo = function ($arquivo) {
        if (empty($arquivo)) {
            return null;
        }

        if (Str::startsWith($arquivo, ['http://', 'https://'])) {
            return $arquivo;
        }

        $arquivo = preg_replace(
            '#^(storage/|public/)#',
            '',
            ltrim($arquivo, '/')
        );

        return Storage::disk('public')->url($arquivo);
    };
@endphp


{{-- ============================================================
     ESTRUTURA PRINCIPAL
============================================================ --}}

<div class="d-flex min-vh-100 bg-light">

    {{-- SIDEBAR --}}
    <div class="position-sticky top-0 flex-shrink-0"
         style="height: 100vh; z-index: 100;">

        @include('usuario.sidebar')

    </div>


    {{-- CONTEÚDO PRINCIPAL --}}
    <main class="flex-grow-1 overflow-y-auto min-w-0">

        {{-- NAVBAR --}}
        @include('usuario.navbar')


        <div class="container-fluid px-3 px-md-4 py-4">


            {{-- =================================================
                 MENSAGENS
            ================================================== --}}

            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>

                </div>

            @endif


            @if(session('error'))

                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm">

                    <i class="bi bi-exclamation-circle-fill me-2"></i>

                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>

                </div>

            @endif


            @if($errors->any())

                <div class="alert alert-danger rounded-3">

                    <strong>Verifique os seguintes erros:</strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif



            {{-- =================================================
                 CABEÇALHO PRINCIPAL
            ================================================== --}}

            <div class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px; background-color: #fdeee9; color: #E25C3C;">

                        <i class="bi bi-journal-richtext fs-4"></i>

                    </div>

                    <div>

                        <h2 class="fw-bold text-dark mb-0 fs-3">
                            Biblioteca do Sistema
                        </h2>

                        <p class="text-muted mb-0 fs-6">
                            Explore o acervo completo de livros e trabalhos acadêmicos.
                        </p>

                    </div>

                </div>


                {{-- ABAS DE NAVEGAÇÃO --}}
                <ul class="nav nav-pills bg-white p-1 rounded-pill shadow-sm border"
                    id="bibliotecaTab"
                    role="tablist">

                    <li class="nav-item" role="presentation">

                        <button
                            class="nav-link active rounded-pill px-4 fw-medium"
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

                        <button
                            class="nav-link rounded-pill px-4 fw-medium"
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



            {{-- =================================================
                 CONTEÚDO DAS ABAS
            ================================================== --}}

            <div class="tab-content" id="bibliotecaTabContent">


                {{-- =============================================
                     ABA DE LIVROS
                ============================================== --}}

                <div
                    class="tab-pane fade show active"
                    id="livros-pane"
                    role="tabpanel"
                    aria-labelledby="livros-tab"
                    tabindex="0">


                    {{-- CABEÇALHO DOS LIVROS --}}
                    <div class="mb-3 d-flex align-items-center justify-content-between">

                        <div>

                            <h4 class="fw-bold text-dark mb-1">
                                Livros Mais Bem Avaliados
                            </h4>

                            <p class="text-muted small mb-0">
                                Confira os livros disponíveis no acervo da biblioteca.
                            </p>

                        </div>


                        <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">

                            {{ $totalLivros }} livros cadastrados

                        </span>

                    </div>



                    {{-- =========================================
                         LIVROS POPULARES
                    ========================================== --}}

                    @if($livrosPopulares->isNotEmpty())

                        <div class="row g-4 mb-5">

                            @foreach($livrosPopulares as $livro)

                                @php

                                    $capaUrl = $urlArquivo(
                                        $livro->capa_livro ?? null
                                    );

                                    $statusLivro = $livro->status_livro
                                        ?? 'Disponível';

                                    $avaliacao = (float) (
                                        $livro->avaliacao_livro ?? 0
                                    );

                                @endphp


                                <div class="col-12 col-sm-6 col-lg-3">

                                    <div class="card bg-white border-0 shadow-sm rounded-4 overflow-hidden h-100 position-relative d-flex flex-column justify-content-between p-3">


                                        {{-- SELO POPULAR --}}
                                        <span class="position-absolute top-0 end-0 m-3 badge text-bg-warning text-dark fw-semibold px-2 py-2"
                                              style="z-index: 2;">

                                            <i class="bi bi-fire me-1"></i>
                                            Popular

                                        </span>


                                        <div>


                                            {{-- CAPA --}}
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center mb-3 position-relative overflow-hidden"
                                                 style="height: 180px;">

                                                @if($capaUrl)

                                                    <img
                                                        src="{{ $capaUrl }}"
                                                        alt="Capa de {{ $livro->titulo_livro }}"
                                                        class="w-100 h-100 object-fit-cover rounded-3"
                                                        loading="lazy"
                                                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none');"
                                                    >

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
                                            <span class="badge bg-light text-secondary border mb-2">

                                                {{ $livro->categoria_livro ?? 'Geral' }}

                                            </span>


                                            {{-- TÍTULO --}}
                                            <h5 class="fw-bold text-dark mb-1 text-truncate"
                                                title="{{ $livro->titulo_livro }}">

                                                {{ $livro->titulo_livro }}

                                            </h5>


                                            {{-- AUTOR --}}
                                            <p class="text-secondary small mb-3">

                                                <strong>Autor:</strong>

                                                {{ $livro->autor_livro ?: 'Não informado' }}

                                            </p>

                                        </div>


                                        {{-- INFORMAÇÕES INFERIORES --}}
                                        <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-2">

                                            <span class="badge rounded-pill
                                                {{ $statusLivro === 'Disponível'
                                                    ? 'bg-success-subtle text-success'
                                                    : 'bg-danger-subtle text-danger' }}">

                                                {{ $statusLivro }}

                                            </span>


                                            <span class="small text-warning fw-semibold">

                                                <i class="bi bi-star-fill"></i>

                                                {{ number_format($avaliacao, 1, ',', '.') }}

                                            </span>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="alert alert-light border-0 shadow-sm rounded-4 p-4 text-center text-muted mb-5">

                            <i class="bi bi-book fs-1 d-block mb-3"></i>

                            <h5 class="fw-bold text-dark">
                                Nenhum livro cadastrado
                            </h5>

                            <p class="mb-0 small">
                                Ainda não existem livros disponíveis na biblioteca.
                            </p>

                        </div>

                    @endif

                </div>



                {{-- =============================================
                     ABA DE TCCS
                ============================================== --}}

                <div
                    class="tab-pane fade"
                    id="tccs-pane"
                    role="tabpanel"
                    aria-labelledby="tccs-tab"
                    tabindex="0">


                    {{-- CABEÇALHO DOS TCCS --}}
                    <div class="mb-3 d-flex align-items-center justify-content-between">

                        <div>

                            <h4 class="fw-bold text-dark mb-1">
                                TCCs em Destaque
                            </h4>

                            <p class="text-muted small mb-0">
                                Consulte os trabalhos acadêmicos disponíveis.
                            </p>

                        </div>


                        <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">

                            {{ $totalTccs }} TCCs cadastrados

                        </span>

                    </div>



                    {{-- =========================================
                         LISTAGEM DOS TCCS
                    ========================================== --}}

                    @if($destaques->isNotEmpty())

                        <div class="row g-4 mb-5">

                            @foreach($destaques as $tcc)

                                @php

                                    $capaTccUrl = $urlArquivo(
                                        $tcc->capa_tcc ?? null
                                    );

                                    $arquivoPdfUrl = $urlArquivo(
                                        $tcc->arquivo_pdf ?? null
                                    );

                                @endphp


                                <div class="col-12 col-md-6 col-xl-4">

                                    <div class="card bg-white border-0 shadow-sm rounded-4 overflow-hidden h-100 position-relative">


                                        {{-- SELO DE DESTAQUE --}}
                                        <span class="position-absolute top-0 start-0 m-3 badge text-bg-warning text-dark fw-semibold px-3 py-2"
                                              style="z-index: 2;">

                                            <i class="bi bi-star-fill me-1"></i>
                                            Destaque

                                        </span>


                                        {{-- CAPA --}}
                                        <div class="bg-dark position-relative overflow-hidden"
                                             style="height: 180px;">

                                            @if($capaTccUrl)

                                                <img
                                                    src="{{ $capaTccUrl }}"
                                                    alt="Capa do TCC {{ $tcc->titulo_tcc }}"
                                                    class="w-100 h-100 object-fit-cover"
                                                    loading="lazy"
                                                >

                                            @else

                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white bg-secondary">

                                                    <i class="bi bi-file-earmark-pdf fs-1"></i>

                                                </div>

                                            @endif

                                        </div>


                                        {{-- INFORMAÇÕES --}}
                                        <div class="card-body p-4 d-flex flex-column justify-content-between">

                                            <div>

                                                <h5 class="fw-bold text-dark mb-2"
                                                    title="{{ $tcc->titulo_tcc }}">

                                                    {{ $tcc->titulo_tcc ?? 'TCC sem título' }}

                                                </h5>


                                                <p class="text-secondary small mb-1">

                                                    <strong>Autor:</strong>

                                                    {{ $tcc->autor_tcc ?? 'Não informado' }}

                                                </p>


                                                <p class="text-secondary small mb-1">

                                                    <strong>Orientador:</strong>

                                                    {{ $tcc->orientador_tcc ?? 'Não informado' }}

                                                </p>


                                                <p class="text-secondary small mb-3">

                                                    <strong>Curso:</strong>

                                                    {{ $tcc->curso_tcc ?? 'Não informado' }}

                                                </p>


                                                <div class="d-flex gap-2 mb-3 flex-wrap">

                                                    @if(!empty($tcc->turma_tcc))

                                                        <span class="badge bg-light text-secondary border">

                                                            {{ $tcc->turma_tcc }}

                                                        </span>

                                                    @endif


                                                    @if(!empty($tcc->ano_tcc))

                                                        <span class="badge bg-light text-secondary border">

                                                            {{ $tcc->ano_tcc }}

                                                        </span>

                                                    @endif

                                                </div>

                                            </div>



                                            {{-- BOTÕES --}}
                                            <div class="d-flex gap-2 mt-3 pt-3 border-top">


                                                {{-- VISUALIZAR PDF --}}
                                                @if($arquivoPdfUrl)

                                                    <a
                                                        href="{{ $arquivoPdfUrl }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="btn btn-dark flex-fill py-2 rounded-3 fw-medium">

                                                        <i class="bi bi-eye me-1"></i>

                                                        Visualizar

                                                    </a>

                                                @else

                                                    <button
                                                        type="button"
                                                        class="btn btn-secondary flex-fill py-2 rounded-3"
                                                        disabled>

                                                        PDF indisponível

                                                    </button>

                                                @endif


                                                {{-- DOWNLOAD --}}
                                                <a
                                                    href="{{ route('usuario.tccs.download', $tcc->id_tcc) }}"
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

                        <div class="alert alert-light border-0 shadow-sm rounded-4 p-5 text-center text-muted">

                            <i class="bi bi-mortarboard fs-1 d-block mb-3"></i>

                            <h5 class="fw-bold text-dark">
                                Nenhum TCC em destaque
                            </h5>

                            <p class="mb-0 small">
                                Ainda não existem trabalhos acadêmicos disponíveis nesta seção.
                            </p>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </main>

</div>


{{-- ============================================================
     JAVASCRIPT
============================================================ --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ========================================================
    // 1. CARROSSEL DAS CATEGORIAS
    // ========================================================

    document.querySelectorAll('.categoria-carousel').forEach(function (carousel) {

        const section = carousel.closest('section');

        if (!section) return;

        const prev = section.querySelector('.categoria-prev');
        const next = section.querySelector('.categoria-next');

        if (next) {
            next.addEventListener('click', function () {

                carousel.scrollBy({
                    left: 420,
                    behavior: 'smooth'
                });

            });
        }

        if (prev) {
            prev.addEventListener('click', function () {

                carousel.scrollBy({
                    left: -420,
                    behavior: 'smooth'
                });

            });
        }

    });


    // ========================================================
    // 2. MANTER A ABA SELECIONADA
    // ========================================================

    const abaSalva = sessionStorage.getItem('bibliotecaAba');

    if (abaSalva) {

        const botao = document.querySelector(
            `[data-bs-target="${abaSalva}"]`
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