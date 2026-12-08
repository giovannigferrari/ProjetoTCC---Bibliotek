
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Corrigir a estrutura da tabela reservas.
     */
    public function up(): void
    {
        // 1. Renomear a chave primária existente.
        Schema::table('reservas', function (Blueprint $table) {
            $table->renameColumn('id', 'id_reserva');
        });

        // 2. Adicionar as colunas necessárias.
        Schema::table('reservas', function (Blueprint $table) {

            $table->unsignedBigInteger('id_livro')->nullable();

            $table->unsignedBigInteger('id_usuario')->nullable();

            $table->dateTime('data_reserva')->nullable();

            $table->string('status_reserva', 30)
                ->default('Pendente');

            // Índice para facilitar a consulta das reservas.
            $table->index(
                ['id_livro', 'status_reserva'],
                'reservas_livro_status_index'
            );

            // Relacionamento com a tabela livros.
            $table->foreign(
                'id_livro',
                'reservas_id_livro_foreign'
            )
            ->references('id_livro')
            ->on('livros')
            ->restrictOnDelete();

            // Relacionamento com a tabela usuarios.
            $table->foreign(
                'id_usuario',
                'reservas_id_usuario_foreign'
            )
            ->references('id_usuario')
            ->on('usuarios')
            ->restrictOnDelete();
        });
    }

    /**
     * Reverter as alterações.
     */
    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $table) {

            $table->dropForeign('reservas_id_livro_foreign');

            $table->dropForeign('reservas_id_usuario_foreign');

            $table->dropIndex('reservas_livro_status_index');

            $table->dropColumn([
                'id_livro',
                'id_usuario',
                'data_reserva',
                'status_reserva',
            ]);
        });

        Schema::table('reservas', function (Blueprint $table) {
            $table->renameColumn('id_reserva', 'id');
        });
    }
};
