
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adicionar coluna de foto de perfil.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('usuarios', 'avatar')) {

            Schema::table('usuarios', function (Blueprint $table) {
                $table->string('avatar', 255)->nullable();
            });

        }
    }

    /**
     * Remover coluna caso a migration seja revertida.
     */
    public function down(): void
    {
        if (Schema::hasColumn('usuarios', 'avatar')) {

            Schema::table('usuarios', function (Blueprint $table) {
                $table->dropColumn('avatar');
            });

        }
    }
};
