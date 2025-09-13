<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interacoes_reclamacoes', function (Blueprint $table) {
            $table->id(); 
            $table->string('tipo', 50);
            $table->text('conteudo');

            $table->foreignId('reclamacao_id')->constrained('reclamacoes')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interacoes_reclamacoes');
    }
};