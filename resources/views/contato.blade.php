@extends('layouts.app')

@section('title', 'Contato - Apoio do Consumidor')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/style-contact.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/style-dashboard.css') }}">
@endpush

@section('content')
<main class="container">
    <section class="hero-small">
        <h2>Fale com a gente</h2>
        <p>Envie sua dúvida, sugestão ou relato. Nosso time retornará o
            mais rápido possível.</p>
    </section>

    <section class="form-box">
        <div class="aviso">
            <p>
                <b>Atenção:</b> não envie dados pessoais sensíveis (ex: senhas,
                números de cartão etc).
            </p>
        </div>
        <form action="https://formsubmit.co/ajax/contatopablonasc@gmail.com" method="POST" data-form>
            <h3>Formulário de contato</h3>

            <label for="nome">Nome<span class="required">*</span></label>
            <input type="text" name="nome" id="nome" required />

            <label for="email">Email<span class="required">*</span></label>
            <input type="email" name="email" id="email" required />

            <label for="tipoSolicitacao">Assunto<span class="required">*</span></label>
            <select id="tipoSolicitacao" name="tipoSolicitacao" required>
                <option value="" disabled selected>Selecione uma opção</option>
                <option value="1">Problema ao registrar reclamação</option>
                <option value="2">Dúvidas jurídicas / direitos do consumidor</option>
                <option value="3">Sugestões / Feedback sobre a plataforma</option>
                <option value="4">Outros assuntos</option>
            </select>

            <div id="inputsOption1" class="dynamic-inputs" style="display: none;">
                <label for="tipoErro">Informe a mensagem de erro apresentada<span class="required">*</span></label>
                <select id="tipoErro" name="tipoErro">
                    <option value="" disabled selected>Selecione uma opção</option>
                    <option value="form-incompleto">Formulário incompleto</option>
                    <option value="falha-envio">Falha ao enviar reclamação</option>
                    <option value="erro-desconhecido">Erro desconhecido</option>
                    <option value="sem-erro">Nenhuma mensagem de erro</option>
                </select>
            </div>

            <div id="inputsOption1-2" class="dynamic-inputs2" style="display: none;">
                <label for="detalhes">Detalhe o problema<span class="required">*</span></label>
                <textarea name="detalhes" id="detalhes" rows="4"></textarea>
            </div>

            <div id="inputsOption2" class="dynamic-inputs" style="display: none;">
                <label for="mensagem">Mensagem<span class="required">*</span></label>
                <textarea name="mensagem" id="mensagem" rows="5"></textarea>
            </div>

            <div id="sendInput" class="dynamic-inputs" style="display: none;">
                <button type="submit" data-button>Enviar Mensagem</button>
            </div>
        </form>
    </section>
</main>
@endsection

@push('scripts')
<script>
    class FormSubmit {
        constructor(settings) {
            this.settings = settings;
            this.form = document.querySelector(settings.form);
            this.formButton = document.querySelector(settings.button);
            if (this.form) this.url = this.form.getAttribute("action");
            this.sendForm = this.sendForm.bind(this);
        }
        displaySuccess() {
            this.form.innerHTML = this.settings.success;
        }
        displayError() {
            this.form.innerHTML = this.settings.error;
        }
        getFormObject() {
            const formObject = {};
            const fields = this.form.querySelectorAll("[name]");
            fields.forEach((field) => formObject[field.getAttribute("name")] = field.value);
            return formObject;
        }
        onSubmission(event) {
            event.preventDefault();
            event.target.disabled = true;
            event.target.innerText = "Enviando...";
        }
        async sendForm(event) {
            try {
                this.onSubmission(event);
                await fetch(this.url, {
                    method: "POST",
                    headers: { "Content-Type": "application/json", Accept: "application/json" },
                    body: JSON.stringify(this.getFormObject()),
                });
                this.displaySuccess();
            } catch (error) {
                this.displayError();
                throw new Error(error);
            }
        }
        init() {
            if (this.form) this.formButton.addEventListener("click", this.sendForm);
            return this;
        }
    }

    const formSubmit = new FormSubmit({
        form: "[data-form]",
        button: "[data-button]",
        success: "<h3 class='success'>Mensagem enviada com sucesso! ✅ Entraremos em contato em breve.</h3>",
        error: "<h3 class='error'>Desculpe, não foi possível enviar sua mensagem. Tente novamente mais tarde.</h3>",
    });
    formSubmit.init();

    function exibirCampos() {
        const option = document.getElementById('tipoSolicitacao').value;
        document.getElementById('inputsOption1').style.display = 'none';
        document.getElementById('inputsOption1-2').style.display = 'none';
        document.getElementById('inputsOption2').style.display = 'none';
        document.getElementById('sendInput').style.display = 'none';

        if (option === '1') {
            document.getElementById('inputsOption1').style.display = 'block';
        } else if (['2', '3', '4'].includes(option)) {
            document.getElementById('inputsOption2').style.display = 'block';
            document.getElementById('sendInput').style.display = 'block';
        }
    }

    function exibirCampos2() {
        const option = document.getElementById('tipoErro').value;
        document.getElementById('inputsOption1-2').style.display = 'none';
        document.getElementById('sendInput').style.display = 'none';

        if (option) {
            document.getElementById('inputsOption1-2').style.display = 'block';
            document.getElementById('sendInput').style.display = 'block';
        }
    }

    document.getElementById('tipoSolicitacao').addEventListener('change', exibirCampos);
    document.getElementById('tipoErro').addEventListener('change', exibirCampos2);

    exibirCampos();
</script>
@endpush