<?php

declare(strict_types=1);

namespace App;

use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class ModIo
{
    private const int GAME_ID = 306;
    
    private ?HttpClientInterface $client = null;
    private string $token = '';
    private bool $loggingEnabled = false;
    
    public function __construct(string $token, bool $loggingEnabled = false)
    {
        $this->token = $token;
        $this->loggingEnabled = $loggingEnabled;
    }
    
    protected function initClient(): void
    {
        if ($this->client) {
            return;
        }
        
        $this->client = HttpClient::create([
            'base_uri' => 'https://g-' . static::GAME_ID . '.modapi.io',
            'verify_peer' => false,
            'verify_host' => false,
            'timeout' => 10,
            'max_redirects' => 10,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->token,
                'Accept' => 'application/json',
                'X-Modio-Platform' => 'windows',
            ],
        ]);
    }

    public function getModInfo(int $id): ?Mod
    {
        $this->initClient();
        
        $response = $this->client->request(
            'GET',
            '/v1/games/' . static::GAME_ID . "/mods/{$id}",
        );

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw new \Exception(
                'Failed to fetch mod info: ' . $response->getStatusCode() . ' ' . $response->getContent()
            );
        }
        
        $this->logModInfo($id, $response);

        return Mod::fromJson($response->getContent());
    }
    
    protected function logModInfo(int $id, ResponseInterface $response): void
    {
        if (!$this->loggingEnabled) {
            return;
        }
        
        // in order to save it pretty printed, we need decode and re-encode
        
        $decoded = json_decode(
            json: $response->getContent(),
            associative: true,
            flags: JSON_THROW_ON_ERROR,    
        );
        
        $encoded = json_encode(
            value: $decoded, 
            flags: JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT,
        );
        
        file_put_contents(BASE_PATH . '/tmp/' . $id . '.json', $encoded);
    }
}
