
@extends('layouts.app')

@section('title', 'Início')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | GARANTIR QUE AS VARIÁVEIS EXISTAM
    |--------------------------------------------------------------------------
    */

    $slides = $slides ?? [];
    $resumos = $resumos ?? [];
    $livrosPorCategoria = $livrosPorCategoria ?? collect();

    /*
    |--------------------------------------------------------------------------
    | FUNÇÃO VISUAL PARA STATUS
    |--------------------------------------------------------------------------
    */

    $configurarStatus = function ($status) {

        $status = mb_strtolower(trim((string) $status));

        if (in_array($status, ['disponível', 'disponivel'])) {
            return [
                'texto' => 'Disponível',
                'classe' => 'bg-success-subtle text-success'
            ];
        }

        if (in_array($status, ['reservado', 'reservada'])) {
            return [
                'texto' => 'Reservado',
                'classe' => 'bg-warning-subtle text-warning-emphasis'
            ];
        }

        if (in_array($status, ['emprestado', 'emprestada'])) {
            return [
                'texto' => 'Emprestado',
                'classe' => 'bg-danger-subtle text-danger'
            ];
        }

        return [
            'texto' => $status !== '' ? ucfirst($status) : 'Não informado',
            'classe' => 'bg-secondary-subtle text-secondary'
        ];
    };

@endphp

