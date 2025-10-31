<?php
namespace App\Services;

use App\Libraries\TrendyolClient;

class TrendyolStockService
{
    protected TrendyolClient $client;

    public function __construct()
    {
        $this->client = new TrendyolClient();
    }

    
    public function updateStock(array $items): array
    {
        $mapped = [];
        foreach ($items as $item) {
            $mappedItem = [
                'barcode' => $item['barcode'],
                'quantity' => $item['quantity'],
            ];
            if (isset($item['stockCode'])) {
                $mappedItem['stockCode'] = $item['stockCode'];
            }

            $mapped[] = $mappedItem;
        }

        return $this->client->updatePriceInventory($mapped);
    }
}
