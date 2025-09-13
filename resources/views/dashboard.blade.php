@extends('layouts.app')

@section('content')
@guest
    <script>window.location = "{{ route('login') }}";</script>
@endguest

<div class="dashboard-wrapper">
    <aside class="aside">
        <div class="aside-top"><nav class="menu" aria-label="menu usuário">
            <a href="{{ route('dashboard') }}" class="active">
                <i class="fa-solid fa-house"></i> Início
            </a>
            <a href="{{ route('conta') }}">
                <i class="fa-solid fa-user"></i> Meus Dados
            </a>
            <a href="{{ route('ajuda') }}">
                <i class="fa-solid fa-circle-question"></i> Ajuda
            </a>
        </nav>
        </div>
    </aside>

    <main class="main" role="main">
        <div class="card card-cta">
            <h2>Pronto para resolver?</h2>
            <p>Abra uma nova reclamação de forma rápida e fácil.</p>
            <a href="{{ route('reclamacao.iniciar') }}" class="btn">Criar Reclamação</a>
        </div>

        <div class="card">
            <h2>Histórico de reclamações</h2>
            <div class="reclamacao-list">
                @if(isset($listaReclamacoes) && $listaReclamacoes->count() > 0)
                    @foreach($listaReclamacoes as $r)
                        <a href="{{ route('reclamacoes.show', $r) }}" class="reclamacao-item">
                            <div class="reclamacao-info">
                                <span class="reclamacao-empresa">{{ $r->nome_empresa }}</span>
                                <span class="reclamacao-data">{{ $r->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div class="reclamacao-status">
                                <span>{{ $r->status }}</span>
                            </div>
                        </a>
                    @endforeach
                @else
                    <p class="nenhuma-reclamacao">Nenhuma reclamação encontrada.</p>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
      integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
      crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="{{ asset('assets/style-dashboard.css') }}">
@endpush
