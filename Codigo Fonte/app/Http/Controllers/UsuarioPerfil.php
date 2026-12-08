<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UsuarioPerfil extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. IDENTIFICAR O USUÁRIO CONECTADO
    |--------------------------------------------------------------------------
    */

    private function obterIdUsuario(): ?int
    {
        $usuarioSessao = session('usuario');

        $idSessao = is_numeric($usuarioSessao)
            ? $usuarioSessao
            : data_get(
                $usuarioSessao,
                'id_usuario',
                data_get($usuarioSessao, 'id')
            );

        $possiveisIds = [
            session('id_usuario'),
            session('usuario_id'),
            $idSessao,
            Auth::id(),
        ];

        foreach ($possiveisIds as $id) {
            if (is_numeric($id) && (int) $id > 0) {
                return (int) $id;
            }
        }

        return null;
    }


    /*
    |--------------------------------------------------------------------------
    | 2. BUSCAR USUÁRIO ATUAL
    |--------------------------------------------------------------------------
    */

    private function usuarioAtual(): ?Usuario
    {
        $idUsuario = $this->obterIdUsuario();

        if (!$idUsuario) {
            return null;
        }

        return Usuario::where('id_usuario', $idUsuario)->first();
    }


    /*
    |--------------------------------------------------------------------------
    | 3. LOCALIZAR UMA COLUNA EXISTENTE
    |--------------------------------------------------------------------------
    */

    private function primeiraColunaExistente(
        string $tabela,
        array $colunas
    ): ?string {

        if (!Schema::hasTable($tabela)) {
            return null;
        }

        $colunasExistentes = Schema::getColumnListing($tabela);

        foreach ($colunas as $coluna) {
            if (in_array($coluna, $colunasExistentes, true)) {
                return $coluna;
            }
        }

        return null;
    }


    /*
    |--------------------------------------------------------------------------
    | 4. CONTAR REGISTROS DO USUÁRIO
    |--------------------------------------------------------------------------
    */

    private function contarRegistrosDoUsuario(
        string $tabela,
        int $idUsuario
    ): int {

        if (!Schema::hasTable($tabela)) {
            return 0;
        }

        $colunaUsuario = $this->primeiraColunaExistente(
            $tabela,
            [
                'id_usuario',
                'usuario_id',
                'id_usuario_solicitante',
            ]
        );

        if (!$colunaUsuario) {
            return 0;
        }

        return DB::table($tabela)
            ->where($colunaUsuario, $idUsuario)
            ->count();
    }


    /*
    |--------------------------------------------------------------------------
    | 5. BUSCAR LIVROS FAVORITADOS
    |--------------------------------------------------------------------------
    */

    private function buscarUltimosFavoritos(
        int $idUsuario,
        ?int $limite = 3
    ) {

        if (
            !Schema::hasTable('favoritos') ||
            !Schema::hasTable('livros')
        ) {
            return collect();
        }

        $colunaUsuario = $this->primeiraColunaExistente(
            'favoritos',
            ['id_usuario', 'usuario_id']
        );

        $colunaLivroFavorito = $this->primeiraColunaExistente(
            'favoritos',
            ['id_livro', 'livro_id']
        );

        $chaveLivro = $this->primeiraColunaExistente(
            'livros',
            ['id_livro', 'id']
        );

        if (!$colunaUsuario || !$colunaLivroFavorito || !$chaveLivro) {
            return collect();
        }

        $query = DB::table('favoritos as f')
            ->join(
                'livros as l',
                'f.' . $colunaLivroFavorito,
                '=',
                'l.' . $chaveLivro
            )
            ->where('f.' . $colunaUsuario, $idUsuario)
            ->select('l.' . $chaveLivro . ' as id_livro');


        // Título do livro.

        $colunaTitulo = $this->primeiraColunaExistente(
            'livros',
            ['titulo_livro', 'titulo']
        );

        if ($colunaTitulo) {
            $query->addSelect(
                'l.' . $colunaTitulo . ' as titulo_livro'
            );
        }


        // Autor.

        $colunaAutor = $this->primeiraColunaExistente(
            'livros',
            ['autor_livro', 'autor']
        );

        if ($colunaAutor) {
            $query->addSelect(
                'l.' . $colunaAutor . ' as autor_livro'
            );
        }


        // Capa.

        $colunaCapa = $this->primeiraColunaExistente(
            'livros',
            ['capa_livro', 'capa']
        );

        if ($colunaCapa) {
            $query->addSelect(
                'l.' . $colunaCapa . ' as capa_livro'
            );
        }


        // Ordenação dos favoritos.

        $colunaData = $this->primeiraColunaExistente(
            'favoritos',
            ['created_at', 'data_favorito', 'data_adicionado']
        );

        $colunaIdFavorito = $this->primeiraColunaExistente(
            'favoritos',
            ['id_favorito', 'id']
        );

        if ($colunaData) {
            $query->orderByDesc('f.' . $colunaData);
        } elseif ($colunaIdFavorito) {
            $query->orderByDesc('f.' . $colunaIdFavorito);
        }

        if ($limite !== null) {
            $query->limit($limite);
        }

        return $query->get();
    }


    /*
    |--------------------------------------------------------------------------
    | 6. BUSCAR HISTÓRICO DE RESERVAS
    |--------------------------------------------------------------------------
    */

    private function buscarUltimasReservas(
        int $idUsuario,
        int $limite = 5
    ) {

        if (!Schema::hasTable('reservas')) {
            return collect();
        }

        $colunaUsuario = $this->primeiraColunaExistente(
            'reservas',
            [
                'id_usuario',
                'usuario_id',
                'id_usuario_solicitante',
            ]
        );

        if (!$colunaUsuario) {
            return collect();
        }

        $query = DB::table('reservas as r')
            ->where('r.' . $colunaUsuario, $idUsuario)
            ->select('r.*');


        // Relacionamento entre reservas e livros.

        $colunaLivroReserva = $this->primeiraColunaExistente(
            'reservas',
            ['id_livro', 'livro_id']
        );

        $chaveLivro = $this->primeiraColunaExistente(
            'livros',
            ['id_livro', 'id']
        );


        if (
            $colunaLivroReserva &&
            $chaveLivro &&
            Schema::hasTable('livros')
        ) {

            $colunaTitulo = $this->primeiraColunaExistente(
                'livros',
                ['titulo_livro', 'titulo']
            );

            if ($colunaTitulo) {

                $query->leftJoin(
                    'livros as l',
                    'r.' . $colunaLivroReserva,
                    '=',
                    'l.' . $chaveLivro
                );

                $query->addSelect(
                    'l.' . $colunaTitulo . ' as titulo_livro'
                );
            }
        }


        // Data da reserva.

        $colunaData = $this->primeiraColunaExistente(
            'reservas',
            [
                'data_reserva',
                'created_at',
                'data_solicitacao',
                'data_criacao',
            ]
        );

        if ($colunaData && $colunaData !== 'data_reserva') {

            $query->addSelect(
                'r.' . $colunaData . ' as data_reserva'
            );
        }


        // Status.

        $colunaStatus = $this->primeiraColunaExistente(
            'reservas',
            [
                'status_reserva',
                'status',
                'situacao_reserva',
            ]
        );

        if ($colunaStatus && $colunaStatus !== 'status_reserva') {

            $query->addSelect(
                'r.' . $colunaStatus . ' as status_reserva'
            );
        }


        // Ordenar pelas reservas mais recentes.

        if ($colunaData) {

            $query->orderByDesc('r.' . $colunaData);

        } else {

            $colunaIdReserva = $this->primeiraColunaExistente(
                'reservas',
                ['id_reserva', 'id']
            );

            if ($colunaIdReserva) {
                $query->orderByDesc('r.' . $colunaIdReserva);
            }
        }

        return $query->limit($limite)->get();
    }


    /*
    |--------------------------------------------------------------------------
    | 7. EXIBIR PERFIL
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $idUsuario = $this->obterIdUsuario();

        if (!$idUsuario) {
            return redirect('/login')
                ->with('error', 'Faça login para acessar seu perfil.');
        }

        $usuario = $this->usuarioAtual();

        if (!$usuario) {
            return redirect('/login')
                ->with('error', 'Usuário não encontrado.');
        }


        // Identificar colunas existentes em usuarios.

        $colunaNome = $this->primeiraColunaExistente(
            'usuarios',
            ['nome_usuario', 'nome']
        );

        $colunaEmail = $this->primeiraColunaExistente(
            'usuarios',
            ['email_usuario', 'email']
        );

        $colunaTurma = $this->primeiraColunaExistente(
            'usuarios',
            ['turma_usuario', 'turma', 'nome_turma']
        );

        $colunaAvatar = $this->primeiraColunaExistente(
            'usuarios',
            [
                'avatar_usuario',
                'foto_usuario',
                'foto_perfil',
                'avatar',
                'imagem_usuario',
            ]
        );


        // Criar uma cópia com os atributos utilizados pelo Blade.

        $usuarioView = clone $usuario;

        $usuarioView->setAttribute(
            'nome_exibicao',
            $colunaNome ? $usuario->{$colunaNome} : 'Usuário'
        );

        $usuarioView->setAttribute(
            'email_exibicao',
            $colunaEmail ? $usuario->{$colunaEmail} : ''
        );

        $usuarioView->setAttribute(
            'turma_exibicao',
            $colunaTurma ? $usuario->{$colunaTurma} : ''
        );

        $usuarioView->setAttribute(
            'avatar_exibicao',
            $colunaAvatar ? $usuario->{$colunaAvatar} : null
        );


        // Estatísticas.

        $totalEmprestimos = $this->contarRegistrosDoUsuario(
            'emprestimos',
            $idUsuario
        );

        $totalFavoritos = $this->contarRegistrosDoUsuario(
            'favoritos',
            $idUsuario
        );

        $totalReservas = $this->contarRegistrosDoUsuario(
            'reservas',
            $idUsuario
        );


        // Listagens.

        $ultimosFavoritos = $this->buscarUltimosFavoritos(
            $idUsuario,
            3
        );

        $ultimasReservas = $this->buscarUltimasReservas(
            $idUsuario,
            5
        );


        return view('usuario.perfil', [
            'usuario' => $usuarioView,

            'totalEmprestimos' => $totalEmprestimos,
            'totalFavoritos' => $totalFavoritos,
            'totalReservas' => $totalReservas,

            'ultimosFavoritos' => $ultimosFavoritos,
            'ultimasReservas' => $ultimasReservas,

            'podeEditarTurma' => (bool) $colunaTurma,
            'podeAlterarAvatar' => (bool) $colunaAvatar,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 8. ATUALIZAR PERFIL
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $usuario = $this->usuarioAtual();

        if (!$usuario) {
            return redirect('/login');
        }


        $colunaNome = $this->primeiraColunaExistente(
            'usuarios',
            ['nome_usuario', 'nome']
        );

        $colunaEmail = $this->primeiraColunaExistente(
            'usuarios',
            ['email_usuario', 'email']
        );

        $colunaTurma = $this->primeiraColunaExistente(
            'usuarios',
            ['turma_usuario', 'turma', 'nome_turma']
        );

        $colunaAvatar = $this->primeiraColunaExistente(
            'usuarios',
            [
                'avatar_usuario',
                'foto_usuario',
                'foto_perfil',
                'avatar',
                'imagem_usuario',
            ]
        );


        if (!$colunaNome || !$colunaEmail) {

            return back()->with(
                'error',
                'Não foram encontradas as colunas de nome e e-mail.'
            );
        }


        // Regras de validação.

        $regras = [

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('usuarios', $colunaEmail)
                    ->ignore($usuario->id_usuario, 'id_usuario'),
            ],

        ];


        if ($colunaTurma) {
            $regras['turma'] = ['nullable', 'string', 'max:100'];
        }

        if ($colunaAvatar) {
            $regras['avatar'] = [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ];
        }


        $dados = $request->validate($regras);


        // Preparar atualização.

        $atualizar = [

            $colunaNome => $dados['name'],

            $colunaEmail => $dados['email'],

        ];


        if ($colunaTurma) {
            $atualizar[$colunaTurma] = $dados['turma'] ?? null;
        }


        // Atualizar foto de perfil.

        if ($colunaAvatar && $request->hasFile('avatar')) {

            $avatarAntigo = $usuario->{$colunaAvatar};

            if (
                $avatarAntigo &&
                !Str::startsWith($avatarAntigo, ['http://', 'https://'])
            ) {
                Storage::disk('public')->delete($avatarAntigo);
            }

            $novoAvatar = $request->file('avatar')
                ->store('avatars', 'public');

            $atualizar[$colunaAvatar] = $novoAvatar;
        }


        // Não presumir que a tabela possui updated_at.

        if (Schema::hasColumn('usuarios', 'updated_at')) {
            $atualizar['updated_at'] = now();
        }


        DB::table('usuarios')
            ->where('id_usuario', $usuario->id_usuario)
            ->update($atualizar);


        return redirect()
            ->route('usuario.perfil')
            ->with('success', 'Perfil atualizado com sucesso!');
    }


    /*
    |--------------------------------------------------------------------------
    | 9. ADICIONAR OU REMOVER FAVORITO
    |--------------------------------------------------------------------------
    */

    public function alternarFavorito(Request $request, $idLivro)
    {
        $usuario = $this->usuarioAtual();

        if (!$usuario) {
            return redirect('/login');
        }

        $idLivro = (int) $idLivro;

        if ($idLivro <= 0) {
            abort(404);
        }


        if (
            !Schema::hasTable('favoritos') ||
            !Schema::hasTable('livros')
        ) {
            return back()->with(
                'error',
                'A tabela de favoritos não está disponível.'
            );
        }


        $colunaUsuario = $this->primeiraColunaExistente(
            'favoritos',
            ['id_usuario', 'usuario_id']
        );

        $colunaLivro = $this->primeiraColunaExistente(
            'favoritos',
            ['id_livro', 'livro_id']
        );

        $chaveLivro = $this->primeiraColunaExistente(
            'livros',
            ['id_livro', 'id']
        );


        if (!$colunaUsuario || !$colunaLivro || !$chaveLivro) {

            return back()->with(
                'error',
                'Não foi possível identificar as colunas de favoritos.'
            );
        }


        $existeLivro = DB::table('livros')
            ->where($chaveLivro, $idLivro)
            ->exists();

        if (!$existeLivro) {
            abort(404);
        }


        $favorito = DB::table('favoritos')
            ->where($colunaUsuario, $usuario->id_usuario)
            ->where($colunaLivro, $idLivro)
            ->exists();


        // Se já é favorito, remover.

        if ($favorito) {

            DB::table('favoritos')
                ->where($colunaUsuario, $usuario->id_usuario)
                ->where($colunaLivro, $idLivro)
                ->delete();

            return back()->with(
                'success',
                'Livro removido dos favoritos.'
            );
        }


        // Se não é favorito, adicionar.

        $dadosFavorito = [

            $colunaUsuario => $usuario->id_usuario,

            $colunaLivro => $idLivro,

        ];

        if (Schema::hasColumn('favoritos', 'created_at')) {
            $dadosFavorito['created_at'] = now();
        }

        if (Schema::hasColumn('favoritos', 'updated_at')) {
            $dadosFavorito['updated_at'] = now();
        }


        DB::table('favoritos')->insertOrIgnore($dadosFavorito);


        return back()->with(
            'success',
            'Livro adicionado aos favoritos!'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 10. COMPATIBILIDADE COM ROTA ANTIGA
    |--------------------------------------------------------------------------
    */

    public function toggle(Request $request, $id)
    {
        return $this->alternarFavorito($request, $id);
    }


    /*
    |--------------------------------------------------------------------------
    | 11. PÁGINA COMPLETA DE FAVORITOS
    |--------------------------------------------------------------------------
    */

    public function favoritos()
    {
        $idUsuario = $this->obterIdUsuario();

        if (!$idUsuario) {
            return redirect('/login');
        }

        $usuario = $this->usuarioAtual();

        if (!$usuario) {
            return redirect('/login');
        }


        $livrosFavoritos = $this->buscarUltimosFavoritos(
            $idUsuario,
            null
        );


        return view('usuario.favoritos', compact(
            'usuario',
            'livrosFavoritos'
        ));
    }
}
