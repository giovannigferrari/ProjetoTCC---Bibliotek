<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livro extends Model
{
    use HasFactory;

    // ================================================
    // CONFIGURAÇÕES DA TABELA
    // ================================================

    protected $table = 'livros';

    protected $primaryKey = 'id_livro';

    // ================================================
    // CAMPOS PERMITIDOS
    // ================================================

    protected $fillable = [
        'titulo_livro',
        'autor_livro',
        'categoria_livro',
        'descricao_livro',
        'capa_livro',
        'avaliacao_livro',
        'status_livro',
        'data_cadastro',
        'favorito',
    ];

    // ================================================
    // CONVERSÃO DOS TIPOS DE DADOS
    // ================================================

    protected $casts = [
        'avaliacao_livro' => 'decimal:1',
        'data_cadastro' => 'datetime',
        'favorito' => 'boolean',
    ];

    // ================================================
    // RELACIONAMENTO COM RESERVAS
    // ================================================

    public function reservas()
    {
        return $this->hasMany(
            Reserva::class,
            'id_livro',
            'id_livro'
        );
    }

    // ================================================
    // RELACIONAMENTO COM RESERVAS ATIVAS
    // ================================================

    public function reservasAtivas()
    {
        return $this->hasMany(
            Reserva::class,
            'id_livro',
            'id_livro'
        )->whereIn('status_reserva', [
            'Pendente',
            'Aprovada',
        ]);
    }
}
