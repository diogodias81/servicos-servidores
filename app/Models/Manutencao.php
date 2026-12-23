<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @method static create(array $dados)
 */
class Manutencao extends Model
{
    protected $table = 'manutencao';

    protected $fillable = [
        'setor_id',
        'tipo_manutencao',
        'observacao',
    ];

    public function setor(): BelongsTo
    {
        return $this->belongsTo(Setores::class, 'setor_id');
    }
}