
@extends('layouts.app')

@section('title', 'Detalhes do Livro')

@section('content')

@php
    // =========================================================
    // STATUS E DISPONIBILIDADE DO LIVRO
    // =========================================================

    $statusLivro = $livro->status_livro ?? 'Não informado';

    $reservaAtiva = (bool) ($reservaAtiva ?? false);
    $podeReservar = (bool) ($podeReservar ?? false);

    if ($reservaAtiva) {
        $statusExibicao = 'Reservado';
    } else {
        $statusExibicao = $statusLivro;
    }

    $statusNormalizado = mb_strtolower(trim($statusExibicao));

    if (in_array($statusNormalizado, ['disponível', 'disponivel'])) {
        $classeStatus = 'status-disponivel';
        $iconeStatus = 'bi-check-circle-fill';
    } elseif ($statusNormalizado === 'reservado') {
        $classeStatus = 'status-reservado';
        $iconeStatus = 'bi-calendar-check-fill';
    } else {
        $classeStatus = 'status-indisponivel';
        $iconeStatus = 'bi-x-circle-fill';
    }

    $avaliacao = (float) ($livro->avaliacao_livro ?? 0);
    $avaliacao = max(0, min(5, $avaliacao));

    // Verificar autenticação do usuário.
    $usuarioAutenticado =
        session('usuario_logado') &&
        (
            session()->has('id_usuario') ||
            session()->has('usuario_id')
        );
