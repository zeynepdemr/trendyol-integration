<?php

namespace App\Services;

use App\Libraries\TrendyolClient;

class TrendyolOrderService
{

    protected $client;
    public int $sellerId;


    public function __construct()
    {
        $this->client = new TrendyolClient;
        $this->sellerId = getenv('TRENDYOL_SUPPLIER_ID');

    }


    public function getOrders(){
        $endpoint = "/integration/order/sellers/{$this->sellerId}/orders";
        return $this->client->sendRequest($endpoint, 'GET');
    }



}
