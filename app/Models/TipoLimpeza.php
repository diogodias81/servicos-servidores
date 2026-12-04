<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoLimpeza extends Model
{
    protected $table = 'tipo_limpeza';

    protected $fillable = [
        'nome_limpeza',
    ];
    public function limpezas(): HasMany
    {
        return $this->hasMany(Limpeza::class, 'tipo_limpeza_id');
    }
}