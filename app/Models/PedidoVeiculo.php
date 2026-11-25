<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PedidoVeiculo extends Model
{
    protected $table = 'pedidos_veiculos';

    protected $fillable = [
        'user_id',
        'veiculo_id',
        'veiculo_nome',
        'tipo',
        'estado',
    ];

    public function utilizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function veiculo(): BelongsTo
    {
        return $this->belongsTo(Veiculo::class);
    }
}
