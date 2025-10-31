<?php

namespace App\Services;

use App\Libraries\TrendyolClient;

class TrendyolProductService
{
    protected $client;
    public int $sellerId;

    public function __construct()
    {
        $this->client = new TrendyolClient();
        $this->sellerId = getenv('TRENDYOL_SUPPLIER_ID');

    }

    public function getProducts($page = 0, $size = 50)
    {
        $endpoint = "/integration/product/sellers/{$this->sellerId}/products?page={$page}&size={$size}"; 
        return $this->client->sendRequest($endpoint, 'GET');
    }
    
}

