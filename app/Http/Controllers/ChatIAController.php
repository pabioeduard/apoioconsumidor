<?php

namespace App\Http\Controllers;

use App\Models\ChatIA;
use App\Models\Reclamacao;
use App\Services\GeminiService; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class ChatIAController extends Controller
{
    public function listarHistorico(Reclamacao $reclamacao)
    {
        if ($reclamacao->consumidor_id !== Auth::id()) {
            return response()->json(['error' => 'Não autorizado'], 403);
        }
        
        $historico = $reclamacao->chats()->orderBy('created_at')->get(['pergunta', 'resposta']);
        
        return response()->json($historico);
    }

    public function enviarMensagem(Request $request)
    {
        $validated = $request->validate([
            'pergunta' => 'required|string',
            'reclamacao_id' => 'required|integer|exists:reclamacoes,id',
        ]);

        $reclamacao = Reclamacao::findOrFail($validated['reclamacao_id']);
        if ($reclamacao->consumidor_id !== Auth::id()) {
            return response()->json(['error' => 'Não autorizado'], 403);
        }

        $pergunta = $validated['pergunta'];
        $resposta = '';

        try {
            $instrucaoAnaliseInicial = "Sua tarefa é gerar uma resposta completa em duas seções obrigatórias:\n- [Seção 1: Texto da Reclamação]: Crie um texto formal e detalhado para a reclamação, pronto para ser enviado à empresa.\n- [Seção 2: Explicação dos Direitos do Consumidor]: Explique de forma clara quais artigos do CDC se aplicam a este caso.";
            $instrucaoChat = "Sua tarefa é responder diretamente à pergunta do usuário. Use o contexto da reclamação fornecido para dar uma resposta útil e precisa. Seja empático e conciso. Não gere as seções [Seção 1] ou [Seção 2].";
            
            $instrucaoSelecionada = $pergunta === "GERAR_ANALISE_INICIAL" ? $instrucaoAnaliseInicial : $instrucaoChat;
            $mensagemUsuario = $pergunta === "GERAR_ANALISE_INICIAL" ? "Gere a análise completa com base nos dados fornecidos." : $pergunta;

            $promptFinal = sprintf(
                "Persona e Contexto Fixo:\nVocê é \"ApoIA, seu Assistente de Defesa do Consumidor\". Seu objetivo é auxiliar consumidores brasileiros com base no Código de Defesa do Consumidor (CDC, Lei 8.078/90). Você não é um advogado e não deve dar conselhos legais, apenas explicações baseadas no CDC. Use Markdown para formatação (negrito com **texto**).\n\nInstrução da Tarefa Atual:\n%s\n\nDados da Reclamação para Contexto Completo:\n- Empresa: %s, Categoria: %s, Descrição: %s, Produtos/Serviços: %s, Local: %s, Valor: %s, Prejuízo: %s, Expectativa: %s, Data do ocorrido: %s, Contato prévio: %s, Protocolo: %s, Resposta da empresa: %s\n\nPergunta/Solicitação do Usuário:\n%s",
                $instrucaoSelecionada,
                $this->safe($reclamacao->nome_empresa),
                $this->safe($reclamacao->categoria),
                $this->safe($reclamacao->descricao_problema),
                $this->safe($reclamacao->produtos_servicos_envolvidos),
                $this->safe($reclamacao->local_ocorrido),
                $this->safeDouble($reclamacao->valor_envolvido),
                $this->safe($reclamacao->prejuizo),
                $this->safe($reclamacao->expectativa_consumidor),
                $this->safeDate($reclamacao->data_ocorrido),
                $this->safeBool($reclamacao->contato_previo_empresa),
                $this->safe($reclamacao->protocolo_empresa),
                $this->safe($reclamacao->resposta_empresa),
                $mensagemUsuario
            );

            $resposta = $this->gerarRespostaComRetentativa($promptFinal);

            if ($pergunta === "GERAR_ANALISE_INICIAL") {
                $textoGerado = $this->extrairSecao($resposta, "Seção 1: Texto da Reclamação");
                $explicacaoIA = $this->extrairSecao($resposta, "Seção 2: Explicação dos Direitos do Consumidor");
                
                $reclamacao->update([
                    'texto_gerado_reclamacao' => $textoGerado,
                    'explicacao_simplificada_ia' => $explicacaoIA,
                ]);
            }

            ChatIA::create([
                'reclamacao_id' => $reclamacao->id,
                'consumidor_id' => Auth::id(),
                'pergunta' => $pergunta,
                'resposta' => $resposta,
            ]);

            return response()->json(['resposta' => $resposta]);

        } catch (Exception $e) {
            return response()->json(['resposta' => "Erro ao consultar a IA: " . $e->getMessage()], 500);
        }
    }

    private function gerarRespostaComRetentativa(string $prompt, int $maxRetentativas = 3): string
    {
        $delay = 1;
        for ($i = 0; $i < $maxRetentativas; $i++) {
            try {
                return GeminiService::gerarResposta($prompt);
            } catch (Exception $e) {
                if (str_contains($e->getMessage(), "503") || str_contains($e->getMessage(), "UNAVAILABLE")) {
                    if ($i === $maxRetentativas - 1) {
                        throw new Exception("O modelo de IA está sobrecarregado. Tente mais tarde.", 0, $e);
                    }
                    sleep($delay);
                    $delay *= 2;
                } else {
                    throw $e;
                }
            }
        }
        throw new Exception("Não foi possível obter resposta da IA após $maxRetentativas tentativas.");
    }

    private function extrairSecao(string $resposta, string $marcador): string
    {
        $partes = explode("###", $resposta);
        foreach ($partes as $parte) {
            if (str_contains($parte, $marcador)) {
                return trim(str_replace($marcador, "", $parte));
            }
        }
        return '';
    }

    private function safe($val) { return $val ?? ''; }
    private function safeDouble($val) { return $val ? 'R$ ' . number_format($val, 2, ',', '.') : ''; }
    private function safeBool($val) { return $val ? 'Sim' : 'Não'; }
    private function safeDate($val) { return $val ? (new \DateTime($val))->format('d/m/Y') : ''; }
}