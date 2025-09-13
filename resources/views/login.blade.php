@extends('layouts.app')

@section('content')
@auth
    <script>window.location = "{{ route('dashboard') }}";</script>
@endauth

<main class="container">
    <div class="card">
        <h2 style="text-align: center; color: #153241; margin-bottom: 1rem">Entrar</h2>

        @if(session('erroLogin'))
            <div style="background-color: #fee2e2; color: #b91c1c; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem; text-align: center; font-weight: 500;">
                {{ session('erroLogin') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background-color: #fee2e2; color: #b91c1c; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem; text-align: center; font-weight: 500;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('consumidor.login') }}" method="POST">
            @csrf
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" />

            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" required autocomplete="current-password" />

            <button type="submit">Entrar</button>
        </form>

        <p class="small">
            Ainda não tem conta? <a href="{{ route('cadastro') }}">Criar conta</a>
        </p>
    </div>
</main>

@endsection

@push('styles')
<style>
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

label {
    display: block;
    margin-bottom: .25rem;
    font-weight: 600;
}

input {
    width: 100%;
    padding: .6rem;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    margin-bottom: 1rem;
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
    text-align: center;
    margin-top: .75rem;
    color: #64748b;
}
</style>
@endpush
