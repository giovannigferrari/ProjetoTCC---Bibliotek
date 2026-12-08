
@extends('layouts.app')

@section('title', 'Detalhes do TCC')

@section('content')

<div class="biblioteca-detalhe d-flex min-vh-100">

    {{-- =====================================================
         SIDEBAR
    ====================================================== --}}

    <aside class="sidebar-container d-none d-lg-block">

        @include('usuario.sidebar')

    </aside>


    {{-- =====================================================
         CONTEÚDO PRINCIPAL
    ====================================================== --}}

    <main class="conteudo-principal flex-grow-1 min-w-0">

        {{-- NAVBAR --}}
        @include('usuario.navbar')


        <div class="container-fluid detalhe-container">

            <div class="detalhe-content">

                {{-- =================================================
                     BOTÃO VOLTAR
                ================================================== --}}

                <a href="{{ url()->previous() }}"
                   class="btn-voltar">

                    <i class="bi bi-arrow-left"></i>

                    <span>Voltar</span>

                </a>


                {{-- =================================================
                     DADOS INICIAIS
                ================================================== --}}

                @php

                    $arquivoDisponivel = !empty($arquivoPdfUrl);

                    $curso = $tcc->curso_tcc ?? 'Trabalho acadêmico';

                @endphp


                {{-- =================================================
                     CAPA DO TCC
                ================================================== --}}

                <section class="tcc-apresentacao">

                    <div class="capa-container">

                        <div class="capa-tcc">

                            @if($capaUrl)

                                <img
                                    src="{{ $capaUrl }}"
                                    alt="Capa do TCC {{ $tcc->titulo_tcc }}"
                                    onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.classList.remove('d-none');"
                                >

                                <div class="d-none capa-fallback-container">

                                    <i class="bi bi-file-earmark-pdf capa-fallback"></i>

                                </div>

                            @else

                                <div class="capa-fallback-container">

                                    <i class="bi bi-file-earmark-pdf capa-fallback"></i>

                                </div>

                            @endif

                        </div>


                        {{-- SELO DO TCC --}}

                        <span class="status-tcc">

                            <i class="bi bi-mortarboard-fill"></i>

                            Trabalho acadêmico

                        </span>

                    </div>


                    {{-- =================================================
                         AÇÕES DO PDF
                    ================================================== --}}

                    <div class="acoes-tcc">

                        @if($arquivoDisponivel)

                            <a href="{{ $arquivoPdfUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn-visualizar">

                                <i class="bi bi-eye"></i>

                                Visualizar PDF

                            </a>


                            <a href="{{ $arquivoPdfUrl }}"
                               download
                               class="btn-download">

                                <i class="bi bi-download"></i>

                                Baixar TCC

                            </a>

                        @else

                            <button type="button"
                                    class="btn-pdf-indisponivel"
                                    disabled>

                                <i class="bi bi-file-earmark-x"></i>

                                PDF indisponível

                            </button>

                        @endif

                    </div>


                    {{-- =================================================
                         INFORMAÇÕES CADASTRAIS
                    ================================================== --}}

                    <section class="informacoes-section">

                        <h5 class="informacoes-titulo">

                            <i class="bi bi-info-circle"></i>

                            Informações

                        </h5>


                        <div class="informacoes-lista">

                            @forelse($dadosCadastro as $rotulo => $valor)

                                @php

                                    $campo = mb_strtolower($rotulo);

                                    $icone = 'bi-info-circle';

                                    if (
                                        str_contains($campo, 'data') ||
                                        str_contains($campo, 'ano')
                                    ) {
                                        $icone = 'bi-calendar-event';
                                    }

                                    elseif (
                                        str_contains($campo, 'orientador')
                                    ) {
                                        $icone = 'bi-person-badge';
                                    }

                                    elseif (
                                        str_contains($campo, 'autor')
                                    ) {
                                        $icone = 'bi-person';
                                    }

                                    elseif (
                                        str_contains($campo, 'curso')
                                    ) {
                                        $icone = 'bi-mortarboard';
                                    }

                                    elseif (
                                        str_contains($campo, 'turma')
                                    ) {
                                        $icone = 'bi-people';
                                    }

                                    elseif (
                                        str_contains($campo, 'palavra')
                                    ) {
                                        $icone = 'bi-tags';
                                    }

                                    elseif (
                                        str_contains($campo, 'resumo')
                                    ) {
                                        $icone = 'bi-text-paragraph';
                                    }

                                @endphp


                                <div class="informacao-item">

                                    <i class="bi {{ $icone }} informacao-icone"></i>

                                    <span class="informacao-label">

                                        {{ $rotulo }}:

                                    </span>

                                    <strong class="informacao-valor">

                                        {{ $valor }}

                                    </strong>

                                </div>


                            @empty

                                <p class="text-muted small">

                                    Nenhuma informação cadastral adicional encontrada.

                                </p>

                            @endforelse

                        </div>

                    </section>


                    {{-- =================================================
                         IDENTIFICAÇÃO DO TCC
                    ================================================== --}}

                    <section class="identificacao-tcc">


                        {{-- CATEGORIA / CURSO --}}

                        <span class="categoria-tcc">

                            {{ $curso }}

                        </span>


                        {{-- TÍTULO --}}

                        <h1 class="titulo-tcc">

                            {{ $tcc->titulo_tcc ?? 'TCC sem título' }}

                        </h1>


                        {{-- AUTOR --}}

                        <p class="autor-tcc">

                            {{ $tcc->autor_tcc ?? 'Autor não informado' }}

                        </p>


                        {{-- =================================================
                             METADADOS PRINCIPAIS
                        ================================================== --}}

                        <div class="metadados-tcc">

                            <div class="metadado-item">

                                <i class="bi bi-person-badge"></i>

                                <div>

                                    <span>Orientador</span>

                                    <strong>

                                        {{ $tcc->orientador_tcc ?? 'Não informado' }}

                                    </strong>

                                </div>

                            </div>


                            <div class="metadado-item">

                                <i class="bi bi-book"></i>

                                <div>

                                    <span>Curso</span>

                                    <strong>

                                        {{ $tcc->curso_tcc ?? 'Não informado' }}

                                    </strong>

                                </div>

                            </div>


                            <div class="metadado-item">

                                <i class="bi bi-people"></i>

                                <div>

                                    <span>Turma</span>

                                    <strong>

                                        {{ $tcc->turma_tcc ?? 'Não informada' }}

                                    </strong>

                                </div>

                            </div>


                            <div class="metadado-item">

                                <i class="bi bi-calendar-event"></i>

                                <div>

                                    <span>Ano</span>

                                    <strong>

                                        {{ $tcc->ano_tcc ?? 'Não informado' }}

                                    </strong>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                             RESUMO DO TCC
                        ================================================== --}}

                        @if(!empty($tcc->resumo_tcc))

                            <div class="resumo-tcc">

                                <h5 class="resumo-titulo">

                                    <i class="bi bi-text-paragraph"></i>

                                    Resumo

                                </h5>

                                <p>

                                    {{ $tcc->resumo_tcc }}

                                </p>

                            </div>

                        @endif


                        {{-- =================================================
                             PALAVRAS-CHAVE
                        ================================================== --}}

                        @if(!empty($tcc->palavras_chave_tcc))

                            <div class="palavras-chave-tcc">

                                <h6>

                                    <i class="bi bi-tags"></i>

                                    Palavras-chave

                                </h6>

                                <p>

                                    {{ $tcc->palavras_chave_tcc }}

                                </p>

                            </div>

                        @endif


                    </section>

                </section>

            </div>

        </div>

    </main>

