<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * O model correspondente a este factory.
     */
    protected $model = User::class;

    /**
     * A senha padrão sendo usada pelo factory.
     */
    protected static ?string $password;

    /**
     * Define o estado padrão do model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome_usuario' => fake()->name(),
            'email_usuario' => fake()->unique()->safeEmail(),
            'telefone_usuario' => fake()->numerify('(##) #####-####'),
            'matricula_usuario' => fake()->unique()->numerify('########'),
            'turma' => '3ºA — Ensino Médio',
            'senha_usuario' => static::$password ??= Hash::make('123456'),
            'tipo_usuario' => 'Aluno',
            'status_usuario' => 'Ativo',
            'data_cadastro' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indica que o e-mail não deve ter verificação (caso utilize).
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            // Caso tenha uma coluna de verificação no futuro
        ]);
    }
}