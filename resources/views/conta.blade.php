@extends('layouts.app')
@section('title', 'Meu Perfil - Apoio do Consumidor') 

@section('content') 

<div class="dashboard-wrapper">
    <aside class="aside">
        <div class="aside-top">
            <nav class="menu" aria-label="menu usuário">
                <a href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-house"></i> Início
                </a>
                <a href="{{ route('conta') }}" class="active"> 
                    <i class="fa-solid fa-user"></i> Meus Dados
                </a>
                <a href="{{ route('ajuda') }}"> 
                    <i class="fa-solid fa-circle-question"></i> Ajuda
                </a>
            </nav>
        </div>
    </aside>

    <main class="main" role="main">
        <div class="card">
            <h2>Meu perfil</h2>
            <p>Gerencie suas informações pessoais e de segurança</p>

            @if (session('success'))
                <div style="background-color: #dcfce7; color: #166534; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem; text-align: center; font-weight: 500;">
                    {{ session('success') }}
                </div>
            @endif
            
            <form id="profileForm" method="POST" action="{{ route('conta.editar') }}">
                @csrf 
                
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" value="{{ $usuario->nome }}" required disabled>
                </div>
                
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="{{ $usuario->email }}" required disabled>
                </div>
                
                <div class="form-group">
                    <label for="senha">Nova Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Deixe em branco para não alterar" disabled>
                </div>

                <div class="form-actions">
                    <button type="button" id="editButton" class="btn-primary">Editar</button>
                    <button type="submit" id="saveButton" class="btn-primary" style="display: none;">Salvar</button>
                    <button type="button" id="cancelButton" class="btn-secondary" style="display: none;">Cancelar</button>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('profileForm');
        const editButton = document.getElementById('editButton');
        const saveButton = document.getElementById('saveButton');
        const cancelButton = document.getElementById('cancelButton');
        const inputs = form.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]');
        
        const originalValues = {};
        inputs.forEach(input => {
            originalValues[input.name] = input.value;
        });

        const toggleEditMode = (isEditing) => {
            inputs.forEach(input => {
                input.disabled = !isEditing;
            });
            editButton.style.display = isEditing ? 'none' : 'inline-block';
            saveButton.style.display = isEditing ? 'inline-block' : 'none';
            cancelButton.style.display = isEditing ? 'inline-block' : 'none';
        };

        editButton.addEventListener('click', () => {
            toggleEditMode(true);
            inputs[0].focus(); 
        });

        cancelButton.addEventListener('click', () => {
            inputs.forEach(input => {
                input.value = originalValues[input.name] || '';
            });
            toggleEditMode(false);
        });
    });
</script>
@endpush