<div class="d-flex min-vh-100 bg-light">

    {{-- SIDEBAR --}}
    <div class="position-sticky top-0 flex-shrink-0"
         style="height: 100vh; z-index: 1000;">

        @include('partials.sidebar')

    </div>


    {{-- CONTEÚDO PRINCIPAL --}}
    <main class="flex-grow-1 overflow-hidden">

        {{-- NAVBAR --}}
        @include('partials.navbar')


        <div class="container-fluid px-4 py-4">


            {{-- ================================================= --}}
            {{-- 1. CABEÇALHO --}}
            {{-- ================================================= --}}

            <div class="mb-4">

                <h3 class="fw-bold mb-1" style="color: #090D28;">
                    Bem-vindo à BIBLIO-TEK!
                </h3>

                <p class="text-secondary mb-0">
                    Explore nossa biblioteca e descubra novos conhecimentos.
                </p>

            </div>



            {{-- ================================================= --}}
            {{-- 2. CARROSSEL PRINCIPAL --}}
            {{-- ================================================= --}}

            @if(count($slides) > 0)

                <div id="heroCarousel"
                     class="carousel slide mb-4"
                     data-bs-ride="carousel"
                     data-bs-interval="5000">

                    {{-- INDICADORES --}}
                    <div class="carousel-indicators">

                        @foreach($slides as $index => $slide)

                            <button
                                type="button"
                                data-bs-target="#heroCarousel"
                                data-bs-slide-to="{{ $index }}"
                                class="{{ $index === 0 ? 'active' : '' }}"
                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-label="Slide {{ $index + 1 }}">
                            </button>

                        @endforeach

                    </div>


                    {{-- SLIDES --}}
                    <div class="carousel-inner rounded-4 shadow-sm"
                         style="height: 340px;">

                        @foreach($slides as $index => $slide)

                            @php
                                $imagemSlide = $slide['imagem'] ?? null;
                                $corSlide = $slide['cor'] ?? '#EA580C';
                            @endphp

                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }} h-100">

                                <div class="h-100 d-flex align-items-center"
                                     style="
                                        background:
                                        linear-gradient(
                                            to right,
                                            rgba(9,13,40,.94),
                                            rgba(9,13,40,.55)
                                        ),
                                        @if(!empty($imagemSlide))
                                            url('{{ $imagemSlide }}') center/cover
                                        @else
                                            linear-gradient(120deg, #090D28, #29345F)
                                        @endif;
                                     ">

                                    <div class="px-4 px-md-5 py-4 text-white"
                                         style="max-width: 700px;">

                                        <span class="badge rounded-pill mb-3 px-3 py-2"
                                              style="background-color: {{ $corSlide }};">

                                            BIBLIO-TEK

                                        </span>

                                        <h2 class="fw-bold mb-3"
                                            style="font-size: clamp(25px, 4vw, 38px);">

                                            {{ $slide['titulo'] ?? 'Explore nossa biblioteca' }}

                                        </h2>

                                        <p class="mb-4 text-white-50"
                                           style="font-size: 15px;">

                                            {{ $slide['texto'] ?? 'Descubra novos livros e conhecimentos.' }}

                                        </p>

                                        @if(!empty($slide['botao']))

                                            <a href="{{ $slide['link'] ?? '#acervo' }}"
                                               class="btn btn-lg text-white fw-semibold px-4"
                                               style="background-color: {{ $corSlide }}; border: none;">

                                                {{ $slide['botao'] }}

                                                <i class="bi bi-arrow-right ms-2"></i>

                                            </a>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>


                    {{-- CONTROLES --}}
                    @if(count($slides) > 1)

                        <button class="carousel-control-prev"
                                type="button"
                                data-bs-target="#heroCarousel"
                                data-bs-slide="prev">

                            <span class="carousel-control-prev-icon"></span>

                            <span class="visually-hidden">Anterior</span>

                        </button>

                        <button class="carousel-control-next"
                                type="button"
                                data-bs-target="#heroCarousel"
                                data-bs-slide="next">

                            <span class="carousel-control-next-icon"></span>

                            <span class="visually-hidden">Próximo</span>

                        </button>

                    @endif

                </div>

            @endif



            {{-- ================================================= --}}
            {{-- 3. RESUMO DA BIBLIOTECA --}}
            {{-- ================================================= --}}

            @if(count($resumos) > 0)

                <div class="row g-3 mb-5">

                    @foreach($resumos as $resumo)

                        <div class="col-12 col-sm-6 col-xl-4">

                            <div class="card border-0 shadow-sm rounded-4 h-100">

                                <div class="card-body p-4">

                                    <div class="d-flex align-items-center justify-content-between">

                                        <div>

                                            <p class="text-secondary mb-2"
                                               style="font-size: 14px;">

                                                {{ $resumo['titulo'] ?? 'Indicador' }}

                                            </p>

                                            <h3 class="fw-bold mb-0"
                                                style="color: #090D28;">

                                                {{ $resumo['valor'] ?? 0 }}

                                            </h3>

                                        </div>

                                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                                             style="
                                                width: 55px;
                                                height: 55px;
                                                background: {{ $resumo['fundo'] ?? '#FFF7ED' }};
                                                color: {{ $resumo['cor'] ?? '#EA580C' }};
                                             ">

                                            <i class="bi {{ $resumo['icone'] ?? 'bi-book' }}"
                                               style="font-size: 25px;"></i>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif



            {{-- ================================================= --}}
            {{-- 4. ACERVO DE LIVROS --}}
            {{-- ================================================= --}}

            <div id="acervo" class="mb-4">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>

                        <h4 class="fw-bold mb-1" style="color: #090D28;">
                            Nosso acervo
                        </h4>

                        <p class="text-secondary mb-0">
                            Explore os livros disponíveis em nossa biblioteca.
                        </p>

                    </div>

                </div>


                @forelse($livrosPorCategoria as $categoria => $livros)

                    @php
                        $idCarrossel = 'categoria-' . $loop->index;

                        $livros = $livros->unique('id_livro')->values();
                    @endphp


                    {{-- TÍTULO DA CATEGORIA --}}
                    <div class="d-flex align-items-center justify-content-between mb-3 mt-4">

                        <div>

                            <h5 class="fw-bold mb-0" style="color: #090D28;">

                                {{ $categoria }}

                            </h5>

                            <small class="text-secondary">

                                {{ $livros->count() }}
                                {{ $livros->count() === 1 ? 'livro cadastrado' : 'livros cadastrados' }}

                            </small>

                        </div>


                        @if($livros->count() > 3)

                            <div class="d-flex gap-2">

                                <button type="button"
                                        class="btn btn-outline-secondary btn-sm rounded-circle"
                                        onclick="moverCarrossel('{{ $idCarrossel }}', -1)">

                                    <i class="bi bi-chevron-left"></i>

                                </button>

                                <button type="button"
                                        class="btn btn-outline-secondary btn-sm rounded-circle"
                                        onclick="moverCarrossel('{{ $idCarrossel }}', 1)">

                                    <i class="bi bi-chevron-right"></i>

                                </button>

                            </div>

                        @endif

                    </div>



                    {{-- CARROSSEL DE LIVROS --}}
                    <div id="{{ $idCarrossel }}"
                         class="d-flex gap-3 overflow-auto pb-3 categoria-carrossel"
                         style="
                            scroll-behavior: smooth;
                            scrollbar-width: none;
                         ">

                        @foreach($livros as $livro)

                            @php
                                $caminhoCapa = trim((string) $livro->capa_livro);

                                if ($caminhoCapa && preg_match('/^https?:\/\//i', $caminhoCapa)) {
                                    $imagemCapa = $caminhoCapa;
                                } elseif ($caminhoCapa) {
                                    $imagemCapa = asset('storage/' . ltrim($caminhoCapa, '/'));
                                } else {
                                    $imagemCapa = null;
                                }

                                $status = $configurarStatus($livro->status_livro ?? '');

                                $favorito = (bool) ($livro->favorito ?? false);
                            @endphp


                            <div class="livro-card flex-shrink-0">

                                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

                                    {{-- CAPA --}}
                                    <div class="position-relative bg-light"
                                         style="height: 220px;">

                                        @if($imagemCapa)

                                            <img
                                                src="{{ $imagemCapa }}"
                                                alt="Capa de {{ $livro->titulo_livro }}"
                                                class="w-100 h-100"
                                                style="object-fit: cover;"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                            <div class="w-100 h-100 align-items-center justify-content-center"
                                                 style="display: none; position: absolute; inset: 0;">

                                                <i class="bi bi-book text-secondary"
                                                   style="font-size: 55px;"></i>

                                            </div>

                                        @else

                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center">

                                                <i class="bi bi-book text-secondary"
                                                   style="font-size: 55px;"></i>

                                            </div>

                                        @endif


                                        {{-- FAVORITO --}}
                                        <button
                                            type="button"
                                            class="btn btn-light rounded-circle shadow-sm position-absolute top-0 end-0 m-2 btn-favorito"
                                            data-favorito="{{ $favorito ? '1' : '0' }}"
                                            aria-label="Favoritar livro">

                                            <i class="bi {{ $favorito ? 'bi-heart-fill text-danger' : 'bi-heart text-secondary' }}"></i>

                                        </button>

                                    </div>


                                    {{-- INFORMAÇÕES --}}
                                    <div class="card-body p-3">

                                        <div class="mb-2">

                                            <span class="badge rounded-pill {{ $status['classe'] }}">

                                                {{ $status['texto'] }}

                                            </span>

                                        </div>


                                        <h6 class="fw-bold mb-1 livro-titulo"
                                            title="{{ $livro->titulo_livro }}">

                                            {{ $livro->titulo_livro }}

                                        </h6>


                                        <p class="text-secondary small mb-2">

                                            {{ $livro->autor_livro ?? 'Autor não informado' }}

                                        </p>


                                        <div class="d-flex align-items-center justify-content-between">

                                            <span class="small text-warning">

                                                <i class="bi bi-star-fill"></i>

                                                {{ $livro->avaliacao_livro ?? 'Sem avaliação' }}

                                            </span>

                                            <span class="small text-secondary">

                                                <i class="bi bi-book"></i>

                                                Livro

                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @empty

                    <div class="card border-0 shadow-sm rounded-4">

                        <div class="card-body text-center py-5">

                            <i class="bi bi-book"
                               style="font-size: 55px; color: #CBD5E1;"></i>

                            <h5 class="fw-bold mt-3" style="color: #090D28;">

                                Nenhum livro encontrado

                            </h5>

                            <p class="text-secondary mb-0">

                                Ainda não existem livros cadastrados na biblioteca.

                            </p>

                        </div>

                    </div>

                @endforelse

            </div>



            {{-- ================================================= --}}
            {{-- 5. RODAPÉ --}}
            {{-- ================================================= --}}

            <div class="text-center text-secondary py-4 mt-4 border-top">

                <small>

                    © {{ date('Y') }} BIBLIO-TEK — Sistema de Biblioteca Digital.

                </small>

            </div>


        </div>

    </main>

</div>



{{-- ================================================= --}}
{{-- 6. ESTILOS --}}
{{-- ================================================= --}}

<style>

    .livro-card {
        width: 190px;
        min-width: 190px;
    }

    .livro-card .card {
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .livro-card .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(0,0,0,.10) !important;
    }

    .livro-titulo {
        color: #090D28;
        font-size: 14px;
        line-height: 1.4;
        min-height: 40px;

        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;

        overflow: hidden;
    }

    .categoria-carrossel::-webkit-scrollbar {
        display: none;
    }

    .btn-favorito {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-favorito:hover {
        transform: scale(1.08);
    }

    @media (max-width: 768px) {

        .livro-card {
            width: 165px;
            min-width: 165px;
        }

        #heroCarousel {
            height: 300px;
        }

        #heroCarousel .carousel-inner {
            height: 300px !important;
        }

    }

