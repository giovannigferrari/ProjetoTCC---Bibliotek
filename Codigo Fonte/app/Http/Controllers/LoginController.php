<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * LOGIN DE ADMINISTRADORES E USUÁRIOS.
     */
    public function login(Request $request)
    {
        // ================================================
        // 1. VALIDAÇÃO
        // ================================================

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'password.required' => 'Informe sua senha.',
        ]);

        // ================================================
        // 2. LOGIN DO ADMINISTRADOR
        // ================================================

        $administrador = Administrador::where(
            'email_administrador',
            $request->email
        )->first();

        if ($administrador) {

            if (Hash::check(
                $request->password,
                $administrador->senha_administrador
            )) {

                // Regenerar sessão.
                $request->session()->regenerate();

                // Remover dados de uma possível sessão de usuário.
                $request->session()->forget([
                    'id_usuario',
                    'usuario_id',
                    'usuario_nome',
                    'usuario_email',
                    'usuario_tipo',
                    'usuario_logado',
                ]);

                // Registrar administrador.
                $request->session()->put([
                    'administrador_id' => $administrador->id_administrador,
                    'administrador_nome' => $administrador->nome_administrador,
                    'administrador_email' => $administrador->email_administrador,
                    'administrador_cargo' => 'Admin',
                    'administrador_logado' => true,
                ]);

                return redirect()->route('admin.home');
            }
        }

        // ================================================
        // 3. LOGIN DO USUÁRIO
        // ================================================

        $usuario = Usuario::where(
            'email_usuario',
            $request->email
        )->first();

        if (!$usuario) {

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'E-mail ou senha incorretos.',
                ]);
        }

        // ================================================
        // 4. VERIFICAR SENHA
        // ================================================

        if (!Hash::check(
            $request->password,
            $usuario->senha_usuario
        )) {

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'E-mail ou senha incorretos.',
                ]);
        }

        // ================================================
        // 5. VERIFICAR STATUS
        // ================================================

        if ($usuario->status_usuario !== 'Ativo') {

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Seu usuário está inativo.',
                ]);
        }

        // ================================================
        // 6. CRIAR SESSÃO DO USUÁRIO
        // ================================================

        $request->session()->regenerate();

        // Remover dados de uma possível sessão administrativa.
        $request->session()->forget([
            'administrador_id',
            'administrador_nome',
            'administrador_email',
            'administrador_cargo',
            'administrador_logado',
        ]);

        // Salvar os dados do usuário.
        $request->session()->put([

            // ID utilizado pelo sistema de reservas.
            'id_usuario' => $usuario->id_usuario,

            // Compatibilidade com outras páginas do projeto.
            'usuario_id' => $usuario->id_usuario,

            'usuario_nome' => $usuario->nome_usuario,

            'usuario_email' => $usuario->email_usuario,

            'usuario_tipo' => $usuario->tipo_usuario,

            'usuario_logado' => true,

        ]);

        return redirect()->route('usuario.home');
    }

    /**
     * LOGOUT.
     */
    public function logout(Request $request)
    {
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
