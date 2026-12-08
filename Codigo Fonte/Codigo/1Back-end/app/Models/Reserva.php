<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reserva extends Model
{
    /*
    |--------------------------------------------------------------------------
    | CONFIGURAÇÕES DA TABELA
    |--------------------------------------------------------------------------
    */

    protected $table = 'reservas';

    protected $primaryKey = 'id_reserva';

    public $incrementing = true;

    protected $keyType = 'int';

    /*
    |--------------------------------------------------------------------------
    | CAMPOS PERMITIDOS
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'id_usuario',
        'id_livro',
        'data_reserva',
        'data_devolucao',
        'status_reserva',
    ];

    /*
    |--------------------------------------------------------------------------
    | CONVERSÃO DE DATAS
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'data_reserva' => 'date',
        'data_devolucao' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTO COM LIVROS
    |--------------------------------------------------------------------------
    */

    public function livro(): BelongsTo
    {
        return $this->belongsTo(
            Livro::class,
            'id_livro',
            'id_livro'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTO COM USUÁRIOS
    |--------------------------------------------------------------------------
    */

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }
}
