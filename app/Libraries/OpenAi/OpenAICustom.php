<?php

namespace App\Libraries\OpenAi;

use GuzzleHttp\Client;

class OpenAICustom
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://api.openai.com',
            'headers' => [
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    public function generateText($prompt)
    {
        // GTP-4
        // $response = $this->client->post('/v1/engines/davinci-codex/completions', [
        //     'json' => [
        //         'prompt' => $prompt,
        //         'max_tokens' => 150,
        //     ]
        // ]);

        // GTP-3
        $response = $this->client->post('/v1/engines/davinci/completions', [
            'json' => [
                'prompt' => $prompt,
                'max_tokens' => 150,
            ]
        ]);

        return json_decode($response->getBody(), true);
    }
}
