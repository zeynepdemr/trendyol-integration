<?php

namespace App\Libraries;

class TrendyolClient
{
    protected string $apiUsername;
    protected string $apiPassword;
    public int|string $sellerId;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiUsername = getenv('TRENDYOL_USERNAME');
        $this->apiPassword = getenv('TRENDYOL_PASSWORD');
        $this->sellerId = getenv('TRENDYOL_SUPPLIER_ID');
        $this->baseUrl = getenv('TRENDYOL_BASE_URL');
        // production: 'https://api.trendyol.com'
        // test ortam: 'https://stageapi.trendyol.com/sapigw'
    }

    public function sendRequest(string $endpoint, string $method = 'GET', ?array $payload = null): array
    {
        $url = rtrim($this->baseUrl, '/') . $endpoint;

        $ch = curl_init($url);

        $authString = base64_encode("{$this->apiUsername}:{$this->apiPassword}");

        $headers = [
            'Content-Type: application/json',
            "Authorization: Basic {$authString}",
            "User-Agent: PostmanRuntime/7.49.0"
        ];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_ENCODING       => "", 
        ]);

        if ($method !== 'GET' && in_array($method, ['POST', 'PUT', 'DELETE'])) {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            $body = $payload !== null ? json_encode($payload, JSON_UNESCAPED_UNICODE) : '';
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);

        $decoded = null;
        if ($response !== false && !empty($response)) {
            $decoded = json_decode($response, true);
        }

        return $decoded;
    }

    public function updatePriceInventory(array $items): array
    {
        $endpoint = "/integration/inventory/sellers/{$this->sellerId}/products/price-and-inventory";
        $payload  = ['items' => $items];

        return $this->sendRequest($endpoint, 'POST', $payload);
    }

   
}