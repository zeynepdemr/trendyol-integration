<?php

namespace App\Services;

use App\Libraries\TrendyolClient;

class TrendyolCategoryService
{

    protected $client;
    public function __construct()
    {
        $this->client = new TrendyolClient();
    }


    public function getCategories()
    {
        $endpoint = "/integration/product/product-categories";
        return $this->client->sendRequest($endpoint, 'GET');
    }


    public function getCategoryAttributes($categoryId)
    {
        $endpoint = "/integration/product/product-categories/$categoryId/attributes";
        return $this->client->sendRequest($endpoint, 'GET');
    }
}
