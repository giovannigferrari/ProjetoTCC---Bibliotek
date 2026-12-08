@extends('layouts.app')

@section('title', 'Início')

@php
    /*
    |--------------------------------------------------------------------------
    | DADOS E TRADUÇÃO DAS CATEGORIAS
    |--------------------------------------------------------------------------
    */
    $livrosPorCategoria = collect($livrosPorCategoria ?? []);

    // Traduções para categorias comuns vindas do banco ou de APIs de livros.
    $mapaCategorias = [
        'fiction-science-fiction'=> 'Ficção científica',
        'fiction-fantasy'        => 'Fantasia',
        'fiction-romance'        => 'Romance',
        'science-fiction'       => 'Ficção científica',
        'ficcao-cientifica'     => 'Ficção científica',
        'sci-fi'                => 'Ficção científica',
        'juvenile-fiction'      => 'Literatura juvenil',
        'childrens-books'       => 'Literatura infantil',
        'children'              => 'Literatura infantil',
        'self-help'             => 'Autoajuda',
        'computer-science'      => 'Ciência da computação',
        'information-technology'=> 'Tecnologia da informação',
        'fiction-general'       => 'Ficção',
        'nonfiction'            => 'Não ficção',
        'non-fiction'           => 'Não ficção',
        'business-economics'    => 'Negócios e economia',
        'arts-photography'      => 'Artes e fotografia',
        'cooking-food-wine'     => 'Culinária',
        'health-fitness'        => 'Saúde e bem-estar',
        'travel'                => 'Viagens',
        'adventure'             => 'Aventura',
        'art'                   => 'Artes',
        'biography'             => 'Biografia',
        'business'              => 'Negócios e administração',
        'comics'                => 'Histórias em quadrinhos',
        'computers'             => 'Informática',
        'cooking'               => 'Culinária',
        'drama'                 => 'Drama',
        'education'             => 'Educação',
        'fantasy'               => 'Fantasia',
        'fiction'               => 'Ficção',
        'history'               => 'História',
        'horror'                => 'Terror',
        'law'                   => 'Direito',
        'literature'            => 'Literatura',
        'mathematics'           => 'Matemática',
        'mystery'               => 'Mistério',
        'music'                 => 'Música',
        'philosophy'            => 'Filosofia',
        'poetry'                => 'Poesia',
        'psychology'            => 'Psicologia',
        'religion'              => 'Religião',
        'romance'               => 'Romance',
        'science'               => 'Ciências',
        'sports'                => 'Esportes',
        'technology'            => 'Tecnologia',
        'thriller'              => 'Suspense',
        'general'               => 'Geral',
        'other'                 => 'Outros',
        'others'                => 'Outros',
        'ficcao'                => 'Ficção',
        'romance-literario'     => 'Romance',
        'misterio'              => 'Mistério',
        'suspense'              => 'Suspense',
        'terror'                => 'Terror',
        'fantasia'              => 'Fantasia',
        'aventura'              => 'Aventura',
        'biografia'             => 'Biografia',
        'historia'              => 'História',
        'autoajuda'             => 'Autoajuda',
        'educacao'              => 'Educação',
        'tecnologia'            => 'Tecnologia',
        'informatica'           => 'Informática',
        'administracao'         => 'Administração',
        'ciencias'              => 'Ciências',
        'matematica'            => 'Matemática',
        'fisica'                => 'Física',
        'quimica'               => 'Química',
        'medicina'              => 'Medicina',
        'direito'               => 'Direito',
        'artes'                 => 'Artes',
        'psicologia'            => 'Psicologia',
        'filosofia'             => 'Filosofia',
        'poesia'                => 'Poesia',
        'religiao'              => 'Religião',
        'infantil'              => 'Literatura infantil',
        'juvenil'               => 'Literatura juvenil',
        'quadrinhos'            => 'Histórias em quadrinhos',
        'culinaria'             => 'Culinária',
        'saude'                 => 'Saúde e bem-estar',
        'esportes'              => 'Esportes',
        'musica'                => 'Música',
        'literatura'            => 'Literatura',
        'geral'                 => 'Geral',
        'outros'                => 'Outros',
    ];

    $traduzirCategoria = function ($categoria) use ($mapaCategorias) {
        $slug = \Illuminate\Support\Str::slug((string) $categoria);

        if (isset($mapaCategorias[$slug])) {
            return $mapaCategorias[$slug];
        }

        // Reconhece categorias compostas, como "Fiction / Fantasy".
        $chaves = array_keys($mapaCategorias);
        usort($chaves, fn ($a, $b) => strlen($b) <=> strlen($a));

        foreach ($chaves as $chave) {
            if (\Illuminate\Support\Str::startsWith($slug, $chave . '-')) {
                return $mapaCategorias[$chave];
            }
        }

        return 'Outros';
    };

    // Junta categorias equivalentes após a tradução, evitando seções duplicadas.
    $categoriasEmPortugues = collect();

    foreach ($livrosPorCategoria as $categoria => $livrosDaCategoria) {
        $nomeCategoria = $traduzirCategoria($categoria ?: 'Outros');
        $livrosAtuais = $categoriasEmPortugues->get($nomeCategoria, collect());

        $categoriasEmPortugues->put(
            $nomeCategoria,
            $livrosAtuais
                ->concat(collect($livrosDaCategoria))
                ->unique('id_livro')
                ->values()
        );
    }

    $totalLivrosHome = $categoriasEmPortugues->flatten(1)->unique('id_livro')->count();
    $totalCategoriasHome = $categoriasEmPortugues->count();

    // Converte capas locais em URLs públicas e preserva imagens externas.
    $urlDaCapa = function ($capa) {
        if (blank($capa)) {
            return null;
        }

        if (\Illuminate\Support\Str::startsWith($capa, ['http://', 'https://'])) {
            return $capa;
        }

        $caminho = ltrim((string) $capa, '/');
        $caminho = preg_replace('#^(public/storage/|storage/|public/)#', '', $caminho);

        return \Illuminate\Support\Facades\Storage::disk('public')->url($caminho);
    };

    // Imagens horizontais do Unsplash, adequadas para o banner principal.
    $slides = [
        [
            'imagem' => 'https://images.unsplash.com/photo-1767102060241-130cb9260718?auto=format&fit=crop&w=2200&q=85',
            'etiqueta' => 'BIBLIOTECA DIGITAL',
            'titulo' => 'Seu próximo conhecimento começa aqui.',
            'texto' => 'Explore livros, descubra novos assuntos e encontre inspiração para seus estudos.',
            'botao' => 'Explorar categorias',
            'link' => '#categorias',
            'icone' => 'bi-compass',
            'posicao' => 'center 48%',
        ],
        [
            'imagem' => 'https://images.unsplash.com/photo-1782080226304-b33c0a95a8bc?auto=format&fit=crop&w=2200&q=85',
            'etiqueta' => 'EXPLORE O ACERVO',
            'titulo' => 'Uma biblioteca de possibilidades.',
            'texto' => 'Navegue pelas categorias e encontre materiais para ampliar seus conhecimentos.',
            'botao' => 'Ver acervo',
            'link' => '#acervo',
            'icone' => 'bi-book-half',
            'posicao' => 'center 52%',
        ],
        [
            'imagem' => 'https://images.unsplash.com/photo-1760840415409-bf4b6b14988e?auto=format&fit=crop&w=2200&q=85',
            'etiqueta' => 'LEITURA E APRENDIZADO',
            'titulo' => 'Transforme curiosidade em conhecimento.',
            'texto' => 'Salve seus títulos favoritos e organize as leituras que deseja fazer.',
            'botao' => 'Meus favoritos',
            'link' => route('usuario.favoritos'),
            'icone' => 'bi-heart',
            'posicao' => 'center 50%',
        ],
    ];
