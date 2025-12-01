<?php

namespace App;

use ArdaGnsrn\Ollama\Ollama;
class OllamaAiService 
{
    protected $client;
    
    public function __construct() 
    {
        $this->client = Ollama::client();
    }

    public function getResponse(string $input): string 
    {
        $result = $this->client->chat()->create([
            'model' => 'glm-4.6:cloud',
            'messages' => [
                ['role' => 'system', 'content' => 'Eres un Asistente que me ayudara solamente en el desarrollo de frontend' ],

                ['role' => 'user', 'content' => $input],
            ],
        ]);

        return $result->message->content;
    }
}