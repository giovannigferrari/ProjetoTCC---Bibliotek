
<?php

use Illuminate\Support\Facades\Route;

// ============================================================
// CONTROLLERS
// ============================================================

// Autenticação
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;

// Página inicial
use App\Http\Controllers\HomeController;

// Área do usuário
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\UsuarioHistorico;
use App\Http\Controllers\UsuarioBiblioteca;
use App\Http\Controllers\UsuarioMensagens;
use App\Http\Controllers\UsuarioPerfil;
use App\Http\Controllers\UsuarioFavoritos;
use App\Http\Controllers\UsuarioReservaLivroController;
use App\Http\Controllers\UsuarioLivrosController;
use App\Http\Controllers\TccController;

// Administração
use App\Http\Controllers\AdminHomeController;
use App\Http\Controllers\AdminEmprestimoController;
use App\Http\Controllers\AdminLivroController;
use App\Http\Controllers\AdminMensagemController;
use App\Http\Controllers\AdminTccController;
use App\Http\Controllers\AdminUsuarioController;


// ============================================================
// 1. AUTENTICAÇÃO
// ============================================================

// Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Processar login
Route::post('/login', [
    LoginController::class,
    'login'
])->name('login.store');

// Cadastro
Route::get('/register', function () {
    return view('auth.register');
})->name('register.form');

// Processar cadastro
Route::post('/register', [
    RegisterController::class,
    'store'
])->name('register.store');

// Logout
Route::post('/logout', [
    LoginController::class,
    'logout'
])->name('logout');


// ============================================================
// 2. PÁGINA INICIAL
// ============================================================

// Página pública
Route::get('/', [
    HomeController::class,
    'index'
])->name('home');

// Atalho para página inicial
Route::get('/home', [
    HomeController::class,
    'index'
])->name('home.alias');


// ============================================================
// 3. ÁREA DO USUÁRIO
// ============================================================

Route::prefix('usuario')->name('usuario.')->group(function () {

    // --------------------------------------------------------
    // DASHBOARD
    // --------------------------------------------------------

    Route::get('/', [
        UsuarioController::class,
        'index'
    ])->name('home');


    // --------------------------------------------------------
    // BIBLIOTECA
    // --------------------------------------------------------

    Route::get('/biblioteca', [
        UsuarioBiblioteca::class,
        'index'
    ])->name('biblioteca');


    // --------------------------------------------------------
    // HISTÓRICO
    // --------------------------------------------------------

    Route::get('/historico', [
        UsuarioHistorico::class,
        'index'
    ])->name('historico');


    // --------------------------------------------------------
    // PERFIL
    // --------------------------------------------------------

    Route::get('/perfil', [
        UsuarioPerfil::class,
        'index'
    ])->name('perfil');

    Route::put('/perfil', [
        UsuarioPerfil::class,
        'update'
    ])->name('perfil.update');


    // --------------------------------------------------------
    // MENSAGENS
    // --------------------------------------------------------

    Route::get('/mensagens', [
        UsuarioMensagens::class,
        'index'
    ])->name('mensagens');


    // --------------------------------------------------------
    // FAVORITOS
    // Utiliza exclusivamente UsuarioFavoritos.
    // --------------------------------------------------------

    Route::get('/favoritos', [
        UsuarioFavoritos::class,
        'index'
    ])->name('favoritos');

    Route::post('/favoritos/{id}', [
        UsuarioFavoritos::class,
        'toggle'
    ])->name('favoritos.toggle');


    // --------------------------------------------------------
    // LIVROS
    // --------------------------------------------------------

    // Detalhes do livro
    Route::get('/livros/{id}', [
        UsuarioReservaLivroController::class,
        'livro'
    ])->name('livros.show');

    // Solicitar reserva
    Route::post('/livros/{id}/reservar', [
        UsuarioReservaLivroController::class,
        'store'
    ])->name('livros.reservar');

    // Verificar disponibilidade
    Route::get('/livros/{id}/disponibilidade', [
        UsuarioReservaLivroController::class,
        'verificarDisponibilidade'
    ])->name('livros.disponibilidade');


    // --------------------------------------------------------
    // RESERVAS
    // --------------------------------------------------------

    // Listar reservas
    Route::get('/reservas', [
        UsuarioReservaLivroController::class,
        'index'
    ])->name('reservas.index');

    // Minhas reservas
    Route::get('/minhas-reservas', [
        UsuarioReservaLivroController::class,
        'minhasReservas'
    ])->name('reservas.minhas');

    // Detalhes da reserva
    Route::get('/reservas/{id}', [
        UsuarioReservaLivroController::class,
        'show'
    ])->name('reservas.show');

    // Cancelar reserva
    Route::patch('/reservas/{id}/cancelar', [
        UsuarioReservaLivroController::class,
        'cancelar'
    ])->name('reservas.cancelar');


    // --------------------------------------------------------
    // TCCs DO USUÁRIO
    // --------------------------------------------------------

    // Listar TCCs
    Route::get('/tccs', [
        TccController::class,
        'index'
    ])->name('tccs');

    // Detalhes do TCC
    Route::get('/tccs/{id}', [
        UsuarioLivrosController::class,
        'tcc'
    ])->name('tccs.show');

    // Download do TCC
    Route::get('/tccs/{id}/download', [
        TccController::class,
        'download'
    ])->name('tccs.download');

});


