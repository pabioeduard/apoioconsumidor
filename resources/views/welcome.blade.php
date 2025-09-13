<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Apoio do Consumidor - Defenda seus Direitos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/style-landing.css">
</head>

<body>
    @include('includes.header')

    <main>
        <section class="hero">
            <h2>Defenda seus direitos de consumidor sem complicação</h2>
            <p>Transformamos sua experiência negativa em uma reclamação formal baseada no Código de Defesa do Consumidor.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('reclamacao.iniciar') }}">Iniciar Reclamação →</a>
                <a class="btn btn-secondary" href="{{ route('ajuda') }}">Saiba Como Funciona</a>
            </div>
        </section>

        <div class="container">
            <section>
                <h3 class="section-title">Como podemos te ajudar</h3>
                <p class="section-subtitle">Nossa plataforma com assistente por IA gera textos formais e oferece acompanhamento completo do seu caso.</p>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="icon">✍️</div>
                        <h4>Reclamações Formais</h4>
                        <p>Receba textos prontos para usar no Procon, Reclame Aqui e diretamente com as empresas.</p>
                    </div>
                    <div class="feature-card">
                        <div class="icon">🤖</div>
                        <h4>Assistente Jurídico com IA</h4>
                        <p>Nossa IA explica seus direitos em linguagem simples e clara, baseada no CDC.</p>
                    </div>
                    <div class="feature-card">
                        <div class="icon">📋</div>
                        <h4>Acompanhamento de Casos</h4>
                        <p>Acompanhe as respostas e utilize as réplicas sugeridas por nossa inteligência artificial.</p>
                    </div>
                </div>
            </section>
        </div>

        <section class="how-it-works">
            <div class="container">
                <h3 class="section-title">Como funciona</h3>
                <p class="section-subtitle">Em três passos simples: conte o problema → interaja com a IA → receba a reclamação formal.</p>
                <div class="timeline">
                    <div class="timeline-item" data-step="1">
                        <h4>Preencha o formulário</h4>
                        <p>Detalhe o que aconteceu: produto, serviço, datas, contatos e anexe suas provas.</p>
                    </div>
                    <div class="timeline-item" data-step="2">
                        <h4>Converse com o assistente</h4>
                        <p>A IA coleta os detalhes importantes e gera o texto com base no Código de Defesa do Consumidor.</p>
                    </div>
                    <div class="timeline-item" data-step="3">
                        <h4>Receba sua reclamação</h4>
                        <p>Obtenha o texto pronto para enviar e uma explicação simplificada dos seus direitos no caso.</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="container">
            <section>
                <h3 class="section-title">O que dizem nossos usuários</h3>
                <p class="section-subtitle">Veja a opinião de quem já usou a plataforma para resolver seus problemas.</p>
                <div class="testimonials-grid">
                    <div class="testimonial-card">
                        <p>"Resolvi meu problema com a operadora de telefonia em poucos dias. A plataforma é incrível, recomendo!"</p>
                        <strong>Maria Silva — São Paulo, SP</strong>
                    </div>
                    <div class="testimonial-card">
                        <p>"A IA fez perguntas que eu não tinha pensado e montou um texto muito profissional. O resultado foi excelente."</p>
                        <strong>Carlos Oliveira — Rio de Janeiro, RJ</strong>
                    </div>
                    <div class="testimonial-card">
                        <p>"Simples e eficaz. Finalmente um serviço que me ajudou a entender meus direitos de forma clara e objetiva."</p>
                        <strong>Ana Costa — Belo Horizonte, MG</strong>
                    </div>
                </div>
            </section>
        </div>

        <section class="cta">
            <h3>Pronto para resolver seu problema?</h3>
            <p>Crie uma conta e comece agora mesmo. É rápido, intuitivo e gratuito.</p>
            <a class="btn btn-primary" href="{{ route('cadastro') }}">Criar conta</a>
        </section>
    </main>

    @include('includes.footer')
</body>
</html>