@endphp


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
                     MENSAGENS DO SISTEMA
                ================================================== --}}

                @if(session('success'))

                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm">

                        <i class="bi bi-check-circle-fill me-2"></i>

                        {{ session('success') }}

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                        </button>

                    </div>

                @endif


                @if(session('error'))

                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm">

                        <i class="bi bi-exclamation-circle-fill me-2"></i>

                        {{ session('error') }}

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                        </button>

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
                     BOTÃO VOLTAR
                ================================================== --}}

                <a href="{{ url()->previous() }}" class="btn-voltar">

                    <i class="bi bi-arrow-left"></i>

                    <span>Voltar</span>

                </a>


                {{-- =================================================
                     APRESENTAÇÃO DO LIVRO
                ================================================== --}}

                <div class="livro-apresentacao">


                    {{-- =================================================
                         CAPA DO LIVRO
                    ================================================== --}}

                    <div class="capa-container">

                        <div class="capa-livro">

                            @if($capaUrl)

                                <img
                                    src="{{ $capaUrl }}"
                                    alt="Capa de {{ $livro->titulo_livro }}"
                                    onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.classList.remove('d-none');"
                                >

                                <div class="d-none capa-fallback-container">

                                    <i class="bi bi-book capa-fallback"></i>

                                </div>

                            @else

                                <div class="capa-fallback-container">

                                    <i class="bi bi-book capa-fallback"></i>

                                </div>

                            @endif

                        </div>


                        {{-- STATUS SOBRE A CAPA --}}

                        <span class="status-livro {{ $classeStatus }}">

                            <i class="bi {{ $iconeStatus }}"></i>

                            {{ $statusExibicao }}

                        </span>

                    </div>


                    {{-- =================================================
                         RESERVA DO LIVRO
                    ================================================== --}}

                    <section class="reserva-section">

                        @if($podeReservar)

                            {{-- USUÁRIO AUTENTICADO --}}

                            @if($usuarioAutenticado)

                                {{-- BOTÃO PARA ABRIR A ABA DE AGENDAMENTO --}}

                                <button
                                    type="button"
                                    class="btn-reservar"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#painelAgendamento"
                                    aria-expanded="{{ $errors->has('data_reserva') ? 'true' : 'false' }}"
                                    aria-controls="painelAgendamento"
                                >

                                    <i class="bi bi-calendar-check"></i>

                                    Reservar livro

                                </button>


                                <p class="reserva-descricao">

                                    <i class="bi bi-info-circle"></i>

                                    Escolha o dia desejado para agendar seu empréstimo.

                                </p>


                                {{-- =================================================
                                     ABA EXPANSÍVEL DE AGENDAMENTO
                                ================================================== --}}

                                <div
                                    class="collapse mt-3 {{ $errors->has('data_reserva') ? 'show' : '' }}"
                                    id="painelAgendamento"
                                >

                                    <div class="painel-agendamento">


                                        <h5 class="painel-titulo">

                                            <i class="bi bi-calendar3"></i>

                                            Agendar empréstimo

                                        </h5>


                                        <p class="painel-descricao">

                                            Selecione a data desejada para retirar o livro.

                                        </p>


                                        {{-- FORMULÁRIO DE RESERVA --}}

                                        <form
                                            action="{{ route('usuario.livros.reservar', $livro->id_livro) }}"
                                            method="POST"
                                        >

                                            @csrf


                                            {{-- DATA DA RESERVA --}}

                                            <div class="mb-3">

                                                <label
                                                    for="data_reserva"
                                                    class="label-data"
                                                >

                                                    <i class="bi bi-calendar-event me-1"></i>

                                                    Data da reserva

                                                </label>


                                                <input
                                                    type="date"
                                                    name="data_reserva"
                                                    id="data_reserva"
                                                    class="form-control campo-data @error('data_reserva') is-invalid @enderror"
                                                    min="{{ now()->toDateString() }}"
                                                    value="{{ old('data_reserva') }}"
                                                    required
                                                >


                                                @error('data_reserva')

                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>

                                                @enderror

                                            </div>


                                            {{-- =================================================
                                                 PERÍODO DO EMPRÉSTIMO
                                            ================================================== --}}

                                            <div class="periodo-emprestimo">


                                                <div class="periodo-cabecalho">

                                                    <span>

                                                        <i class="bi bi-clock-history"></i>

                                                        Período do empréstimo

                                                    </span>


                                                    <span class="badge-periodo">

                                                        7 dias corridos

                                                    </span>

                                                </div>


                                                <div class="periodo-datas">


                                                    <div>

                                                        <small>
                                                            Data de retirada
                                                        </small>

                                                        <strong id="dataRetiradaPreview">

                                                            Selecione uma data

                                                        </strong>

                                                    </div>


                                                    <i class="bi bi-arrow-right"></i>


                                                    <div>

                                                        <small>
                                                            Devolução prevista
                                                        </small>

                                                        <strong id="dataDevolucaoPreview">

                                                            Selecione uma data

                                                        </strong>

                                                    </div>


                                                </div>

                                            </div>


                                            {{-- AVISO SOBRE O EMPRÉSTIMO --}}

                                            <div class="aviso-agendamento">

                                                <i class="bi bi-info-circle-fill"></i>

                                                <span>

                                                    O empréstimo terá duração de 7 dias corridos.
                                                    Sua solicitação ficará pendente até a
                                                    confirmação da biblioteca.

                                                </span>

                                            </div>


                                            {{-- BOTÃO CONFIRMAR --}}

                                            <button
                                                type="submit"
                                                class="btn-confirmar-reserva"
                                            >

                                                <i class="bi bi-check-circle"></i>

                                                Confirmar reserva

                                            </button>


                                        </form>

                                    </div>

                                </div>


                            @else

                                {{-- USUÁRIO NÃO AUTENTICADO --}}

                                <a
                                    href="{{ route('login') }}"
                                    class="btn-reservar"
                                >

                                    <i class="bi bi-box-arrow-in-right"></i>

                                    Entrar para reservar

                                </a>


                                <p class="reserva-descricao">

                                    Entre na sua conta para solicitar uma reserva.

                                </p>

                            @endif


                        @elseif($reservaAtiva || $statusNormalizado === 'reservado')

                            {{-- LIVRO JÁ RESERVADO --}}

                            <div class="aviso-reserva">

                                <i class="bi bi-calendar-x-fill"></i>

                                Livro já reservado

                            </div>


                            <p class="reserva-descricao">

                                Este exemplar possui uma solicitação de reserva ativa.

                            </p>


                        @else

                            {{-- LIVRO INDISPONÍVEL --}}

                            <div class="aviso-indisponivel">

                                <i class="bi bi-exclamation-circle-fill"></i>

                                Livro indisponível

                            </div>


                            <p class="reserva-descricao">

                                Não é possível reservar este exemplar no momento.

                            </p>

                        @endif

                    </section>


                    {{-- =================================================
                         INFORMAÇÕES CADASTRAIS
                    ================================================== --}}

                    <section class="informacoes-section">


                        <h5 class="informacoes-titulo">

                            <i class="bi bi-info-circle"></i>

                            Informações

                        </h5>


                        <div class="informacoes-lista">

                            @forelse(($dadosCadastro ?? []) as $rotulo => $valor)

                                @php

                                    $campo = mb_strtolower($rotulo);

                                    $icone = 'bi-info-circle';

                                    if (
                                        str_contains($campo, 'data') ||
                                        str_contains($campo, 'publicação') ||
                                        str_contains($campo, 'ano')
                                    ) {
                                        $icone = 'bi-calendar-event';
                                    }

                                    elseif (str_contains($campo, 'página')) {
                                        $icone = 'bi-file-earmark-text';
                                    }

                                    elseif (str_contains($campo, 'isbn')) {
                                        $icone = 'bi-hash';
                                    }

                                    elseif (str_contains($campo, 'editora')) {
                                        $icone = 'bi-buildings';
                                    }

                                    elseif (
                                        str_contains($campo, 'cópia') ||
                                        str_contains($campo, 'exemplar')
                                    ) {
                                        $icone = 'bi-people';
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
                         IDENTIFICAÇÃO DO LIVRO
                    ================================================== --}}

                    <section class="livro-identificacao">


                        {{-- CATEGORIA --}}

                        <span class="categoria-livro">

                            {{ $livro->categoria_livro ?? 'Geral' }}

                        </span>


                        {{-- TÍTULO --}}

                        <h1 class="titulo-livro">

                            {{ $livro->titulo_livro ?? 'Livro sem título' }}

                        </h1>


                        {{-- AUTOR --}}

                        <p class="autor-livro">

                            {{ $livro->autor_livro ?? 'Autor não informado' }}

                        </p>


                        {{-- =================================================
                             AVALIAÇÃO
                        ================================================== --}}

                        @if(isset($livro->avaliacao_livro))

                            <div class="avaliacao-livro">


                                <div class="estrelas-livro">

                                    @for($i = 1; $i <= 5; $i++)

                                        <i class="bi {{ $i <= round($avaliacao) ? 'bi-star-fill' : 'bi-star' }}"></i>

                                    @endfor

                                </div>


                                <strong class="nota-livro">

                                    {{ number_format($avaliacao, 1, ',', '.') }}

                                </strong>


                                <span class="avaliacao-descricao">

                                    Avaliação média dos leitores

                                </span>

                            </div>

                        @endif


                    </section>

                </div>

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
   CAPA DO LIVRO