@endphp

@section('content')

<div class="d-flex min-vh-100 bg-light home-page">

    {{-- SIDEBAR --}}
    <div class="position-sticky top-0 flex-shrink-0 home-sidebar">
        @include('usuario.sidebar')
    </div>

    {{-- CONTEÚDO PRINCIPAL --}}
    <main class="flex-grow-1 min-w-0 home-main">

        @include('usuario.navbar')

        <div class="container-fluid px-3 px-lg-4 py-4 home-container">

            {{-- BANNER PRINCIPAL --}}
            <section class="hero-section mb-4" aria-label="Destaques da biblioteca">
                <div id="heroCarousel"
                     class="carousel slide hero-carousel shadow-sm"
                     data-bs-ride="carousel"
                     data-bs-interval="6500"
                     data-bs-pause="hover"
                     data-bs-touch="true">

                    <div class="carousel-indicators hero-indicators">
                        @foreach($slides as $index => $slide)
                            <button type="button"
                                    data-bs-target="#heroCarousel"
                                    data-bs-slide-to="{{ $index }}"
                                    class="{{ $index === 0 ? 'active' : '' }}"
                                    aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                    aria-label="Ir para o destaque {{ $index + 1 }}"></button>
                        @endforeach
                    </div>

                    <div class="carousel-inner">
                        @foreach($slides as $index => $slide)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="hero-slide"
                                     style="background-image: linear-gradient(90deg, rgba(9,13,40,.94) 0%, rgba(9,13,40,.78) 43%, rgba(9,13,40,.18) 100%), url('{{ $slide['imagem'] }}'); background-position: {{ $slide['posicao'] }};">

                                    <div class="hero-content">
                                        <span class="hero-eyebrow">
                                            <span class="hero-eyebrow-dot"></span>
                                            {{ $slide['etiqueta'] }}
                                        </span>

                                        <h1 class="hero-title">{{ $slide['titulo'] }}</h1>

                                        <p class="hero-description">{{ $slide['texto'] }}</p>

                                        <a href="{{ $slide['link'] }}" class="btn hero-button">
                                            <i class="bi {{ $slide['icone'] }} me-2"></i>
                                            {{ $slide['botao'] }}
                                            <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                    </div>

                                    <div class="hero-brand-mark" aria-hidden="true">
                                        <i class="bi bi-book-half"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button class="carousel-control-prev hero-control" type="button"
                            data-bs-target="#heroCarousel" data-bs-slide="prev"
                            aria-label="Destaque anterior">
                        <span class="hero-control-icon"><i class="bi bi-chevron-left"></i></span>
                    </button>

                    <button class="carousel-control-next hero-control" type="button"
                            data-bs-target="#heroCarousel" data-bs-slide="next"
                            aria-label="Próximo destaque">
                        <span class="hero-control-icon"><i class="bi bi-chevron-right"></i></span>
                    </button>
                </div>
            </section>

            {{-- CARDS DE RESUMO --}}
            <section id="acervo" class="summary-section mb-5" aria-label="Resumo do acervo">
                <div class="section-heading d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
                    <div>
                        <span class="section-kicker">BIBLIOTECA</span>
                        <h2 class="section-title mb-1">Explore nosso acervo</h2>
                        <p class="section-subtitle mb-0">Tudo organizado para facilitar sua próxima descoberta.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <div class="summary-card h-100">
                            <div class="summary-icon summary-icon-orange">
                                <i class="bi bi-book"></i>
                            </div>
                            <div class="summary-copy">
                                <span class="summary-label">Acervo total</span>
                                <strong class="summary-value">{{ number_format($totalLivrosHome, 0, ',', '.') }} livros</strong>
                                <span class="summary-note">Títulos reunidos na biblioteca</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="summary-card h-100">
                            <div class="summary-icon summary-icon-blue">
                                <i class="bi bi-grid"></i>
                            </div>
                            <div class="summary-copy">
                                <span class="summary-label">Categorias</span>
                                <strong class="summary-value">{{ number_format($totalCategoriasHome, 0, ',', '.') }} categorias</strong>
                                <span class="summary-note">Assuntos para explorar</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <a href="{{ route('usuario.favoritos') }}" class="summary-card summary-card-link h-100">
                            <div class="summary-icon summary-icon-rose">
                                <i class="bi bi-heart"></i>
                            </div>
                            <div class="summary-copy">
                                <span class="summary-label">Sua lista pessoal</span>
                                <strong class="summary-value">Meus favoritos</strong>
                                <span class="summary-note">Acesse os livros que você salvou</span>
                            </div>
                            <i class="bi bi-arrow-up-right summary-arrow"></i>
                        </a>
                    </div>
                </div>
            </section>

            {{-- LIVROS POR CATEGORIA --}}
            <div id="categorias" class="categories-area">
                <div class="categories-intro mb-4">
                    <span class="section-kicker">ENCONTRE SUA LEITURA</span>
                    <h2 class="section-title mb-1">Livros por categoria</h2>
                    <p class="section-subtitle mb-0">Percorra as seleções e escolha o próximo título para ler.</p>
                </div>

                @forelse($categoriasEmPortugues as $categoria => $livrosDaCategoria)
                    @php
                        $livrosUnicos = $livrosDaCategoria->unique('id_livro')->values();
                        $idCarrossel = 'categoria-' . \Illuminate\Support\Str::slug($categoria) . '-' . $loop->index;
                    @endphp

                    <section class="category-section mb-5" data-book-section>
                        <div class="category-heading d-flex justify-content-between align-items-center gap-3 mb-3">
                            <div class="min-w-0">
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <h3 class="category-title mb-0">{{ $categoria }}</h3>
                                    <span class="category-count">{{ $livrosUnicos->count() }} {{ $livrosUnicos->count() === 1 ? 'livro' : 'livros' }}</span>
                                </div>
                                <p class="category-subtitle mb-0">Seleção de títulos desta categoria</p>
                            </div>

                            @if($livrosUnicos->count() > 3)
                                <div class="category-controls d-flex gap-2 flex-shrink-0">
                                    <button type="button" class="category-control" data-scroll="prev"
                                            aria-label="Livros anteriores de {{ $categoria }}">
                                        <i class="bi bi-chevron-left"></i>
                                    </button>
                                    <button type="button" class="category-control" data-scroll="next"
                                            aria-label="Próximos livros de {{ $categoria }}">
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                </div>
                            @endif
                        </div>

                        <div id="{{ $idCarrossel }}"
                             class="book-carousel"
                             aria-label="Livros da categoria {{ $categoria }}">

                            @foreach($livrosUnicos as $livro)
                                @php
                                    $capaUrl = $urlDaCapa($livro->capa_livro ?? null);
                                    $statusOriginal = trim((string) ($livro->status_livro ?? 'Não informado'));
                                    $statusSlug = \Illuminate\Support\Str::slug($statusOriginal);

                                    $statusLivro = match ($statusSlug) {
                                        'available' => 'Disponível',
                                        'reserved' => 'Reservado',
                                        'borrowed' => 'Emprestado',
                                        'unavailable' => 'Indisponível',
                                        default => $statusOriginal,
                                    };

                                    $classeStatus = match ($statusSlug) {
                                        'disponivel', 'available' => 'status-available',
                                        'reservado', 'reserved' => 'status-reserved',
                                        'emprestado', 'indisponivel', 'unavailable', 'borrowed' => 'status-unavailable',
                                        default => 'status-neutral',
                                    };

                                    $avaliacao = (float) ($livro->avaliacao_livro ?? 0);
                                    $estaFavoritado = (bool) ($livro->favorito ?? false);
                                @endphp

                                <article class="book-card">
                                    <div class="book-cover-wrap">
                                        <div class="book-cover-placeholder">
                                            <i class="bi bi-book-half"></i>
                                            <span>BIBLIO-TEK</span>
                                        </div>

                                        @if($capaUrl)
                                            <img src="{{ $capaUrl }}"
                                                 class="book-cover-image"
                                                 alt="Capa do livro {{ $livro->titulo_livro ?? 'sem título' }}"
                                                 loading="lazy"
                                                 onerror="this.style.display='none';">
                                        @endif

                                        <span class="book-status {{ $classeStatus }}">{{ $statusLivro }}</span>

                                        <form action="{{ route('usuario.favoritos.toggle', $livro->id_livro) }}"
                                              method="POST" class="favorite-form">
                                            @csrf
                                            <button type="submit" class="favorite-button"
                                                    title="{{ $estaFavoritado ? 'Remover dos favoritos' : 'Adicionar aos favoritos' }}"
                                                    aria-label="{{ $estaFavoritado ? 'Remover dos favoritos' : 'Adicionar aos favoritos' }}">
                                                <i class="bi {{ $estaFavoritado ? 'bi-heart-fill is-favorite' : 'bi-heart' }}"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <div class="book-card-body">
                                        <h4 class="book-title" title="{{ $livro->titulo_livro ?? 'Livro sem título' }}">
                                            {{ $livro->titulo_livro ?? 'Livro sem título' }}
                                        </h4>

                                        <p class="book-author" title="{{ $livro->autor_livro ?? '' }}">
                                            {{ $livro->autor_livro ?: 'Autor não informado' }}
                                        </p>

                                        <div class="book-card-footer">
                                            <span class="book-rating" title="Avaliação">
                                                <i class="bi bi-star-fill"></i>
                                                {{ number_format($avaliacao, 1, ',', '.') }}
                                            </span>
                                            <span class="book-category-label">{{ $categoria }}</span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @empty
                    <div class="empty-library">
                        <div class="empty-library-icon"><i class="bi bi-bookshelf"></i></div>
                        <h3>Nenhum livro encontrado</h3>
                        <p>Assim que novos títulos forem cadastrados, eles aparecerão aqui.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </main>
