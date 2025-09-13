<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use App\Models\InteracaoReclamacao;

class InteracaoReclamacaoController extends Controller
{
    
    public function listarPorReclamacao(Request $request)
    {
        $idReclamacao = $request->input('idReclamacao');

        $interacoes = InteracaoReclamacao::where('id_reclamacao', $idReclamacao)
            ->orderBy('data_interacao', 'asc')
            ->get();

        if ($interacoes->isEmpty()) {
            Log::info("Nenhuma interação encontrada para a reclamação ID: {$idReclamacao}");
        } else {
            Log::info("Interações encontradas para ID {$idReclamacao}:");
            foreach ($interacoes as $interacao) {
                Log::info("Tipo: {$interacao->tipo_interacao} | Mensagem: {$interacao->conteudo}");
            }
        }

        return view('pages.interacoes', [
            'listaInteracoes' => $interacoes,
            'idReclamacao' => $idReclamacao,
        ]);
    }
}
