<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Emprestimo extends Model
{
    /*
    |--------------------------------------------------------------------------
    | CONFIGURAÇÕES DA TABELA
    |--------------------------------------------------------------------------
    */

    protected $table = 'emprestimos';

    protected $primaryKey = 'id_emprestimo';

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
        'data_emprestimo',
        'data_prevista_devolucao',
        'data_devolucao',
        'status_emprestimo',
    ];

    /*
    |--------------------------------------------------------------------------
    | CONVERSÃO DE DATAS
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'data_emprestimo' => 'date',
        'data_prevista_devolucao' => 'date',
        'data_devolucao' => 'datetime',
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
