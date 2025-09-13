<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reclamacao extends Model
{
    use HasFactory;

    protected $table = 'reclamacoes';

    protected $fillable = [
        'consumidor_id',
        'nome_empresa',
        'cnpj_empresa',
        'categoria',
        'data_ocorrido',
        'data_contato_empresa',
        'protocolo_empresa',
        'status',
        'prioridade',
        'canal_reclamacao_previsto',
        'descricao_problema',
        'produtos_servicos_envolvidos',
        'expectativa_consumidor',
        'resposta_empresa',
        'texto_gerado_reclamacao',
        'explicacao_simplificada_ia',
        'contato_previo_empresa',
        'valor_envolvido',
        'local_ocorrido',
        'prejuizo',
    ];

    protected $casts = [
        'data_ocorrido' => 'date',
        'data_contato_empresa' => 'date',
        'valor_envolvido' => 'decimal:2',
        'contato_previo_empresa' => 'boolean',
    ];

    public function consumidor()
    {
        return $this->belongsTo(Consumidor::class);
    }

    public function interacoes()
    {
        return $this->hasMany(InteracaoReclamacao::class);
    }

    public function chats()
    {
        return $this->hasMany(ChatIA::class);
    }
}