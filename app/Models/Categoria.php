<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'descricao', 'imagem_url', 'imagem_public_id'];

    public function veiculos(): HasMany
    {
        return $this->hasMany(Veiculo::class);
    }
}