</div>


{{-- ============================================================
     ESTILIZAÇÃO CSS
============================================================ --}}

<style>

/* ============================================================
   CONFIGURAÇÕES GERAIS
============================================================ */

.biblioteca-detalhe {

    background: #F5F4F9;
    min-height: 100vh;
    color: #090D28;
    font-family: 'Poppins', sans-serif;

}

.conteudo-principal {

    min-width: 0;
    background: #F5F4F9;

}

.sidebar-container {

    width: 227px;
    min-width: 227px;
    height: 100vh;
    position: sticky;
    top: 0;
    z-index: 100;
    background: #090D28;

}


/* ============================================================
   CONTEÚDO CENTRAL
============================================================ */

.detalhe-container {

    padding: 28px 35px 60px;

}

.detalhe-content {

    width: 100%;
    max-width: 900px;
    margin: 0 auto;

}


/* ============================================================
   BOTÃO VOLTAR
============================================================ */

.btn-voltar {

    display: inline-flex;
    align-items: center;
    gap: 9px;

    color: #777995;
    text-decoration: none;

    font-size: 14px;
    font-weight: 500;

    margin-bottom: 23px;

    transition: .2s ease;

}

.btn-voltar:hover {

    color: #E25C3C;
    transform: translateX(-3px);

}

