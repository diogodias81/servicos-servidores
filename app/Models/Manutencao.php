<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Manutencao extends Model
{
    protected $table = 'manutencao';
    protected $fillable =[
        'setor_id',
        'tipo_manutencao',
        'observacao'
    ];
    public function setor(): BelongsTo
    {
        return $this->belongsTo(Setores::Class, 'setor_id');
    }
}
