<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Consumidor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\ConsumidorController;
use App\Http\Controllers\ReclamacaoController;
/*
|--------------------------------------------------------------------------
| ROTAS PÚBLICAS E DE AUTENTICAÇÃO
|--------------------------------------------------------------------------
|
| Aqui vamos definir as rotas que qualquer um pode ver e também a LÓGICA
| para processar os formulários de login e cadastro.
|
*/

// --- Rotas para MOSTRAR PÁGINAS (sem controller) ---
Route::view('/', 'welcome')->name('home');
Route::view('/login', 'login')->name('login');
Route::view('/cadastro', 'cadastro')->name('cadastro');
Route::view('/ajuda', 'ajuda')->name('ajuda');
Route::view('/contato', 'contato')->name('contato');

// --- Rota para PROCESSAR O LOGIN (lógica aqui mesmo) ---
Route::post('/login', function (Request $request) {
    // Pegando a lógica que você já tinha escrito!
    $credentials = $request->only('email', 'senha');
    $consumidor = Consumidor::where('email', $credentials['email'])->first();

    if ($consumidor && Hash::check($credentials['senha'], $consumidor->senha)) {
        Auth::login($consumidor);
        $request->session()->regenerate();
        return redirect()->intended('dashboard');
    }

    return back()->with('erroLogin', 'Email ou senha inválidos!');
})->name('consumidor.login');


Route::post('/cadastro', function (Request $request) {
    $request->validate([
        'nome' => 'required|string|max:255',
        'email' => 'required|email|unique:consumidores,email',
        'senha' => 'required|string|min:6',
    ]);

    Consumidor::create([
        'nome' => $request->nome,
        'email' => $request->email,
        'senha' => bcrypt($request->senha),
    ]);

    return redirect()->route('login')->with('success', 'Cadastro realizado com sucesso!');
})->name('consumidor.adicionar');


/*
|--------------------------------------------------------------------------
| ROTAS PROTEGIDAS (SÓ PARA QUEM ESTÁ LOGADO)
|--------------------------------------------------------------------------
|
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

    Route::get('/dashboard', [ConsumidorController::class, 'listar'])->name('dashboard');
    Route::get('/conta', [ConsumidorController::class, 'showAccount'])->name('conta');
    Route::post('/conta/editar', [ConsumidorController::class, 'editar'])->name('conta.editar');
    Route::post('/conta/deletar/{id}', [ConsumidorController::class, 'deletar'])->name('conta.deletar');
    Route::get('/reclamacao/iniciar', [ConsumidorController::class, 'mostrarFormReclamacao'])->name('reclamacao.iniciar');
    Route::resource('reclamacoes', ReclamacaoController::class);
    Route::patch('/reclamacoes/{reclamacao}/status', [ReclamacaoController::class, 'atualizarStatus'])
        ->name('reclamacoes.atualizarStatus');
    Route::post('/chat/enviar', [ChatIAController::class, 'enviarMensagem'])->name('chat.enviar');
    Route::get('/chat/historico/{reclamacao}', [ChatIAController::class, 'listarHistorico'])->name('chat.historico');
});
