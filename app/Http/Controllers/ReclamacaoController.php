<?php

namespace App\Http\Controllers;

use App\Models\Reclamacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReclamacaoController extends Controller
{
    public function index()
    {
        $reclamacoes = Auth::user()->reclamacoes()->latest()->get();
        return view('reclamacoes.index', ['reclamacoes' => $reclamacoes]);
    }

    public function create()
    {
        return view('reclamar');
    }

    public function store(Request $request)
    {
        $dadosValidados = $request->validate([
            'nome_empresa' => 'required|string|max:255',
            'cnpj_empresa' => 'nullable|string|max:20',
            'categoria' => 'required|string|max:255',
            'data_ocorrido' => 'nullable|date',
            'data_contato_empresa' => 'nullable|date',
            'protocolo_empresa' => 'nullable|string|max:50',
            'status' => 'nullable|string',
            'prioridade' => 'nullable|string',
            'canal_reclamacao_previsto' => 'nullable|string|max:50',
            'descricao_problema' => 'required|string',
            'produtos_servicos_envolvidos' => 'nullable|string',
            'expectativa_consumidor' => 'nullable|string',
            'resposta_empresa' => 'nullable|string',
            'texto_gerado_reclamacao' => 'nullable|string',
            'explicacao_simplificada_ia' => 'nullable|string',
            'contato_previo_empresa' => 'boolean',
            'valor_envolvido' => 'nullable|numeric',
            'local_ocorrido' => 'nullable|string|max:200',
            'prejuizo' => 'nullable|string',
        ]);

        $dadosValidados['consumidor_id'] = Auth::id();

        $reclamacao = Reclamacao::create($dadosValidados);

        return redirect()->route('reclamacoes.show', $reclamacao);
    }
    public function show(Reclamacao $reclamacao)
    {
        // if ($reclamacao->consumidor_id !== Auth::id()) {
        //     abort(403, 'Acesso Não Autorizado');
        // }
        return view('reclamacoes.show', compact('reclamacao'));
    }
    public function edit(Reclamacao $reclamacao)
    {
        // if ($reclamacao->consumidor_id !== Auth::id()) {
        //     abort(403, 'Acesso Não Autorizado');
        // }
        return view('reclamacoes.edit', compact('reclamacao'));
    }

    public function update(Request $request, Reclamacao $reclamacao)
    {
        // if ($reclamacao->consumidor_id !== Auth::id()) {
        //     abort(403, 'Acesso Não Autorizado');
        // }

        $dadosValidados = $request->validate([
            'nome_empresa' => 'required|string|max:255',
            'cnpj_empresa' => 'nullable|string|max:20',
            'categoria' => 'required|string|max:255',
            'descricao_problema' => 'required|string',
            'status' => 'required|string',
        ]);

        $reclamacao->update($dadosValidados);

        return redirect()->route('reclamacoes.show', $reclamacao)->with('success', 'Reclamação atualizada!');
    }

    public function destroy(Reclamacao $reclamacao)
    {
        // if ($reclamacao->consumidor_id !== Auth::id()) {
        //     abort(403, 'Acesso Não Autorizado');
        // }

        $reclamacao->delete();

        return redirect()->route('reclamacoes.index')->with('success', 'Reclamação deletada!');
    }

    public function atualizarStatus(Request $request, Reclamacao $reclamacao)
    {
        // if ($reclamacao->consumidor_id !== Auth::id()) {
        //     abort(403, 'Acesso Não Autorizado');
        // }

        $request->validate(['status' => 'required|string']);

        $reclamacao->status = $request->status;
        $reclamacao->save();

        return redirect()->route('reclamacoes.show', $reclamacao)->with('success', 'Status atualizado!');
    }
}