============================================================ */

.livro-apresentacao {
    width: 100%;
}

.capa-container {
    position: relative;
    width: 212px;
    max-width: 100%;
    margin-bottom: 17px;
}

.capa-livro {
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

.capa-livro img {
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
   STATUS DO LIVRO
============================================================ */

.status-livro {
    position: absolute;
    right: -7px;
    bottom: -9px;

    padding: 5px 13px;

    border-radius: 30px;

    font-size: 12px;
    font-weight: 600;

    color: #FFFFFF;
    white-space: nowrap;

    box-shadow: 0 3px 10px rgba(0, 0, 0, .12);
}

.status-disponivel {
    background: #059669;
}

.status-reservado {
    background: #D97706;
}

.status-indisponivel {
    background: #DC3545;
}

.status-livro i {
    margin-right: 4px;
}


/* ============================================================
   RESERVA DO LIVRO
============================================================ */

.reserva-section {
    width: 100%;
    max-width: 420px;
    margin-top: 22px;
    margin-bottom: 32px;
}

.btn-reservar {
    width: 100%;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    padding: 12px 15px;

    border: none;
    border-radius: 12px;

    background: #E25C3C;
    color: #FFFFFF;

    font-size: 13px;
    font-weight: 600;

    text-decoration: none;

    cursor: pointer;

    transition: all .2s ease;
}

.btn-reservar:hover {
    background: #C9472A;
    color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(226, 92, 60, .2);
}

.btn-reservar i {
    font-size: 16px;
}

.reserva-descricao {
    color: #777995;
    font-size: 11px;
    line-height: 1.6;
    margin-top: 10px;
    margin-bottom: 0;
}

.reserva-descricao i {
    margin-right: 4px;
}

.aviso-reserva,
.aviso-indisponivel {
    width: 100%;

    padding: 12px;

    border-radius: 12px;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    font-size: 12px;
    font-weight: 600;
}

.aviso-reserva {
    background: #FFF3CD;
    color: #856404;
}

.aviso-indisponivel {
    background: #FCE8E8;
    color: #DC3545;
}


/* ============================================================
   PAINEL EXPANSÍVEL DE AGENDAMENTO
============================================================ */

.painel-agendamento {
    width: 100%;
    padding: 18px;
    background: #FFFFFF;
    border: 1px solid #E7E7EF;
    border-radius: 14px;
    box-shadow: 0 5px 18px rgba(9, 13, 40, .07);
}

.painel-titulo {
    font-size: 15px;
    font-weight: 700;
    color: #090D28;
    margin-bottom: 6px;
}

.painel-titulo i {
    color: #E25C3C;
    margin-right: 6px;
}

.painel-descricao {
    font-size: 11px;
    color: #777995;
    line-height: 1.6;
    margin-bottom: 18px;
}

.label-data {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #090D28;
    margin-bottom: 8px;
}

.campo-data {
    width: 100%;
    height: 43px;
    border: 1px solid #DADBE5;
    border-radius: 9px;
    padding: 8px 10px;
    font-size: 12px;
    color: #090D28;
}

.campo-data:focus {
    border-color: #E25C3C;
    box-shadow: 0 0 0 3px rgba(226, 92, 60, .12);
}


/* ============================================================
   PERÍODO DO EMPRÉSTIMO
============================================================ */

.periodo-emprestimo {
    padding: 13px;
    background: #F8F7FA;
    border-radius: 11px;
    margin-top: 16px;
    margin-bottom: 14px;
}

.periodo-cabecalho {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    color: #090D28;
    font-size: 11px;
    font-weight: 600;
}

.periodo-cabecalho i {
    color: #E25C3C;
    margin-right: 4px;
}

.badge-periodo {
    background: #D1FAE5;
    color: #047857;
    border-radius: 20px;
    padding: 5px 9px;
    font-size: 10px;
    font-weight: 700;
}

.periodo-datas {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    margin-top: 17px;
}

.periodo-datas div {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.periodo-datas small {
    color: #777995;
    font-size: 10px;
}

.periodo-datas strong {
    color: #090D28;
    font-size: 11px;
}

.periodo-datas > i {
    color: #E25C3C;
    font-size: 15px;
}

.aviso-agendamento {
    display: flex;
    gap: 9px;
    align-items: flex-start;
    padding: 11px;
    background: #FFF7ED;
    color: #9A5B16;
    border-radius: 9px;
    font-size: 10px;
    line-height: 1.6;
    margin-bottom: 15px;
}

.aviso-agendamento i {
    font-size: 14px;
    flex-shrink: 0;
}

.btn-confirmar-reserva {
    width: 100%;
    padding: 11px;
    border: none;
    border-radius: 9px;
    background: #E25C3C;
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.btn-confirmar-reserva:hover {
    background: #C9472A;
    transform: translateY(-1px);
}

.btn-confirmar-reserva i {
    margin-right: 5px;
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
   IDENTIFICAÇÃO DO LIVRO
============================================================ */

.livro-identificacao {
    margin-top: 15px;
    max-width: 800px;
}

.categoria-livro {
    display: inline-block;

    padding: 4px 11px;

    border-radius: 20px;

    background: #F7DED7;
    color: #D94820;

    font-size: 12px;
    font-weight: 500;

    margin-bottom: 9px;
}

.titulo-livro {
    color: #090D28;

    font-size: 27px;
    font-weight: 750;

    line-height: 1.3;

    margin-bottom: 8px;

    overflow-wrap: anywhere;
}

.autor-livro {
    color: #777995;

    font-size: 15px;
    font-weight: 400;

    margin-bottom: 19px;
}


/* ============================================================
   AVALIAÇÃO
============================================================ */

.avaliacao-livro {
    display: flex;
    align-items: center;
    gap: 10px;

    flex-wrap: wrap;

    margin-bottom: 20px;
}

.estrelas-livro {
    display: flex;
    align-items: center;
    gap: 4px;

    color: #FFB000;
    font-size: 16px;
}

.nota-livro {
    font-size: 15px;
    color: #090D28;
}

.avaliacao-descricao {
    font-size: 12px;
    color: #777995;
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

    .reserva-section {
        width: 100%;
        max-width: 100%;
    }

    .titulo-livro {
        font-size: 23px;
    }

    .autor-livro {
        font-size: 14px;
    }

    .informacoes-section {
        padding-left: 5px;
        margin-bottom: 34px;
    }

    .informacao-item {
        font-size: 12px;
    }

    .painel-agendamento {
        padding: 14px;
    }

    .periodo-datas strong {
        font-size: 10px;
    }

}

</style>


{{-- ============================================================
     JAVASCRIPT - CÁLCULO DO PERÍODO DE 7 DIAS
============================================================ --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const campoData = document.getElementById('data_reserva');

    const dataRetirada = document.getElementById(
        'dataRetiradaPreview'
    );

    const dataDevolucao = document.getElementById(
        'dataDevolucaoPreview'
    );

    if (!campoData || !dataRetirada || !dataDevolucao) {
        return;
    }

    /**
     * Atualizar previsão de retirada e devolução.
     */
    function atualizarPeriodo() {

        const valor = campoData.value;

        if (!valor) {
            dataRetirada.textContent = 'Selecione uma data';
            dataDevolucao.textContent = 'Selecione uma data';
            return;
        }

        // Separar ano, mês e dia para evitar problemas de fuso horário.
        const partes = valor.split('-').map(Number);

        const retirada = new Date(
            partes[0],
            partes[1] - 1,
            partes[2]
        );

        // Acrescentar sete dias corridos.
        const devolucao = new Date(retirada);

        devolucao.setDate(devolucao.getDate() + 7);

        // Formatar datas no padrão brasileiro.
        const formatarData = function (data) {

            return new Intl.DateTimeFormat('pt-BR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            }).format(data);

        };

        dataRetirada.textContent = formatarData(retirada);

        dataDevolucao.textContent = formatarData(devolucao);
    }

    // Atualizar quando o usuário escolher uma data.
    campoData.addEventListener('change', atualizarPeriodo);

    // Recuperar a data anterior caso a validação retorne com erro.
    atualizarPeriodo();

});
</script>

@endsection
