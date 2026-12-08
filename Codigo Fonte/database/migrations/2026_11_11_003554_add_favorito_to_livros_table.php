<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('livros', function (Blueprint $table) {
            // Adiciona a coluna booleana 'favorito' com valor padrão falso (0)
            $table->boolean('favorito')->default(false)->after('status_livro'); 
        });
    }

    public function down(): void
    {
        Schema::table('livros', function (Blueprint $table) {
            $table->dropColumn('favorito');
        });
    }
};
