<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Limpeza extends Model
{
    protected $table = 'limpeza';

    protected $fillable = [
        'setor_id',
        'tipo_limpeza_id',
        'detetizacao',
    ];

    public function setor(): BelongsTo
    {
        return $this->belongsTo(Setores::class, 'setor_id');
    }

    public function tipoLimpeza(): BelongsTo
    {
        return $this->belongsTo(TipoLimpeza::class, 'tipo_limpeza_id');
    }
}