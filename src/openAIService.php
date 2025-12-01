<?php

namespace App;

use OpenAI;
class openAIService
    
{
    protected $client;

    public function __construct()
    {
        $apiKey = getenv('API_KEY') ?: $_ENV['API_KEY'] ?? '';

        if (empty($apiKey)){
            throw new \Exception('API Key de OpenAI no configurada');
        }
        $this->client= OpenAI::client($apiKey);    
    }

    public function getResponse(string $input): string 
    {
        $result = $this->client->chat()->create([
            'model' => 'gpt-5.1',
            'messages' => [
                ['role' => 'user', 'content' => $input],
            ],
        ]);

        return $result['choices'][0]['message']['content'];
    }
  public function getImageResponse(string $text, string $imagePath): string
{
    // Extraer texto de la imagen con OCR
    $ocrText = trim(shell_exec("tesseract " . escapeshellarg($imagePath) . " stdout"));

    // Combinar con cualquier texto adicional del usuario
    $prompt = $text;
    if (!empty($ocrText)) {
        $prompt .= "\n\nTexto extraído de la imagen:\n" . $ocrText;
    }

    // Enviar al modelo usando getResponse (texto normal)
    return $this->getResponse($prompt);

}
}