.btn-voltar i {

    font-size: 17px;

}


/* ============================================================
   CAPA DO TCC
============================================================ */

.tcc-apresentacao {

    width: 100%;

}

.capa-container {

    position: relative;
    width: 212px;
    max-width: 100%;
    margin-bottom: 17px;

}

.capa-tcc {

    width: 212px;
    max-width: 100%;
    height: 304px;

    background: #E7E7EF;

    border-radius: 17px;
    overflow: hidden;

    display: flex;
    align-items: center;
    justify-content: center;

    box-shadow: 0 8px 22px rgba(9, 13, 40, .13);

}

.capa-tcc img {

    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;

}

.capa-fallback-container {

    width: 100%;
    height: 100%;

    display: flex;
    align-items: center;
    justify-content: center;

}

.capa-fallback {

    color: #999BB2;
    font-size: 65px;

}


/* ============================================================
   SELO DO TCC
============================================================ */

.status-tcc {

    position: absolute;
    right: -7px;
    bottom: -9px;

    padding: 6px 13px;

    border-radius: 30px;

    background: #2563EB;
    color: #FFFFFF;

    font-size: 12px;
    font-weight: 600;

    white-space: nowrap;

    box-shadow: 0 3px 10px rgba(0, 0, 0, .12);

}

.status-tcc i {

    margin-right: 4px;

}


/* ============================================================
   BOTÕES DE AÇÃO
============================================================ */

.acoes-tcc {

    width: 212px;
    max-width: 100%;

    display: flex;
    flex-direction: column;
    gap: 8px;

    margin-top: 23px;
    margin-bottom: 33px;

}

.btn-visualizar,
.btn-download,
.btn-pdf-indisponivel {

    width: 100%;
    min-height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    padding: 10px 12px;

    border: 1px solid transparent;
    border-radius: 13px;

    font-size: 13px;
    font-weight: 600;

    text-decoration: none;

    transition: all .2s ease;

}

.btn-visualizar {

    background: #090D28;
    color: #FFFFFF;

}

.btn-visualizar:hover {

    background: #171B45;
    color: #FFFFFF;
    transform: translateY(-2px);

}

.btn-download {

    background: #E25C3C;
    color: #FFFFFF;

}

.btn-download:hover {

    background: #C9472A;
    color: #FFFFFF;
    transform: translateY(-2px);

}

.btn-pdf-indisponivel {

    background: #ADB0BA;
    color: #FFFFFF;
    cursor: not-allowed;

}


/* ============================================================
   INFORMAÇÕES CADASTRAIS
============================================================ */

.informacoes-section {

    margin-top: 8px;
    margin-bottom: 43px;
    padding-left: 15px;

}

.informacoes-titulo {

    font-size: 15px;
    font-weight: 700;

    color: #090D28;

    margin-bottom: 12px;

}

.informacoes-titulo i {

    margin-right: 5px;
    color: #777B9C;

}

.informacoes-lista {

    display: flex;
    flex-direction: column;
    gap: 10px;

}

.informacao-item {

    display: flex;
    align-items: flex-start;
    gap: 8px;

    font-size: 12px;
    line-height: 1.5;

    flex-wrap: wrap;

}

