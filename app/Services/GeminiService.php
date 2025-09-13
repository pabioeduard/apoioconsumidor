<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    private string $apiKey;
    private string $endpoint;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
        $this->endpoint = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$this->apiKey}";
    }

    /**
     * Gera uma resposta a partir da pergunta fornecida.
     *
     * @param string $pergunta
     * @return string
     * @throws \Exception
     */
    public function gerarResposta(string $pergunta): string
    {
        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $pergunta]
                    ]
                ]
            ]
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($this->endpoint, $payload);

        if (!$response->ok()) {
            throw new \Exception("Erro na API Gemini: HTTP {$response->status()} - {$response->body()}");
        }

        $data = $response->json();

        if (!empty($data['candidates'][0]['content']['parts'][0]['text'])) {
            return $data['candidates'][0]['content']['parts'][0]['text'];
        }

        return "Nenhuma resposta encontrada.";
    }
}
