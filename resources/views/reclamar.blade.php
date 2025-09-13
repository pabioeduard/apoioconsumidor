@extends('layouts.app')

@section('title', 'Nova Reclamação')

@push('styles')
<style>
    .container { max-width: 800px; margin: 2rem auto; padding: 1rem; }
    .card { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 6px 18px rgba(2, 6, 23, 0.04); }
    h3 { margin-bottom: 1rem; }
    .steps-indicator { display: flex; justify-content: space-between; margin-bottom: 1.5rem; }
    .step-dot { width: 14px; height: 14px; border-radius: 50%; background: #cbd5e1; transition: background 0.3s; }
    .step-dot.active { background: var(--teal-600); }
    .step-dot.done { background: var(--teal-400); }
    .step { display: none; }
    .step.active { display: block; animation: fadeIn 0.5s; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .buttons { display: flex; justify-content: space-between; margin-top: 1.5rem; }
    button { background: var(--teal-600); color: #fff; border: 0; padding: .6rem 1.2rem; border-radius: 8px; cursor: pointer; transition: background 0.2s; }
    button:hover { background: var(--teal-700); }
    button:disabled { background: #cbd5e1; cursor: not-allowed; }
    input, select, textarea { width: 100%; padding: .6rem; margin-top: .4rem; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 1rem; }
    textarea { resize: vertical; }
    label { font-weight: 500; }
    .radio-label { display: flex; align-items: center; margin-bottom: 0.5rem; }
    .radio-input { width: auto; margin-right: 0.5rem; margin-top: 0; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="card">
        <h3>Nova Solicitação de Reclamação</h3>
        <div class="steps-indicator">
            @for($i = 1; $i <= 5; $i++)
                <div class="step-dot"></div>
            @endfor
        </div>
        <form id="formReclamacao" action="{{ route('reclamacoes.store') }}" method="POST">
            @csrf
            <div class="step active" data-step="1">
                <label for="nome_empresa">Nome da empresa <span class="required">*</span></label>
                <input type="text" id="nome_empresa" name="nome_empresa" required>
                <label for="cnpj_empresa">CNPJ da empresa (opcional)</label>
                <input type="text" id="cnpj_empresa" name="cnpj_empresa" placeholder="00.000.000/0000-00">
                <label for="categoria">Categoria do problema <span class="required">*</span></label>
                <select id="categoria" name="categoria" required>
                    <option value="">Selecione</option>
                    <option value="Produto com defeito">Produto com defeito</option>
                    <option value="Serviço não prestado">Serviço não prestado</option>
                    <option value="Mau atendimento">Mau atendimento</option>
                    <option value="Cobrança indevida">Cobrança indevida</option>
                    <option value="Atraso na entrega">Atraso na entrega</option>
                    <option value="Problema com garantia">Problema com
                        garantia</option>
                    <option value="Publicidade enganosa">Publicidade enganosa</option>
                    <option value="Descumprimento de contrato">Descumprimento
                        de contrato</option>
                    <option value="Outro">Outro</option>
                </select>
                <label for="produtos_servicos_envolvidos">Produto/Serviço envolvido</label>
                <input type="text" id="produtos_servicos_envolvidos" name="produtos_servicos_envolvidos" placeholder="Ex: Smartphone XYZ">
            </div>
            <div class="step" data-step="2">
                <label for="data_ocorrido">Data do ocorrido</label>
                <input type="date" id="data_ocorrido" name="data_ocorrido" required>
                <label for="local_ocorrido">Local do ocorrido</label>
                <input type="text" id="local_ocorrido" name="local_ocorrido">
                <label for="valor_envolvido">Valor envolvido (se aplicável)</label>
                <input type="number" id="valor_envolvido" name="valor_envolvido" step="0.01" min="0">
            </div>
            <div class="step" data-step="3">
                <label for="descricao_problema">Descreva detalhadamente o problema <span class="required">*</span></label>
                <textarea id="descricao_problema" name="descricao_problema" rows="4" required></textarea>
                <label for="prejuizo">Houve prejuízo? (opcional)</label>
                <textarea id="prejuizo" name="prejuizo" rows="3"></textarea>
            </div>
            <div class="step" data-step="4">
                <p>Você já entrou em contato com a empresa?</p>
                <label class="radio-label"><input type="radio" class="radio-input" name="contato_previo_empresa" value="1"> Sim</label>
                <label class="radio-label"><input type="radio" class="radio-input" name="contato_previo_empresa" value="0" checked> Não</label>
                <label for="protocolo_empresa">Número do protocolo</label>
                <input type="text" id="protocolo_empresa" name="protocolo_empresa">
                <label for="resposta_empresa">Resposta da empresa (se houver)</label>
                <textarea id="resposta_empresa" name="resposta_empresa" rows="3"></textarea>
            </div>
            <div class="step" data-step="5">
                <label for="expectativa_consumidor">O que você espera como solução</label>
                <textarea id="expectativa_consumidor" name="expectativa_consumidor" rows="3"></textarea>
            </div>
            <div class="buttons">
                <button type="button" id="prevBtn">Voltar</button>
                <button type="button" id="nextBtn">Avançar</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentStep = 1;
    const form = document.getElementById('formReclamacao');
    const steps = form.querySelectorAll('.step');
    const dots = document.querySelectorAll('.step-dot');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const totalSteps = steps.length;

    const updateFormState = () => {
        steps.forEach((step, index) => {
            step.classList.toggle('active', index + 1 === currentStep);
        });

        dots.forEach((dot, index) => {
            dot.classList.remove('active', 'done');
            if (index < currentStep - 1) {
                dot.classList.add('done');
            }
            if (index === currentStep - 1) {
                dot.classList.add('active');
            }
        });

        prevBtn.disabled = currentStep === 1;
        nextBtn.textContent = currentStep === totalSteps ? 'Enviar Reclamação' : 'Avançar';
    };

    nextBtn.addEventListener('click', () => {
        if (currentStep < totalSteps) {
            currentStep++;
            updateFormState();
        } else {
            form.submit();
        }
    });

    prevBtn.addEventListener('click', () => {
        if (currentStep > 1) {
            currentStep--;
            updateFormState();
        }
    });

    updateFormState();
});
</script>
@endpush