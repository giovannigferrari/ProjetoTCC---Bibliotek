<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */

public function boot(): void
{
    // Paginação Bootstrap 5.
    Paginator::useBootstrapFive();

    // Dados do usuário disponíveis na navbar.
    View::composer('usuario.navbar', function ($view) {

        $usuarioNavbar = null;
        $avatarUrl = null;

        // Recupera o ID do usuário da sessão.
        $sessaoUsuario = session('usuario');

        $idUsuario = session('usuario_id')
            ?? session('id_usuario')
            ?? data_get($sessaoUsuario, 'id_usuario');

        // Consulta o usuário no banco.
        if ($idUsuario && Schema::hasTable('usuarios')) {

            $usuarioNavbar = DB::table('usuarios')
                ->where('id_usuario', $idUsuario)
                ->first();

        }

        // Identifica automaticamente qual coluna guarda o avatar.
        if ($usuarioNavbar) {

            $colunas = Schema::getColumnListing('usuarios');

            $possiveisColunasAvatar = [
                'avatar_usuario',
                'foto_usuario',
                'imagem_usuario',
                'foto_perfil_usuario',
                'foto_perfil',
                'avatar',
                'foto',
                'imagem'
            ];

            $colunaAvatar = collect($possiveisColunasAvatar)
                ->first(fn ($coluna) => in_array($coluna, $colunas, true));

            $avatar = $colunaAvatar
                ? ($usuarioNavbar->{$colunaAvatar} ?? null)
                : null;

            // Converte o caminho da foto em URL.
            if (!empty($avatar)) {

                if (Str::startsWith($avatar, [
                    'http://',
                    'https://',
                    'data:image/'
                ])) {

                    $avatarUrl = $avatar;

                } else {

                    $avatar = preg_replace(
                        '#^(storage/|public/)#',
                        '',
                        ltrim($avatar, '/')
                    );

                    $avatarUrl = Storage::disk('public')->url($avatar);

                }
            }
        }

        // Disponibiliza os dados para a navbar.
        $view->with([
            'usuarioNavbar' => $usuarioNavbar,
            'avatarUrl' => $avatarUrl
        ]);

    });
}

}