</div>

{{-- ESTILOS DA HOME --}}
<style>
    :root {
        --bibliotek-navy: #090D28;
        --bibliotek-orange: #E25C3C;
        --bibliotek-orange-dark: #C94A2E;
        --bibliotek-text: #172033;
        --bibliotek-muted: #64748B;
        --bibliotek-border: #E8ECF2;
        --bibliotek-background: #F5F7FB;
    }

    .home-page { background: var(--bibliotek-background) !important; }
    .home-sidebar { height: 100vh; z-index: 100; }
    .home-main { min-width: 0; }
    .home-container { max-width: 1760px; margin: 0 auto; }

    /* Banner principal */
    .hero-carousel {
        position: relative;
        border-radius: 22px;
        overflow: hidden;
        background: var(--bibliotek-navy);
    }
    .hero-carousel .carousel-inner,
    .hero-carousel .carousel-item { min-height: 360px; }
    .hero-slide {
        min-height: 360px;
        display: flex;
        align-items: center;
        position: relative;
        background-size: cover;
        background-repeat: no-repeat;
    }
    .hero-content {
        width: min(650px, 75%);
        padding: 55px 72px 65px;
        color: #fff;
        position: relative;
        z-index: 2;
    }
    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 17px;
        color: #FFE3D8;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }
    .hero-eyebrow-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #FF895F;
        box-shadow: 0 0 0 5px rgba(255,137,95,.16);
    }
    .hero-title {
        max-width: 590px;
        margin: 0 0 14px;
        color: #fff;
        font-size: clamp(2rem, 3.3vw, 3.15rem);
        font-weight: 800;
        line-height: 1.12;
        letter-spacing: -.8px;
        text-wrap: balance;
    }
    .hero-description {
        max-width: 490px;
        margin: 0 0 25px;
        color: rgba(255,255,255,.83);
        font-size: 15px;
        line-height: 1.7;
    }
    .hero-button {
        padding: 12px 19px;
        border: 0;
        border-radius: 10px;
        background: var(--bibliotek-orange);
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 7px 18px rgba(226,92,60,.25);
        transition: background .2s ease, transform .2s ease;
    }
    .hero-button:hover,
    .hero-button:focus {
        background: var(--bibliotek-orange-dark);
        color: #fff;
        transform: translateY(-2px);
    }
    .hero-brand-mark {
        position: absolute;
        right: 9%;
        bottom: 9%;
        width: 116px;
        height: 116px;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px solid rgba(255,255,255,.23);
        border-radius: 28px;
        color: rgba(255,255,255,.24);
        font-size: 58px;
        transform: rotate(-9deg);
    }
    .hero-indicators { justify-content: flex-start; margin: 0 0 22px 72px; z-index: 4; }
    .hero-indicators [data-bs-target] {
        width: 23px;
        height: 4px;
        margin: 0 5px;
        border: 0;
        border-radius: 10px;
        background-color: rgba(255,255,255,.55);
    }
    .hero-indicators .active { width: 38px; background-color: #FF895F; }
    .hero-control { width: 48px; opacity: .9; z-index: 4; }
    .hero-control-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 50%;
        background: rgba(9,13,40,.32);
        color: #fff;
        backdrop-filter: blur(5px);
    }

    /* Títulos */
    .section-kicker {
        display: inline-block;
        margin-bottom: 5px;
        color: var(--bibliotek-orange);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.4px;
    }
    .section-title {
        color: var(--bibliotek-navy);
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -.35px;
    }
    .section-subtitle { color: var(--bibliotek-muted); font-size: 13px; }

    /* Cards de resumo */
    .summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 106px;
        padding: 19px;
        border: 1px solid var(--bibliotek-border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(15,23,42,.035);
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }
    .summary-card:hover {
        transform: translateY(-3px);
        border-color: rgba(226,92,60,.35);
        box-shadow: 0 10px 24px rgba(15,23,42,.07);
    }
    .summary-icon {
        width: 49px;
        height: 49px;
        flex: 0 0 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 22px;
    }
    .summary-icon-orange { color: #C94A2E; background: #FFF0EA; }
    .summary-icon-blue { color: #3155A6; background: #EEF3FF; }
    .summary-icon-rose { color: #C2415B; background: #FFF0F3; }
    .summary-copy { display: flex; flex-direction: column; min-width: 0; }
    .summary-label { color: var(--bibliotek-muted); font-size: 11px; font-weight: 600; }
    .summary-value { margin-top: 2px; color: var(--bibliotek-navy); font-size: 18px; font-weight: 800; }
    .summary-note { margin-top: 2px; color: #8490A2; font-size: 11px; }
    .summary-arrow { margin-left: auto; color: #A0A9B8; font-size: 17px; }

    /* Categorias */
    .categories-intro { padding-top: 2px; }
    .category-section { min-width: 0; }
    .category-heading { min-height: 48px; }
    .category-title { color: var(--bibliotek-navy); font-size: 18px; font-weight: 800; }
    .category-count {
        display: inline-flex;
        align-items: center;
        padding: 4px 9px;
        border: 1px solid #F3D8CF;
        border-radius: 30px;
        background: #FFF4EF;
        color: #B94D32;
        font-size: 10px;
        font-weight: 700;
    }
    .category-subtitle { margin-top: 4px; color: #8290A3; font-size: 11px; }
    .category-control {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--bibliotek-border);
        border-radius: 50%;
        background: #fff;
        color: #526078;
        box-shadow: 0 2px 7px rgba(15,23,42,.05);
        transition: all .2s ease;
    }
    .category-control:hover { border-color: var(--bibliotek-orange); background: #FFF1EB; color: var(--bibliotek-orange); }

    /* Carrossel de livros */
    .book-carousel {
        display: flex;
        gap: 17px;
        overflow-x: auto;
        padding: 2px 2px 15px;
        scroll-behavior: smooth;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .book-carousel::-webkit-scrollbar { display: none; }
    .book-card {
        flex: 0 0 198px;
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--bibliotek-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 13px rgba(15,23,42,.045);
        scroll-snap-align: start;
        transition: transform .22s ease, box-shadow .22s ease;
    }
    .book-card:hover { transform: translateY(-4px); box-shadow: 0 11px 23px rgba(15,23,42,.10); }
    .book-cover-wrap {
        position: relative;
        height: 232px;
        overflow: hidden;
        background: linear-gradient(145deg, #EEF1F6, #DDE3EC);
    }
    .book-cover-placeholder {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        color: #8994A6;
        background: linear-gradient(145deg, #F1F3F7, #E3E8F0);
    }
    .book-cover-placeholder i { font-size: 45px; }
    .book-cover-placeholder span { font-size: 9px; font-weight: 800; letter-spacing: 1.8px; }
    .book-cover-image {
        position: absolute;
        inset: 0;
        z-index: 1;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .35s ease;
    }
    .book-card:hover .book-cover-image { transform: scale(1.045); }
    .book-status {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 2;
        max-width: calc(100% - 58px);
        overflow: hidden;
        padding: 5px 9px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
        backdrop-filter: blur(7px);
    }
    .status-available { color: #166534; background: rgba(220,252,231,.95); }
    .status-reserved { color: #92400E; background: rgba(254,243,199,.96); }
    .status-unavailable { color: #991B1B; background: rgba(254,226,226,.96); }
    .status-neutral { color: #334155; background: rgba(241,245,249,.96); }
    .favorite-form { position: absolute; top: 9px; right: 9px; z-index: 3; margin: 0; }
    .favorite-button {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 50%;
        background: rgba(255,255,255,.96);
        color: #64748B;
        box-shadow: 0 2px 9px rgba(15,23,42,.16);
        transition: transform .2s ease, color .2s ease;
    }
    .favorite-button:hover { transform: scale(1.08); color: #DC3545; }
    .favorite-button .is-favorite { color: #DC3545; }
    .book-card-body { padding: 13px 13px 12px; }
    .book-title {
        display: -webkit-box;
        min-height: 39px;
        margin: 0 0 5px;
        overflow: hidden;
        color: var(--bibliotek-navy);
        font-size: 12px;
        font-weight: 800;
        line-height: 1.55;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }
    .book-author {
        overflow: hidden;
        margin: 0 0 11px;
        color: #7B8798;
        font-size: 10px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .book-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        padding-top: 9px;
        border-top: 1px solid #F0F2F6;
    }
    .book-rating { color: #9A6B08; font-size: 10px; font-weight: 800; white-space: nowrap; }
    .book-rating i { margin-right: 3px; color: #F5B82E; }
    .book-category-label {
        max-width: 105px;
        overflow: hidden;
        color: #8993A3;
        font-size: 9px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Estado vazio */
    .empty-library {
        padding: 55px 20px;
        border: 1px dashed #D5DCE7;
        border-radius: 18px;
        background: #fff;
        text-align: center;
    }
    .empty-library-icon {
        width: 76px;
        height: 76px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 22px;
        background: #FFF0EA;
        color: var(--bibliotek-orange);
        font-size: 35px;
    }
    .empty-library h3 { color: var(--bibliotek-navy); font-size: 19px; font-weight: 800; }
    .empty-library p { margin: 0; color: var(--bibliotek-muted); font-size: 13px; }

    @media (max-width: 767.98px) {
        .home-container { padding-top: 18px !important; }
        .hero-carousel,
        .hero-carousel .carousel-inner,
        .hero-carousel .carousel-item,
        .hero-slide { min-height: 330px; }
        .hero-slide {
            background-position: center !important;
        }
        .hero-content { width: 100%; padding: 42px 28px 58px; }
        .hero-title { font-size: 29px; }
        .hero-description { max-width: 390px; font-size: 13px; }
        .hero-brand-mark { right: 7%; bottom: 8%; width: 70px; height: 70px; border-radius: 18px; font-size: 36px; }
        .hero-indicators { margin-left: 28px; }
        .hero-control { width: 34px; }
        .hero-control-icon { width: 30px; height: 30px; }
        .section-title { font-size: 20px; }
        .summary-card { min-height: 88px; padding: 14px; }
        .summary-value { font-size: 16px; }
        .book-card { flex-basis: 174px; }
        .book-cover-wrap { height: 210px; }
    }

    @media (max-width: 420px) {
        .hero-content { padding-left: 22px; padding-right: 22px; }
        .hero-title { font-size: 25px; }
        .hero-description { font-size: 12px; }
        .category-title { font-size: 16px; }
        .book-card { flex-basis: 164px; }
    }
</style>

{{-- NAVEGAÇÃO DOS CARROSSÉIS DE CATEGORIA --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-book-section]').forEach(function (section) {
        const carousel = section.querySelector('.book-carousel');
        const previous = section.querySelector('[data-scroll="prev"]');
        const next = section.querySelector('[data-scroll="next"]');

        if (!carousel) return;

        const scrollAmount = function () {
            return Math.max(260, Math.round(carousel.clientWidth * 0.8));
        };

        previous?.addEventListener('click', function () {
            carousel.scrollBy({ left: -scrollAmount(), behavior: 'smooth' });
        });

        next?.addEventListener('click', function () {
            carousel.scrollBy({ left: scrollAmount(), behavior: 'smooth' });
        });
    });
});
</script>

@endsection
