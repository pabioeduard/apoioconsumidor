<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatIA extends Model
{
    use HasFactory;

    protected $table = 'chat_ia';

    protected $fillable = [
        'consumidor_id',
        'reclamacao_id',
        'pergunta',
        'resposta',
    ];

    public function consumidor()
    {
        return $this->belongsTo(Consumidor::class);
    }

    public function reclamacao()
    {
        return $this->belongsTo(Reclamacao::class);
    }
}