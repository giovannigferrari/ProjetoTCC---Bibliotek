<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    protected static ?string $senhaPadrao = null;

    public function definition(): array
    {
        return [
            'nome_usuario' => fake()->name(),

            'email_usuario' => fake()->unique()->safeEmail(),

            'telefone_usuario' => fake()->optional()->numerify('(##) #####-####'),

            'matricula_usuario' => fake()->unique()->numerify('########'),

            'senha_usuario' => static::$senhaPadrao ??= Hash::make('123456'),

            'tipo_usuario' => 'Aluno',

            'status_usuario' => 'Ativo',

            'id_adm_cadastro' => null,

            'data_cadastro' => now(),
        ];
    }
}
