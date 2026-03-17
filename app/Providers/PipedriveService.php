<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;

class PipedriveService
{
    protected string $apiToken;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiToken = config('services.pipedrive.token');
        $this->baseUrl = config('services.pipedrive.url');
    }

    public function createOrganization(array $data): array
    {
        $response = Http::post("{$this->baseUrl}/organizations?api_token={$this->apiToken}", $data);
        return $response->json();
    }

    public function createPerson(array $data): array
    {
        $response = Http::post("{$this->baseUrl}/persons?api_token={$this->apiToken}", $data);
        return $response->json();
    }
}
