
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('favoritos')) {
            Schema::create('favoritos', function (Blueprint $table) {
                $table->id('id_favorito');

                $table->unsignedBigInteger('id_usuario');
                $table->unsignedBigInteger('id_livro');

                $table->timestamps();

                // Impede que o mesmo usuário favorite o mesmo livro
                // mais de uma vez.
                $table->unique(
                    ['id_usuario', 'id_livro'],
                    'favoritos_usuario_livro_unique'
                );
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};
