@extends('layouts.app')

@section('title', 'Detalhes da Reclamação')

@section('content')
<div class="dashboard-wrapper">
    <aside class="aside">
        <div class="aside-top">
            <nav class="menu" aria-label="menu usuário">
                <a href="{{ route('reclamacoes.index') }}" class="active"><i class="fa-solid fa-house"></i> Início</a>
                <a href="{{ route('conta') }}"><i class="fa-solid fa-user"></i> Meus Dados</a>
                <a href="{{ route('ajuda') }}"><i class="fa-solid fa-circle-question"></i> Ajuda</a>
            </nav>
        </div>
    </aside>

    <main class="main" role="main">
        @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
        @endif

        <div class="card">
            <h2>Análise da IA</h2>
            <dl class="details-list">
                <dt>Texto gerado:</dt>
                <dd>{!! nl2br(e($reclamacao->texto_gerado_reclamacao)) !!}</dd>

                <dt>Explicação:</dt>
                <dd>{!! nl2br(e($reclamacao->explicacao_simplificada_ia)) !!}</dd>
            </dl>

            <hr class="card-divider">
            <button id="enviarIA" class="btn-primary">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Gerar/Analisar Texto
            </button>

            <div id="respostaIA" class="ai-response-box"></div>
        </div>
        <div class="card">
            <h3>Chat com a IA</h3>
            <div class="chat-window" id="chatWindow"></div>
            <div class="chat-input">
                <input type="text" id="chatInput" placeholder="Tire dúvidas sobre seu caso...">
                <button id="sendBtn" class="btn-primary">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>
        </div>
        <div class="card">
            <h2>Detalhes da Reclamação</h2>
            <dl class="details-list">
                <dt>Empresa:</dt>
                <dd>{{ $reclamacao->nome_empresa }}</dd>
                <dt>Descrição:</dt>
                <dd>{{ $reclamacao->descricao_problema }}</dd>
                <dt>Local:</dt>
                <dd>{{ $reclamacao->local_ocorrido }}</dd>
                <dt>Valor:</dt>
                <dd>R$ {{ number_format($reclamacao->valor_envolvido, 2, ',', '.') }}</dd>
            </dl>

            <hr class="card-divider">
            <h3>Gerenciar reclamação</h3>

            <form method="POST" action="{{ route('reclamacoes.atualizarStatus', ['reclamacao' => $reclamacao]) }}">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <h4>Alterar status:</h4>
                    <select name="status" class="form-control">
                        @foreach(App\Enums\StatusReclamacao::cases() as $statusEnum)
                        <option value="{{ $statusEnum->value }}" {{ $reclamacao->status === $statusEnum->value ? 'selected' : '' }}>
                            {{ $statusEnum->value }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Salvar
                </button>
            </form>
            <hr class="card-divider">
            <h4>Excluir solicitação</h4>
            <p>A exclusão de uma reclamação é permanente e não pode ser desfeita.</p>

            <form id="deleteForm" method="POST" action="{{ route('reclamacoes.destroy', $reclamacao) }}">
                @csrf
                @method('DELETE')
            </form>

            <button type="button" id="openDeleteModalBtn" class="btn-danger">
                <i class="fa-solid fa-trash-can"></i> Excluir
            </button>
        </div>
    </main>
</div>

<div id="deleteModal" class="modal-overlay">
    <div class="modal-dialog">
        <h3>Confirmar exclusão</h3>
        <p>Você tem certeza que deseja excluir esta reclamação? Esta ação é irreversível.</p>
        <div class="modal-actions">
            <button type="button" id="cancelDeleteBtn" class="btn-secondary">Cancelar</button>
            <button type="button" id="confirmDeleteBtn" class="btn-danger">Excluir</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const reclamacaoId = {{ $reclamacao->id }};
    const chatSendUrl = "{{ route('chat.enviar') }}";
    const chatHistoryUrl = "{{ route('chat.historico', $reclamacao) }}";
    const csrfToken = "{{ csrf_token() }}";

    function formatIAResponse(text) {
        if (!text) return "";
        return text.replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>").replace(/\n/g, "<br>");
    }

    async function sendChatMessage(text) {
        const payload = {
            pergunta: text,
            reclamacao_id: reclamacaoId
        };
        try {
            const res = await fetch(chatSendUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });
            if (!res.ok) throw new Error('Erro no servidor: ' + res.status);
            const data = await res.json();
            return data.resposta;
        } catch (e) {
            console.error('Erro:', e);
            return 'Desculpe, ocorreu um erro ao me comunicar com o servidor.';
        }
    }

    const enviarIaBtn = document.getElementById('enviarIA');
    if (enviarIaBtn) {
        enviarIaBtn.addEventListener('click', async () => {
            enviarIaBtn.disabled = true;
            enviarIaBtn.innerHTML = 'Analisando... <span class="spinner"></span>';
            const respostaIA = await sendChatMessage("GERAR_ANALISE_INICIAL");
            document.getElementById('respostaIA').innerHTML = formatIAResponse(respostaIA);
            enviarIaBtn.disabled = false;
            enviarIaBtn.innerHTML = '<i class="fa-solid fa-wand-magic-sparkles"></i> Analisar novamente';
            window.location.reload();
        });
    }

    const chatInput = document.getElementById('chatInput');
    const sendButton = document.getElementById('sendBtn');
    const chatWindow = document.getElementById('chatWindow');

    function pushMsg(from, text, type) {
        const div = document.createElement('div');
        div.className = `chat-message ${type === 'user' ? 'msg-user' : 'msg-ia'}`;
        const strong = document.createElement('strong');
        strong.textContent = from;
        const span = document.createElement('span');
        span.innerHTML = ` ${text}`;
        div.appendChild(strong);
        div.appendChild(span);
        chatWindow.appendChild(div);
        chatWindow.scrollTop = chatWindow.scrollHeight;
    }

    const handleSend = async () => {
        const text = chatInput.value.trim();
        if (!text) return;
        pushMsg('Você:', text, 'user');
        chatInput.value = '';
        sendButton.disabled = true;
        const respostaIA = await sendChatMessage(text);
        pushMsg('IA:', formatIAResponse(respostaIA), 'ia');
        sendButton.disabled = false;
        chatInput.focus();
    };

    if (sendButton) sendButton.addEventListener('click', handleSend);
    if (chatInput) chatInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') handleSend(); });

    async function carregarHistorico() {
        try {
            const res = await fetch(chatHistoryUrl);
            if (!res.ok) throw new Error("Falha ao buscar histórico");
            const historico = await res.json();
            chatWindow.innerHTML = '';
            historico.forEach(chat => {
                pushMsg('Você:', chat.pergunta, 'user');
                pushMsg('IA:', formatIAResponse(chat.resposta), 'ia');
            });
        } catch (e) {
            console.error(e);
            pushMsg('Sistema:', 'Não foi possível carregar o histórico do chat.', 'ia');
        }
    }

    const openModalBtn = document.getElementById('openDeleteModalBtn');
    const modal = document.getElementById('deleteModal');
    const cancelBtn = document.getElementById('cancelDeleteBtn');
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    const deleteForm = document.getElementById('deleteForm');

    if (openModalBtn) openModalBtn.addEventListener('click', () => modal.classList.add('visible'));
    const closeModal = () => modal.classList.remove('visible');
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    if (modal) modal.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });
    if (confirmBtn) confirmBtn.addEventListener('click', () => deleteForm.submit());

    carregarHistorico();
});
</script>
@endpush