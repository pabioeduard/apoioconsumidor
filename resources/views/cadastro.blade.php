@extends('layouts.app') {{-- se tiver um layout base --}}

@section('content')
@auth
    {{-- Se já estiver logado, redireciona para a conta --}}
    <script>window.location = "{{ route('minha-conta') }}";</script>
@endauth

<main class="container">
    <div class="card" role="form" aria-labelledby="cadtitle">
        <h2 id="cadtitle">Criar conta</h2>

        {{-- Exibe erros de validação --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('consumidor.adicionar') }}" method="POST" id="cadForm">
            @csrf
            <label for="nome">Nome</label>
            <input id="nome" name="nome" type="text" required autocomplete="name" value="{{ old('nome') }}" />

            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" />

            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" required />

            <button type="submit">Cadastrar</button>
        </form>

        <p class="small">
            Já tem conta? <a href="{{ route('login') }}">Entrar</a>
        </p>
    </div>
</main>

<script>
    document.getElementById('cadForm').addEventListener('submit', function(e) {
        const senha = document.getElementById('senha').value;
        if (senha.length < 8) {
            e.preventDefault();
            alert('Senha deve ter ao menos 8 caracteres');
        }
    });
</script>

@endsection

@push('styles')
<style>
:root {
    --teal: #319795;
    --muted: #64748b;
}

* {
    padding: 0;
    box-sizing: border-box;
    margin: 0;
}

.container {
    max-width: 550px;
    margin: 0 auto;
    padding: 0 1rem;
}

html, body {
    height: 100%;
    margin: 0;
    font-family: Inter, Segoe UI, system-ui, -apple-system, "Helvetica Neue", Arial;
    color: #111827;
    background: var(--bg);
    line-height: 1.5;
    display: flex;
    flex-direction: column;
}

main.container {
    flex: 1 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
}

.card {
    background: #fff;
    padding: 6rem;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(2, 6, 23, 0.06);
}

h2 {
    text-align: center;
    color: #153241;
    margin-bottom: 1rem;
}

label {
    display: block;
    font-weight: 600;
    margin-bottom: .3rem;
}

input[type=text], input[type=email], input[type=password] {
    width: 100%;
    padding: .6rem;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.row {
    display: flex;
    gap: .5rem;
}

button {
    background: var(--teal-600);
    color: #fff;
    padding: .7rem;
    border-radius: 8px;
    border: 0;
    width: 100%;
    font-weight: 700;
}

.small {
    font-size: .9rem;
    color: var(--muted);
    text-align: center;
    margin-top: .8rem;
}
</style>
@endpush
