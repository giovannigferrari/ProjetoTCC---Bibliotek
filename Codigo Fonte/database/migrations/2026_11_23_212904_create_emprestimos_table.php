
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprestimos', function (Blueprint $table) {

            $table->bigIncrements('id_emprestimo');

            $table->unsignedBigInteger('id_usuario');
            $table->unsignedBigInteger('id_livro');

            $table->date('data_emprestimo');

            $table->date('data_prevista_devolucao');

            $table->date('data_devolucao')->nullable();

            $table->string('status_emprestimo', 30)
                  ->default('Ativo');

            $table->timestamps();

            // Relacionamento com usuários
            $table->foreign('id_usuario')
                  ->references('id_usuario')
                  ->on('usuarios')
                  ->onDelete('cascade');

            // Relacionamento com livros
            $table->foreign('id_livro')
                  ->references('id_livro')
                  ->on('livros')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprestimos');
    }
};
