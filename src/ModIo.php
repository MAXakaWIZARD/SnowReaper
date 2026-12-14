<?php

declare(strict_types=1);

namespace App;

use RuntimeException;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ModIo
{
    private const int GAME_ID = 306;
    
    private ?HttpClientInterface $client = null;
    private string $token;
    private string $installDir;
    private bool $loggingEnabled;
    
    public function __construct(
        string $token,
        string $installDir = '',
        bool $loggingEnabled = false
    ) {
        $this->token = $token;
        $this->installDir = $installDir;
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
        
        $mod = Mod::fromJson($response->getContent());
        
        if ($this->loggingEnabled) {
            $mod->writeMeta(BASE_PATH . "/tmp/{$id}.json");
        }
        
        return $mod;
    }

    public function getInstallDir(int $id): string
    {
        return $this->installDir . DIRECTORY_SEPARATOR . $id;
    }

    public function isInstalled(int $id): bool
    {
        if (!$this->installDir || !is_dir($this->installDir)) {
            throw new RuntimeException('Install directory does not exist');
        }
        
        $metaPath = $this->getInstallDir($id) . DIRECTORY_SEPARATOR . 'modio.json';
        
        return file_exists($metaPath);
    }
}
