<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MensagemContacto extends Model
{
    protected $fillable = ['nome', 'email', 'assunto', 'mensagem'];
}
