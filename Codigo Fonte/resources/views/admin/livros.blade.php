
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BIBLIO-TEK | Gerenciar Livros</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    {{-- Tailwind sem reset para preservar Bootstrap --}}
    <script>
        tailwind = {
            config: {
                corePlugins: {
                    preflight: false
                }
            }
        };
    </script>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


{{-- ============================================================
     STATUS AUTOMÁTICO DOS LIVROS
============================================================ --}}

@php

    /*
    |--------------------------------------------------------------------------
    | 1. IDENTIFICAR RESERVAS ATIVAS
    |--------------------------------------------------------------------------
    |
    | Uma reserva continua ativa enquanto não estiver cancelada,
    | recusada, finalizada, emprestada ou devolvida.
    |
    */

    $statusFinalizadosReserva = [
        'cancelada',
        'cancelado',
        'recusada',
        'recusado',
        'concluida',
        'concluido',
        'finalizada',
        'finalizado',
        'atendida',
        'atendido',
        'emprestada',
        'emprestado',
        'devolvida',
        'devolvido',
        'encerrada',
        'encerrado',
        'expirada',
        'expirado',
    ];

    $reservasAtivasPorLivro = \App\Models\Reserva::query()
        ->get([
            'id_livro',
            'status_reserva'
        ])
        ->filter(function ($reserva) use ($statusFinalizadosReserva) {

            $status = \Illuminate\Support\Str::lower(
                trim(
                    \Illuminate\Support\Str::ascii(
                        (string) $reserva->status_reserva
                    )
                )
            );

            return !in_array(
                $status,
                $statusFinalizadosReserva,
                true
            );

        })
        ->pluck('id_livro')
        ->unique()
        ->flip();


    /*
    |--------------------------------------------------------------------------
    | 2. IDENTIFICAR EMPRÉSTIMOS ATIVOS
    |--------------------------------------------------------------------------
    |
    | O livro permanece emprestado enquanto não existir uma data
    | de devolução efetiva e o status não indicar finalização.
    |
    */

    $statusFinalizadosEmprestimo = [
        'devolvido',
        'devolvida',
        'cancelado',
        'cancelada',
        'encerrado',
        'encerrada',
        'finalizado',
        'finalizada',
    ];

    $emprestimosAtivosPorLivro = \App\Models\Emprestimo::query()
        ->get([
            'id_livro',
            'data_devolucao',
            'status_emprestimo'
        ])
        ->filter(function ($emprestimo) use ($statusFinalizadosEmprestimo) {

            $status = \Illuminate\Support\Str::lower(
                trim(
                    \Illuminate\Support\Str::ascii(
                        (string) $emprestimo->status_emprestimo
                    )
                )
            );

            $naoFoiDevolvido = empty(
                $emprestimo->data_devolucao
            );

            $naoFoiFinalizado = !in_array(
                $status,
                $statusFinalizadosEmprestimo,
                true
            );

            return $naoFoiDevolvido && $naoFoiFinalizado;

        })
        ->pluck('id_livro')
        ->unique()
        ->flip();


@endphp


<body class="bg-slate-50 font-sans antialiased">

