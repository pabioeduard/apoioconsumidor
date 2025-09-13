<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Consumidor extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'consumidores';
    protected $fillable = [
        'nome',
        'email',
        'senha',
    ];

    protected $hidden = [
        'senha',
    ];
    public function reclamacoes()
    {
        return $this->hasMany(Reclamacao::class, 'consumidor_id');
    }
}