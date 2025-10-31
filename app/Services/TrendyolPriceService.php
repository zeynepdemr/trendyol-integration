<?php

namespace App\Services;

use App\Libraries\TrendyolClient;

class TrendyolPriceService{

    protected TrendyolClient $client;

public function __construct() {
    $this->client = new TrendyolClient();
}

public function updatePrice(array $items) : array {

    $mapped =[];

  foreach($items as $item){

    $mappedItem=[
        'barcode'=> $item['barcode'],
        'salePrice' => $item['salePrice'],
        'listPrice' => $item['listPrice'],
    ];

    if (isset($item['quantity'])) {
        $mappedItem['quantity'] = $item['quantity'];
    }
    $mapped[] = $mappedItem;
}
return $this -> client -> updatePriceInventory($mapped);

}

}

?>