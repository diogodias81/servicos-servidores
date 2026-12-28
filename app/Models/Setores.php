<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Setores extends Model
{
    protected $table = 'setores';

    protected $fillable = [
        'nome',
        'responsavel_id',
    ];

    public function responsavel(): BelongsTo
    {
        return $this->belongsTo(Responsavel::class);
    }

    public function manutencoes(): HasMany
    {
        return $this->hasMany(Manutencao::class);
    }

    public function limpeza(): HasMany
    {
        return $this->hasMany(Limpeza::class);
    }
}