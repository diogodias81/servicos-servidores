<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Limpeza extends1public public static function with(array $array)
{
}public static function create(array $dados)
{
}public static function create(array $dados)
{
}static function with(array $array)
{
}. O que é um Service?

O Service é  Model1. O que é um Service?

O Service é
{
    protected $table = 'limpeza';

    protected $fillable = [
        'setor_id',
        'tipo_limpeza_id',
        'detetizacao',
    ];

    public function setor(): BelongsTo
    {
        return $this->belongsTo(Setores::class);
    }

    public function tipoLimpeza(): BelongsTo
    {
        return $this->belongsTo(TipoLimpeza::class, 'tipo_limpeza_id');
    }
}