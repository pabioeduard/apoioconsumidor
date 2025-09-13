<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InteracaoReclamacao extends Model
{
    use HasFactory;

    protected $table = 'interacoes_reclamacoes';

    protected $fillable = [
        'reclamacao_id',
        'tipo',
        'conteudo',
    ];

    public function reclamacao()
    {
        return $this->belongsTo(Reclamacao::class);
    }
}