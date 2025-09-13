<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consumidor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ConsumidorController extends Controller
{
    public function listar()
    {
        $listaReclamacoes = Auth::user()->reclamacoes()->latest()->get();
        return view('dashboard', ['listaReclamacoes' => $listaReclamacoes]);
    }

    public function showAccount()
    {
        $usuario = Auth::user();
        return view('conta', compact('usuario'));
    }

    public function editar(Request $request)
    {
        $usuario = Auth::user();

        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:consumidores,email,' . $usuario->id,
            'senha' => 'nullable|string|min:6',
        ]);

        $usuario->nome = $request->nome;
        $usuario->email = $request->email;

        if ($request->filled('senha')) {
            $usuario->senha = bcrypt($request->senha);
        }

        $usuario->save();

        return redirect()->route('conta')->with('success', 'Perfil atualizado!');
    }

    public function deletar($id)
    {
        $consumidor = Consumidor::findOrFail($id);
        $consumidor->delete();

        return redirect()->route('login')->with('success', 'Sua conta foi deletada!');
    }

    public function mostrarFormReclamacao()
    {
        return view('reclamar');
    }

    public function storeReclamacao(Request $request)
    {
        $dadosValidados = $request->validate([
            'nome_empresa' => 'required|string|max:255',
            'cnpj_empresa' => 'nullable|string|max:18',
            'categoria' => 'required|string|max:50',
            'data_ocorrido' => 'required|date',
            'descricao_problema' => 'required|string',
        ]);

        $dadosValidados['consumidor_id'] = auth()->id();

        $reclamacao = Reclamacao::create($dadosValidados);

        return redirect()->route('reclamacoes.show', $reclamacao)->with('success', 'Reclamação registrada com sucesso!');
    }
}