<div class="flex min-h-screen bg-slate-50">


    {{-- SIDEBAR --}}
    @include('admin.sidebar')


    {{-- CONTEÚDO PRINCIPAL --}}
    <main class="flex-1 flex flex-col min-w-0">


        {{-- CABEÇALHO --}}
        <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between">

            <span class="font-semibold text-slate-800 text-sm">

                BIBLIO-TEK Digital Library System

            </span>


            <div class="flex items-center gap-4">

                <span class="px-4 py-1.5 bg-orange-600 text-white text-sm font-medium rounded-full">

                    Administrador

                </span>


                {{-- LOGOUT --}}
                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit"
                            class="text-sm text-slate-600 hover:text-red-600 font-medium transition-colors">

                        <i class="bi bi-box-arrow-right mr-1"></i>

                        Sair

                    </button>

                </form>

            </div>

        </header>



        {{-- CONTAINER --}}
        <div class="p-8 max-w-7xl w-full mx-auto space-y-6">


            {{-- MENSAGEM DE SUCESSO --}}
            @if(session('success'))

                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm flex items-center justify-between">

                    <div class="flex items-center gap-2">

                        <i class="bi bi-check-circle-fill"></i>

                        <span>{{ session('success') }}</span>

                    </div>

                    <button type="button"
                            onclick="this.parentElement.remove()"
                            class="text-emerald-500">

                        <i class="bi bi-x-lg"></i>

                    </button>

                </div>

            @endif



            {{-- ERROS DE VALIDAÇÃO --}}
            @if($errors->any())

                <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-sm">

                    <strong>Verifique os seguintes campos:</strong>

                    <ul class="list-disc pl-5 mt-2">

                        @foreach($errors->all() as $erro)

                            <li>{{ $erro }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif



            {{-- TÍTULO E BOTÃO --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>

                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">

                        Gerenciar Livros

                    </h1>

                    <p class="text-sm text-slate-500 mt-1">

                        {{ $totalLivros ?? $livros->total() }} livros cadastrados

                    </p>

                </div>


                <button type="button"
                        onclick="openCreateModal()"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-2xl shadow-lg transition-all">

                    <i class="bi bi-plus-lg"></i>

                    Adicionar Livro

                </button>

            </div>



            {{-- CARD PRINCIPAL --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">


                {{-- BUSCA E FILTROS --}}
                <div class="p-4 border-b border-slate-100">

                    <form method="GET"
                          action="{{ route('admin.livros') }}"
                          class="flex flex-col lg:flex-row gap-3">


                        {{-- PESQUISA --}}
                        <div class="w-full lg:max-w-md">

                            <div class="relative flex items-center">

                                <i class="bi bi-search absolute left-4 text-slate-400 text-sm"></i>

                                <input
                                    type="search"
                                    name="search"
                                    value="{{ $search ?? '' }}"
                                    placeholder="Buscar por título, autor ou categoria..."
                                    class="w-full bg-slate-100 text-sm text-slate-700 pl-10 pr-4 py-2.5 rounded-full border border-transparent focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500/20 transition-all"
                                >

                            </div>

                        </div>



                        {{-- FILTRO DE STATUS --}}
                        <div class="w-full lg:w-44">

                            <select
                                name="status"
                                onchange="this.form.submit()"
                                class="w-full bg-slate-100 text-sm text-slate-600 px-4 py-2.5 rounded-full border border-transparent focus:border-orange-500 focus:outline-none">

                                <option value="">
                                    Todos os status
                                </option>

                                <option value="Disponível"
                                    {{ ($status ?? '') === 'Disponível' ? 'selected' : '' }}>

                                    Disponível

                                </option>

                                <option value="Reservado"
                                    {{ ($status ?? '') === 'Reservado' ? 'selected' : '' }}>

                                    Reservado

                                </option>

                                <option value="Emprestado"
                                    {{ ($status ?? '') === 'Emprestado' ? 'selected' : '' }}>

                                    Emprestado

                                </option>

                            </select>

                        </div>



                        {{-- LIMPAR FILTROS --}}
                        @if(request()->hasAny(['search', 'status']))

                            <a href="{{ route('admin.livros') }}"
                               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full border border-slate-200 text-sm text-slate-500 hover:bg-slate-50">

                                <i class="bi bi-x-lg"></i>

                                Limpar

                            </a>

                        @endif

                    </form>

                </div>



                {{-- TABELA --}}
                <div class="overflow-x-auto w-full">

                    <table class="w-full text-left border-collapse">

                        <thead>

                            <tr class="border-b border-slate-100 text-xs font-semibold text-slate-400 uppercase tracking-wider bg-slate-50">

                                <th class="py-4 px-6">Capa</th>

                                <th class="py-4 px-6">Título</th>

                                <th class="py-4 px-6">Autor</th>

                                <th class="py-4 px-6">Categoria</th>

                                <th class="py-4 px-6">Avaliação</th>

                                <th class="py-4 px-6">Status</th>

                                <th class="py-4 px-6 text-right">Ações</th>

                            </tr>

                        </thead>



                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">


                            @forelse($livros as $livro)

                                @php

                                    /*
                                    |--------------------------------------------------------------------------
                                    | AUTOR
                                    |--------------------------------------------------------------------------
                                    */

                                    $autorExibicao = trim(
                                        (string) $livro->autor_livro
                                    );

                                    if (in_array(strtolower($autorExibicao), [
                                        '[author not identified]',
                                        'desconhecido',
                                        'autor não informado'
                                    ], true)) {

                                        $autorExibicao = 'Autor não informado';

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | IDENTIFICAR RESERVAS E EMPRÉSTIMOS
                                    |--------------------------------------------------------------------------
                                    */

                                    $idLivro = $livro->id_livro;

                                    $estaEmprestado = $emprestimosAtivosPorLivro
                                        ->has($idLivro);

                                    $estaReservado = $reservasAtivasPorLivro
                                        ->has($idLivro);


                                    /*
                                    |--------------------------------------------------------------------------
                                    | DEFINIR STATUS VISUAL
                                    |--------------------------------------------------------------------------
                                    |
                                    | Prioridade:
                                    | 1. Emprestado
                                    | 2. Reservado
                                    | 3. Disponível
                                    |
                                    */

                                    $statusBanco = trim(
                                        (string) $livro->status_livro
                                    );

                                    $statusBancoNormalizado = \Illuminate\Support\Str::lower(
                                        trim(
                                            \Illuminate\Support\Str::ascii($statusBanco)
                                        )
                                    );


                                    if ($estaEmprestado) {

                                        $statusExibicao = 'Emprestado';

                                    } elseif ($estaReservado) {

                                        $statusExibicao = 'Reservado';

                                    } elseif (in_array(
                                        $statusBancoNormalizado,
                                        ['emprestado', 'reservado'],
                                        true
                                    )) {

                                        $statusExibicao = 'Disponível';

                                    } else {

                                        $statusExibicao = $statusBanco ?: 'Disponível';

                                    }

                                @endphp



                                <tr class="hover:bg-slate-50 transition-colors">


                                    {{-- CAPA --}}
                                    <td class="py-4 px-6">

                                        <div class="w-10 h-14 bg-slate-200 rounded-lg overflow-hidden shadow-sm flex items-center justify-center text-slate-400">

                                            @if($livro->capa_livro)

                                                <img
                                                    src="{{ asset('storage/' . $livro->capa_livro) }}"
                                                    alt="Capa de {{ $livro->titulo_livro }}"
                                                    class="w-full h-full object-cover"
                                                    loading="lazy"
                                                >

                                            @else

                                                <i class="bi bi-book"></i>

                                            @endif

                                        </div>

                                    </td>



                                    {{-- TÍTULO --}}
                                    <td class="py-4 px-6 font-semibold text-slate-900">

                                        {{ $livro->titulo_livro }}

                                    </td>



                                    {{-- AUTOR --}}
                                    <td class="py-4 px-6 text-slate-600">

                                        {{ $autorExibicao }}

                                    </td>



                                    {{-- CATEGORIA --}}
                                    <td class="py-4 px-6">

                                        <span class="inline-block px-2.5 py-1 text-xs font-medium bg-slate-100 text-slate-600 rounded-lg">

                                            {{ $livro->categoria_livro ?? 'Geral' }}

                                        </span>

                                    </td>



                                    {{-- AVALIAÇÃO --}}
                                    <td class="py-4 px-6 text-slate-600">

                                        ⭐ {{ number_format((float) $livro->avaliacao_livro, 1, '.', '') }}

                                    </td>



                                    {{-- =================================================
                                         STATUS AUTOMÁTICO
                                    ================================================== --}}

                                    <td class="py-4 px-6">


                                        {{-- EMPRESTADO --}}

                                        @if($statusExibicao === 'Emprestado')

                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">

                                                <i class="bi bi-book-half mr-1"></i>

                                                Emprestado

                                            </span>


                                        {{-- RESERVADO --}}

                                        @elseif($statusExibicao === 'Reservado')

                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">

                                                <i class="bi bi-calendar-check mr-1"></i>

                                                Reservado

                                            </span>


                                        {{-- DISPONÍVEL --}}

                                        @elseif($statusExibicao === 'Disponível')

                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">

                                                <i class="bi bi-check-circle mr-1"></i>

                                                Disponível

                                            </span>


                                        {{-- OUTROS STATUS CADASTRADOS --}}

                                        @else

                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">

                                                {{ $statusExibicao }}

                                            </span>

                                        @endif

                                    </td>



                                    {{-- AÇÕES --}}
                                    <td class="py-4 px-6 text-right whitespace-nowrap">


                                        {{-- EDITAR --}}
                                        <button
                                            type="button"
                                            class="js-edit-livro p-2 text-slate-400 hover:text-orange-600 transition-colors"
                                            title="Editar"
                                            data-id="{{ $livro->id_livro }}"
                                            data-titulo="{{ $livro->titulo_livro }}"
                                            data-autor="{{ $livro->autor_livro }}"
                                            data-categoria="{{ $livro->categoria_livro }}"
                                            data-descricao="{{ $livro->descricao_livro ?? '' }}"
                                            data-avaliacao="{{ $livro->avaliacao_livro ?? 0 }}"
                                            data-status="{{ $livro->status_livro }}"
                                        >

                                            <i class="bi bi-pencil"></i>

                                        </button>



                                        {{-- EXCLUIR --}}
                                        <form
                                            action="{{ route('admin.livros.destroy', $livro->id_livro) }}"
                                            method="POST"
                                            class="inline js-delete-livro"
                                            data-titulo="{{ $livro->titulo_livro }}"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="p-2 text-slate-400 hover:text-red-600 transition-colors"
                                                title="Excluir"
                                            >

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td colspan="7" class="py-12 text-center text-slate-400">

                                        <i class="bi bi-book text-4xl block mb-3 opacity-40"></i>

                                        <p class="text-sm">
                                            Nenhum livro encontrado.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>



                {{-- PAGINAÇÃO --}}
                <div class="py-4 px-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-slate-500 bg-slate-50">

                    <div>

                        Mostrando {{ $livros->firstItem() ?? 0 }}
                        até {{ $livros->lastItem() ?? 0 }}
                        de {{ $livros->total() }} livros

                    </div>

                    <div>

                        {{ $livros->links() }}

                    </div>

                </div>

            </div>

        </div>

    </main>

</div>



{{-- ============================================================
     MODAL DE CADASTRO E EDIÇÃO
============================================================ --}}

<div
    id="livroModal"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalTitle"
>

    <div class="bg-white rounded-2xl p-6 w-full max-w-lg shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">


        {{-- CABEÇALHO DO MODAL --}}
        <div class="flex justify-between items-center border-b border-slate-200 pb-3">

            <h3 id="modalTitle" class="text-lg font-bold text-slate-900">
                Adicionar Livro
            </h3>

            <button
                type="button"
                onclick="closeLivroModal()"
                class="text-slate-400 hover:text-slate-600"
            >

                <i class="bi bi-x-lg"></i>

            </button>

        </div>



        {{-- FORMULÁRIO --}}
        <form
            id="livroForm"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-4"
        >

            @csrf

            <input type="hidden" name="_method" id="formMethod" value="POST">

            <input type="hidden" name="capa_livro_url" id="capa_livro_url">



            {{-- TÍTULO E BUSCA API --}}
            <div>

                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">
                    Título do Livro
                </label>

                <div class="flex gap-2">

                    <input
                        type="text"
                        name="titulo_livro"
                        id="titulo_livro"
                        required
                        maxlength="255"
                        class="w-full px-4 py-2 bg-slate-100 rounded-xl text-sm border-none focus:ring-2 focus:ring-orange-500"
                    >

                    <button
                        type="button"
                        id="btnBuscarApi"
                        onclick="buscarDadosLivroApi()"
                        class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-medium whitespace-nowrap"
                    >

                        <i class="bi bi-magic"></i>

                        Buscar API

                    </button>

                </div>

                <span id="apiLoading" class="text-xs text-orange-600 mt-1 hidden">

                    Consultando Google Books...

                </span>

            </div>



            {{-- RESULTADOS DA API --}}
            <div
                id="apiPreviewCard"
                class="hidden p-4 bg-orange-50 border border-orange-200 rounded-2xl space-y-3 max-h-64 overflow-y-auto"
            >

                <div class="flex items-center justify-between border-b border-orange-200 pb-2">

                    <span class="text-xs font-bold text-orange-800 uppercase">
                        Selecione o livro correto:
                    </span>

                    <span id="totalOpcoes" class="text-xs text-slate-500"></span>

                </div>

                <div id="listaOpcoesLivros" class="space-y-2"></div>

            </div>



            {{-- AUTOR --}}
            <div>

                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">
                    Autor
                </label>

                <input
                    type="text"
                    name="autor_livro"
                    id="autor_livro"
                    required
                    maxlength="255"
                    class="w-full px-4 py-2 bg-slate-100 rounded-xl text-sm border-none focus:ring-2 focus:ring-orange-500"
                >

            </div>



            {{-- CATEGORIA --}}
            <div>

                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">
                    Categoria
                </label>

                <input
                    type="text"
                    name="categoria_livro"
                    id="categoria_livro"
                    required
                    maxlength="100"
                    class="w-full px-4 py-2 bg-slate-100 rounded-xl text-sm border-none focus:ring-2 focus:ring-orange-500"
                >

            </div>



            {{-- CAPA --}}
            <div>

                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">
                    Capa do Livro
                </label>

                <input
                    type="file"
                    name="capa_livro"
                    id="capa_livro"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full px-4 py-2 bg-slate-100 rounded-xl text-sm border-none focus:ring-2 focus:ring-orange-500"
                >

                <p class="text-xs text-slate-400 mt-1">
                    Você pode enviar uma imagem ou utilizar a capa encontrada na API.
                </p>

            </div>



            {{-- AVALIAÇÃO --}}
            <div>

                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">
                    Avaliação (0 a 5)
                </label>

                <input
                    type="number"
                    step="0.1"
                    min="0"
                    max="5"
                    name="avaliacao_livro"
                    id="avaliacao_livro"
                    class="w-full px-4 py-2 bg-slate-100 rounded-xl text-sm border-none focus:ring-2 focus:ring-orange-500"
                    placeholder="Ex: 4.5"
                >

            </div>



            {{-- STATUS --}}
            <div>

                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">
                    Status
                </label>

                <select
                    name="status_livro"
                    id="status_livro"
                    class="w-full px-4 py-2 bg-slate-100 rounded-xl text-sm border-none focus:ring-2 focus:ring-orange-500"
                >

                    <option value="Disponível">Disponível</option>

                    <option value="Emprestado">Emprestado</option>

                </select>

                <p class="text-xs text-slate-400 mt-1">

                    O status Reservado é determinado automaticamente pelas solicitações de reserva.

                </p>

            </div>



            {{-- DESCRIÇÃO --}}
            <div>

                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">
                    Descrição
                </label>

                <textarea
                    name="descricao_livro"
                    id="descricao_livro"
                    rows="3"
                    class="w-full px-4 py-2 bg-slate-100 rounded-xl text-sm border-none focus:ring-2 focus:ring-orange-500"
                ></textarea>

            </div>



            {{-- BOTÕES --}}
            <div class="flex justify-end gap-2 pt-4">

                <button
                    type="button"
                    onclick="closeLivroModal()"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-medium"
                >

                    Cancelar

                </button>

                <button
                    type="submit"
                    class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-xl text-sm font-medium shadow-md"
                >

                    <i class="bi bi-check-lg"></i>

                    Salvar

                </button>

            </div>

        </form>

    </div>

</div>



{{-- ============================================================
     JAVASCRIPT
============================================================ --}}

<script>

    let listaDadosTemp = [];

    const modal = document.getElementById('livroModal');

    const form = document.getElementById('livroForm');

    const buscarApiUrl = @json(route('admin.livros.buscar-api'));

    const storeUrl = @json(route('admin.livros.store'));

    const updateUrlTemplate = @json(
        route('admin.livros.update', ['id' => '__ID__'])
    );


    // ========================================================
    // ABRIR MODAL DE CADASTRO
    // ========================================================

    function openCreateModal() {

        form.reset();

        document.getElementById('modalTitle').textContent =
            'Adicionar Livro';

        form.action = storeUrl;

        document.getElementById('formMethod').value = 'POST';

        document.getElementById('status_livro').value =
            'Disponível';

        document.getElementById('capa_livro_url').value = '';

        limparResultadosApi();

        modal.classList.remove('hidden');

    }


    // ========================================================
    // ABRIR MODAL DE EDIÇÃO
    // ========================================================

    function openEditModal(livro) {

        form.reset();

        document.getElementById('modalTitle').textContent =
            'Editar Livro';

        form.action = updateUrlTemplate.replace(
            '__ID__',
            encodeURIComponent(livro.id)
        );

        document.getElementById('formMethod').value = 'PUT';

        document.getElementById('titulo_livro').value =
            livro.titulo || '';

        document.getElementById('autor_livro').value =
            livro.autor || '';

        document.getElementById('categoria_livro').value =
            livro.categoria || '';

        document.getElementById('descricao_livro').value =
            livro.descricao || '';

        document.getElementById('avaliacao_livro').value =
            livro.avaliacao || 0;

        document.getElementById('status_livro').value =
            livro.status || 'Disponível';

        document.getElementById('capa_livro_url').value = '';

        limparResultadosApi();

        modal.classList.remove('hidden');

    }



    // ========================================================
    // EVENTO DOS BOTÕES DE EDIÇÃO
    // ========================================================

    document.querySelectorAll('.js-edit-livro').forEach(button => {

        button.addEventListener('click', () => {

            openEditModal({

                id: button.dataset.id,

                titulo: button.dataset.titulo,

                autor: button.dataset.autor,

                categoria: button.dataset.categoria,

                descricao: button.dataset.descricao,

                avaliacao: button.dataset.avaliacao,

                status: button.dataset.status

            });

        });

    });



    // ========================================================
    // CONFIRMAR EXCLUSÃO
    // ========================================================

    document.querySelectorAll('.js-delete-livro').forEach(formExcluir => {

        formExcluir.addEventListener('submit', event => {

            const titulo = formExcluir.dataset.titulo;

            const confirmado = confirm(
                `Deseja realmente excluir o livro "${titulo}"?`
            );

            if (!confirmado) {
                event.preventDefault();
            }

        });

    });



    // ========================================================
    // FECHAR MODAL
    // ========================================================

    function closeLivroModal() {

        modal.classList.add('hidden');

    }


    modal.addEventListener('click', event => {

        if (event.target === modal) {
            closeLivroModal();
        }

    });


    document.addEventListener('keydown', event => {

        if (event.key === 'Escape') {
            closeLivroModal();
        }

    });



    // ========================================================
    // LIMPAR RESULTADOS DA API
    // ========================================================

    function limparResultadosApi() {

        listaDadosTemp = [];

        document.getElementById('apiPreviewCard')
            .classList.add('hidden');

        document.getElementById('listaOpcoesLivros')
            .replaceChildren();

        document.getElementById('totalOpcoes').textContent = '';

    }



    // ========================================================
    // BUSCAR LIVRO NA API GOOGLE BOOKS
    // ========================================================

    async function buscarDadosLivroApi() {

        const tituloInput =
            document.getElementById('titulo_livro');

        const titulo = tituloInput.value.trim();

        const loading =
            document.getElementById('apiLoading');

        const botao =
            document.getElementById('btnBuscarApi');

        const preview =
            document.getElementById('apiPreviewCard');

        const container =
            document.getElementById('listaOpcoesLivros');


        if (!titulo) {

            alert('Digite o título do livro primeiro.');

            tituloInput.focus();

            return;

        }


        loading.classList.remove('hidden');

        botao.disabled = true;

        botao.classList.add('opacity-50');

        preview.classList.add('hidden');

        container.replaceChildren();


        try {

            const url = new URL(
                buscarApiUrl,
                window.location.origin
            );

            url.searchParams.set('titulo', titulo);


            const response = await fetch(url, {

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }

            });


            const dados = await response.json();


            if (!response.ok) {

                throw new Error(
                    dados.error || 'Não foi possível encontrar o livro.'
                );

            }


            const resultados = Array.isArray(dados)
                ? dados
                : (dados && dados.titulo_livro ? [dados] : []);


            if (resultados.length === 0) {

                throw new Error('Nenhum livro encontrado.');

            }


            listaDadosTemp = resultados.map(livro => ({

                ...livro,

                capa_livro_url:
                    livro.capa_livro_url ||
                    livro.capa_url ||
                    ''

            }));


            document.getElementById('totalOpcoes').textContent =
                `${listaDadosTemp.length} encontrado(s)`;


            listaDadosTemp.forEach((livro, index) => {

                const item = document.createElement('div');

                item.className =
                    'flex items-center justify-between gap-3 p-3 bg-white rounded-xl border border-orange-100 shadow-sm';


                const esquerda = document.createElement('div');

                esquerda.className =
                    'flex items-center gap-3 min-w-0';


                // IMAGEM DA CAPA

                if (livro.capa_livro_url) {

                    const imagem = document.createElement('img');

                    imagem.src = livro.capa_livro_url;

                    imagem.alt = 'Capa de ' + (
                        livro.titulo_livro || 'livro'
                    );

                    imagem.className =
                        'w-10 h-14 object-cover rounded-lg bg-slate-100 flex-shrink-0';

                    imagem.onerror = function () {
                        this.style.display = 'none';
                    };

                    esquerda.appendChild(imagem);

                } else {

                    const icone = document.createElement('div');

                    icone.className =
                        'w-10 h-14 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400';

                    icone.innerHTML = '<i class="bi bi-book"></i>';

                    esquerda.appendChild(icone);

                }



                // INFORMAÇÕES DO LIVRO

                const informacoes = document.createElement('div');

                informacoes.className = 'min-w-0';


                const nome = document.createElement('h5');

                nome.className =
                    'text-xs font-bold text-slate-900 truncate';

                nome.textContent =
                    livro.titulo_livro || 'Título não informado';


                const autor = document.createElement('p');

                autor.className =
                    'text-xs text-slate-500 truncate';

                autor.textContent =
                    'Autor: ' + (
                        livro.autor_livro || 'Autor não informado'
                    );


                const avaliacao = document.createElement('p');

                avaliacao.className =
                    'text-xs text-slate-500';

                avaliacao.textContent =
                    'Avaliação: ' + (
                        livro.avaliacao_livro ?? 0
                    );


                informacoes.appendChild(nome);

                informacoes.appendChild(autor);

                informacoes.appendChild(avaliacao);

                esquerda.appendChild(informacoes);



                // BOTÃO SELECIONAR

                const botaoSelecionar =
                    document.createElement('button');

                botaoSelecionar.type = 'button';

                botaoSelecionar.className =
                    'px-3 py-1.5 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg whitespace-nowrap';

                botaoSelecionar.textContent = 'Selecionar';

                botaoSelecionar.addEventListener('click', () => {

                    selecionarLivro(index);

                });


                item.appendChild(esquerda);

                item.appendChild(botaoSelecionar);

                container.appendChild(item);

            });


            preview.classList.remove('hidden');

        } catch (error) {

            console.error('Erro na busca:', error);

            alert(
                error.message || 'Erro ao consultar Google Books.'
            );

        } finally {

            loading.classList.add('hidden');

            botao.disabled = false;

            botao.classList.remove('opacity-50');

        }

    }



    // ========================================================
    // SELECIONAR LIVRO ENCONTRADO NA API
    // ========================================================

    function selecionarLivro(index) {

        const livro = listaDadosTemp[index];

        if (!livro) {
            return;
        }


        document.getElementById('titulo_livro').value =
            livro.titulo_livro || '';

        document.getElementById('autor_livro').value =
            livro.autor_livro || 'Autor não informado';

        document.getElementById('categoria_livro').value =
            livro.categoria_livro || 'Geral';

        document.getElementById('descricao_livro').value =
            livro.descricao_livro || '';

        document.getElementById('avaliacao_livro').value =
            livro.avaliacao_livro ?? 0;


        document.getElementById('capa_livro_url').value =
            livro.capa_livro_url || '';


        document.getElementById('apiPreviewCard')
            .classList.add('hidden');


        alert(
            'Livro selecionado! As informações foram preenchidas. A capa será baixada ao salvar.'
        );

    }

</script>


</body>
</html>