</style>



{{-- ================================================= --}}
{{-- 7. JAVASCRIPT --}}
{{-- ================================================= --}}

<script>

    /*
    |--------------------------------------------------------------------------
    | MOVIMENTAÇÃO DOS CARROSSEIS DE CATEGORIAS
    |--------------------------------------------------------------------------
    */

    function moverCarrossel(id, direcao) {

        const carrossel = document.getElementById(id);

        if (!carrossel) {
            return;
        }

        const distancia = carrossel.clientWidth * 0.75;

        carrossel.scrollBy({
            left: distancia * direcao,
            behavior: 'smooth'
        });

    }


    /*
    |--------------------------------------------------------------------------
    | BOTÃO DE FAVORITOS
    |--------------------------------------------------------------------------
    |
    | Esta interação altera apenas o ícone visualmente.
    | Para salvar no banco, será necessário integrar uma rota
    | e um método de favoritos no controller.
    |
    */

    document.querySelectorAll('.btn-favorito').forEach(function(botao) {

        botao.addEventListener('click', function() {

            const icone = this.querySelector('i');

            const estaFavoritado = this.dataset.favorito === '1';

            if (estaFavoritado) {

                this.dataset.favorito = '0';

                icone.classList.remove('bi-heart-fill', 'text-danger');

                icone.classList.add('bi-heart', 'text-secondary');

            } else {

                this.dataset.favorito = '1';

                icone.classList.remove('bi-heart', 'text-secondary');

                icone.classList.add('bi-heart-fill', 'text-danger');

            }

        });

    });

</script>

@endsection
