<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_ia', function (Blueprint $table) {
            $table->id();
            $table->text('pergunta');
            $table->text('resposta')->nullable();
            $table->foreignId('consumidor_id')->constrained('consumidores')->onDelete('cascade');
            $table->foreignId('reclamacao_id')->nullable()->constrained('reclamacoes')->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_ia');
    }
};