.informacao-icone {

    color: #8588A6;
    font-size: 13px;
    width: 13px;
    flex-shrink: 0;

}

.informacao-label {

    color: #777995;
    font-weight: 400;

}

.informacao-valor {

    color: #090D28;
    font-weight: 600;
    overflow-wrap: anywhere;

}


/* ============================================================
   IDENTIFICAÇÃO DO TCC
============================================================ */

.identificacao-tcc {

    margin-top: 15px;
    max-width: 800px;

}

.categoria-tcc {

    display: inline-block;

    padding: 4px 11px;

    border-radius: 20px;

    background: #F7DED7;
    color: #D94820;

    font-size: 12px;
    font-weight: 500;

    margin-bottom: 9px;

}

.titulo-tcc {

    color: #090D28;

    font-size: 27px;
    font-weight: 750;

    line-height: 1.3;

    margin-bottom: 8px;

    overflow-wrap: anywhere;

}

.autor-tcc {

    color: #777995;

    font-size: 15px;
    font-weight: 400;

    margin-bottom: 22px;

}


/* ============================================================
   METADADOS PRINCIPAIS
============================================================ */

.metadados-tcc {

    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 17px 25px;

    margin: 22px 0 30px;

    max-width: 650px;

}

.metadado-item {

    display: flex;
    align-items: flex-start;
    gap: 11px;

}

.metadado-item > i {

    color: #8588A6;

    font-size: 18px;

    margin-top: 2px;

}

.metadado-item div {

    display: flex;
    flex-direction: column;
    gap: 3px;

}

.metadado-item span {

    color: #777995;

    font-size: 11px;

}

.metadado-item strong {

    color: #090D28;

    font-size: 13px;
    font-weight: 600;

    overflow-wrap: anywhere;

}


/* ============================================================
   RESUMO
============================================================ */

.resumo-tcc {

    border-top: 1px solid rgba(9, 13, 40, .10);

    padding-top: 23px;
    margin-top: 24px;
    margin-bottom: 28px;

}

.resumo-titulo {

    color: #090D28;

    font-size: 16px;
    font-weight: 700;

    margin-bottom: 13px;

}

.resumo-titulo i {

    color: #E25C3C;
    margin-right: 7px;

}

.resumo-tcc p {

    color: #777995;

    font-size: 13px;
    line-height: 1.9;

    text-align: justify;

    overflow-wrap: anywhere;

}


/* ============================================================
   PALAVRAS-CHAVE
============================================================ */

.palavras-chave-tcc {

    border-top: 1px solid rgba(9, 13, 40, .10);

    padding-top: 20px;
    margin-top: 20px;

}

.palavras-chave-tcc h6 {

    color: #090D28;

    font-size: 14px;
    font-weight: 700;

    margin-bottom: 10px;

}

.palavras-chave-tcc h6 i {

    color: #E25C3C;
    margin-right: 6px;

}

.palavras-chave-tcc p {

    color: #777995;
    font-size: 13px;
    line-height: 1.7;

    overflow-wrap: anywhere;

}


/* ============================================================
   RESPONSIVIDADE
============================================================ */

@media (max-width: 991.98px) {

    .detalhe-container {

        padding: 25px 25px 45px;

    }

    .detalhe-content {

        max-width: 760px;

    }

}

@media (max-width: 575.98px) {

    .detalhe-container {

        padding: 20px 18px 40px;

    }

    .capa-container,
    .capa-livro {

        width: 190px;

    }

    .capa-livro {

        height: 275px;

    }

    .acoes-tcc {

        width: 190px;

    }

    .titulo-tcc {

        font-size: 23px;

    }

    .autor-tcc {

        font-size: 14px;

    }

    .informacoes-section {

        padding-left: 5px;
        margin-bottom: 34px;

    }

    .metadados-tcc {

        grid-template-columns: 1fr;
        gap: 15px;

    }

    .resumo-tcc p {

        font-size: 12px;

    }

}

</style>

@endsection
