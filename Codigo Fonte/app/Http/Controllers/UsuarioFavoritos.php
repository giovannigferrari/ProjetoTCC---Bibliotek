<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;

class UsuarioFavoritos extends Controller
{
    /**
     * Exibe a página de livros favoritos.
     */
    public function index(Request $request)
    {
        $query = Livro::query()
            ->where('favorito', true);

        // Pesquisa por título ou autor.
        if ($request->filled('busca')) {
            $busca = trim($request->input('busca'));

            $query->where(function ($q) use ($busca) {
                $q->where('titulo_livro', 'like', "%{$busca}%")
                  ->orWhere('autor_livro', 'like', "%{$busca}%");
            });
        }

        // Ordenação e paginação.
        $favoritos = $query
            ->orderBy('titulo_livro')
            ->paginate(12)
            ->withQueryString();

        return view('usuario.favoritos', compact('favoritos'));
    }

    /**
     * Adiciona ou remove um livro dos favoritos.
     */
    public function toggle($id)
    {
        $livro = Livro::where('id_livro', $id)->firstOrFail();

        $livro->favorito = !(bool) $livro->favorito;

        $livro->save();

        $mensagem = $livro->favorito
            ? 'Livro adicionado aos favoritos!'
            : 'Livro removido dos favoritos!';

        return redirect()->back()->with('success', $mensagem);
    }
}