// ============================================================
// 4. ÁREA ADMINISTRATIVA
// ============================================================

Route::prefix('admin')->name('admin.')->group(function () {

    // --------------------------------------------------------
    // DASHBOARD
    // --------------------------------------------------------

    Route::get('/dashboard', [
        AdminHomeController::class,
        'index'
    ])->name('dashboard');


    // --------------------------------------------------------
    // GERENCIAR LIVROS
    // --------------------------------------------------------

    // Buscar livros pela API
    Route::get('/livros/buscar-api', [
        AdminLivroController::class,
        'buscarApi'
    ])->name('livros.buscar-api');

    // Listar livros
    Route::get('/livros', [
        AdminLivroController::class,
        'index'
    ])->name('livros');

    // Criar livro
    Route::get('/livros/criar', [
        AdminLivroController::class,
        'create'
    ])->name('livros.create');

    // Cadastrar livro
    Route::post('/livros', [
        AdminLivroController::class,
        'store'
    ])->name('livros.store');

    // Editar livro
    Route::get('/livros/{id}/editar', [
        AdminLivroController::class,
        'edit'
    ])->name('livros.edit');

    // Atualizar livro
    Route::match(['put', 'patch'], '/livros/{id}', [
        AdminLivroController::class,
        'update'
    ])->name('livros.update');

    // Excluir livro
    Route::delete('/livros/{id}', [
        AdminLivroController::class,
        'destroy'
    ])->name('livros.destroy');


    // --------------------------------------------------------
    // GERENCIAR USUÁRIOS
    // --------------------------------------------------------

    // Listar usuários
    Route::get('/usuarios', [
        AdminUsuarioController::class,
        'index'
    ])->name('usuarios');

    // Atualizar usuário
    Route::put('/usuarios/{id}', [
        AdminUsuarioController::class,
        'update'
    ])->name('usuarios.update');

    // Alterar status do usuário
    Route::patch('/usuarios/{id}/status', [
        AdminUsuarioController::class,
        'toggleStatus'
    ])->name('usuarios.toggleStatus');

    // Suspender usuário
    Route::patch('/usuarios/{id}/suspender', [
        AdminUsuarioController::class,
        'suspender'
    ])->name('usuarios.suspender');

    // Excluir usuário
    Route::delete('/usuarios/{id}', [
        AdminUsuarioController::class,
        'destroy'
    ])->name('usuarios.destroy');


    // --------------------------------------------------------
    // GERENCIAR TCCs
    // --------------------------------------------------------

    // Listar TCCs
    Route::get('/tccs', [
        AdminTccController::class,
        'index'
    ])->name('tccs');

    // Upload de TCC
    Route::get('/upload-tcc', [
        AdminTccController::class,
        'upload'
    ])->name('upload-tcc');

    // Salvar TCC
    Route::post('/upload-tcc', [
        AdminTccController::class,
        'store'
    ])->name('upload-tcc.store');

    // Editar TCC
    Route::get('/tccs/{id}/editar', [
        AdminTccController::class,
        'edit'
    ])->name('tccs.edit');

    // Atualizar TCC
    Route::put('/tccs/{id}', [
        AdminTccController::class,
        'update'
    ])->name('tccs.update');

    // Aprovar TCC
    Route::post('/tccs/{id}/aprovar', [
        AdminTccController::class,
        'aprovar'
    ])->name('tccs.aprovar');

    // Destacar TCC
    Route::post('/tccs/{id}/destacar', [
        AdminTccController::class,
        'destacar'
    ])->name('tccs.destacar');

    // Excluir TCC
    Route::delete('/tccs/{id}', [
        AdminTccController::class,
        'destroy'
    ])->name('tccs.destroy');


    // --------------------------------------------------------
    // EMPRÉSTIMOS
    // --------------------------------------------------------

    // Listar empréstimos
    Route::get('/emprestimos', [
        AdminEmprestimoController::class,
        'index'
    ])->name('emprestimos');

    // Confirmar entrega do livro
    Route::post('/emprestimos/{id}/confirmar-entrega', [
        AdminEmprestimoController::class,
        'confirmarEntrega'
    ])->name('emprestimos.confirmar-entrega');

    // Registrar devolução
    Route::post('/emprestimos/{id}/devolver', [
        AdminEmprestimoController::class,
        'devolver'
    ])->name('emprestimos.devolver');


    // --------------------------------------------------------
    // MENSAGENS
    // --------------------------------------------------------

    Route::get('/mensagens', [
        AdminMensagemController::class,
        'index'
    ])->name('mensagens');

});


// ============================================================
// 5. ROTAS DE COMPATIBILIDADE
// Mantidas para páginas antigas que ainda utilizam esses nomes.
// ============================================================

// Perfil antigo
Route::get('/perfil', [
    UsuarioPerfil::class,
    'index'
])->name('perfil');

Route::put('/perfil', [
    UsuarioPerfil::class,
    'update'
])->name('perfil.update');

// Favoritar livro pela página de detalhes
Route::post('/livros/{idLivro}/favorito', [
    UsuarioPerfil::class,
    'alternarFavorito'
])->name('favoritos.alternar');


// ============================================================
// 6. ATALHO ADMINISTRATIVO
// ============================================================

Route::redirect('/admin', '/admin/dashboard')
    ->name('admin.home');
