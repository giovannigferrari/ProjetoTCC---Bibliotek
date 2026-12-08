<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Support\Facades\Schema;

class UsuarioController extends Controller
{
    // ============================================================
    // PÁGINA INICIAL DO USUÁRIO
    // ============================================================

    public function index()
    {
        $livrosPorCategoria = collect();

        // Verificar se a tabela existe
        if (Schema::hasTable('livros')) {

            $query = Livro::query();

            // Ordenar por categoria
            if (Schema::hasColumn('livros', 'categoria_livro')) {
                $query->orderBy('categoria_livro');
            }

            // Ordenar por título
            if (Schema::hasColumn('livros', 'titulo_livro')) {
                $query->orderBy('titulo_livro');
            }

            // Recuperar livros cadastrados
            $livros = $query->get();

            // Garantir que a view tenha o atributo favorito
            if (!Schema::hasColumn('livros', 'favorito')) {
                $livros->each(function ($livro) {
                    $livro->setAttribute('favorito', false);
                });
            }

            // Agrupar por categoria
            $livrosPorCategoria = $livros->groupBy(function ($livro) {
                return $livro->categoria_livro ?: 'Geral';
            });
        }

        return view('usuario.home', compact(
            'livrosPorCategoria'
        ));
    }
}
