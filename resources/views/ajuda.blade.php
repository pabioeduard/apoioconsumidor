@extends('layouts.app') 
@section('title', 'FAQ - Apoio do Consumidor') 

<link rel="stylesheet" href="{{ asset('assets/style-contact.css') }}">
<link rel="stylesheet" href="{{ asset('assets/style-dashboard.css') }}">
@push('styles') 
<style>
    .faq-list {
        margin-top: 1.5rem;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    .faq-item {
        border-bottom: 1px solid #ddd;
    }

    .faq-question {
        width: 100%;
        text-align: left;
        padding: 1rem;
        font-weight: 600;
        cursor: pointer;
        background: var(--teal-600);
        color: #fff;
        border: none;
        outline: none;
        transition: background 0.3s ease;
    }

    .faq-question:hover {
        background: var(--teal-700);
    }

    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease, padding 0.3s ease;
        background: #f9f9f9;
        padding: 0 1rem;
    }

    .faq-answer.open {
        max-height: 300px;
        padding: 1rem;
    }
</style>
@endpush

@section('content') 
<main class="container">
    <section class="hero">
        <h2>Perguntas Frequentes</h2>
        <p>Encontre respostas rápidas sobre como usar a plataforma Apoio do Consumidor</p>
    </section>

    <section class="faq-list">
        <div class="faq-item">
            <button class="faq-question">O que é o Apoio do Consumidor?</button>
            <div class="faq-answer">
                <p>É uma plataforma que ajuda consumidores a formularem reclamações formais com base no Código de Defesa do Consumidor.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Preciso pagar para usar?</button>
            <div class="faq-answer">
                <p>Não. A plataforma é gratuita e você pode criar uma conta para acompanhar suas solicitações.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">O que acontece depois que crio uma reclamação?</button>
            <div class="faq-answer">
                <p>Você recebe um texto pronto para enviar ao Reclame Aqui, Procon ou diretamente à empresa. Também poderá acompanhar as respostas e receber sugestões de réplicas.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Posso editar ou complementar minha reclamação?</button>
            <div class="faq-answer">
                <p>Sim! Através do painel, você pode interagir com o assistente de IA e incluir novas informações a qualquer momento.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Meus dados estão seguros?</button>
            <div class="faq-answer">
                <p>Sim, utilizamos boas práticas de segurança para proteger seus dados e não compartilhamos suas informações sem autorização.</p>
            </div>
        </div>
    </section>

    <section class="cta" style="margin-top: 2rem">
        <h3 style="margin-bottom: .5rem">Ainda tem dúvidas?</h3>
        <p style="margin-bottom: 1rem">Entre em contato com nossa equipe e teremos prazer em ajudar.</p>
        <a class="btn" href="{{ route('contato') }}">Falar conosco</a>
    </section>
</main>
@endsection

@push('scripts')
<script>
    document.querySelectorAll(".faq-question").forEach(btn => {
        btn.addEventListener("click", () => {
            const answer = btn.nextElementSibling;
            const isOpen = answer.classList.contains("open");
            document.querySelectorAll(".faq-answer").forEach(ans => ans.classList.remove("open"));

            if (!isOpen) {
                answer.classList.add("open");
            }
        });
    });
</script>
@endpush