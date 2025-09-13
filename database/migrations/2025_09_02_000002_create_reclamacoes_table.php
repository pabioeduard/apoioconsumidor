<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reclamacoes', function (Blueprint $table) {
            $table->id(); 
            $table->string('nome_empresa');
            $table->string('cnpj_empresa', 18)->nullable();
            $table->string('categoria', 50);
            $table->date('data_ocorrido');
            $table->date('data_contato_empresa')->nullable();
            $table->string('protocolo_empresa', 50)->nullable();
            $table->string('status')->default('Aberta');
            $table->string('prioridade')->default('Média');
            $table->string('canal_reclamacao_previsto', 50)->nullable();
            $table->text('descricao_problema');
            $table->text('produtos_servicos_envolvidos')->nullable();
            $table->text('expectativa_consumidor')->nullable();
            $table->text('resposta_empresa')->nullable();
            $table->text('texto_gerado_reclamacao')->nullable();
            $table->text('explicacao_simplificada_ia')->nullable();
            $table->boolean('contato_previo_empresa')->default(false);
            $table->decimal('valor_envolvido', 10, 2)->nullable();
            $table->string('local_ocorrido', 200)->nullable();
            $table->text('prejuizo')->nullable();

            $table->foreignId('consumidor_id')->constrained('consumidores');

            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclamacoes');
    }
};