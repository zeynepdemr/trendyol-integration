<?php
namespace App\Controllers;

use App\Services\TrendyolCategoryService;
use App\Services\TrendyolOrderService;
use App\Services\TrendyoLStockService;
use App\Services\TrendyolPriceService;
use App\Services\TrendyolProductService;
use CodeIgniter\RESTful\ResourceController;

class TrendyolTestController extends ResourceController
{
    protected TrendyolStockService $stockService;
    protected TrendyolPriceService $priceService;
    protected TrendyolOrderService $orderService;
    protected TrendyolCategoryService $categoryService;
    protected TrendyolProductService $productService;

    public function __construct()
    {
        $this->stockService = new TrendyolStockService();
        $this->priceService = new TrendyolPriceService();
        $this->productService = new TrendyolProductService();
        $this->categoryService = new TrendyolCategoryService();
        $this->orderService = new TrendyolOrderService();
    }


    public function testProducts()
    {
        $products = $this->productService->getProducts();
        return $this->respond($products, 200);
        # return $this->response->setJSON($products);
    }

    public function testOrders()
    {
        $orders=$this->orderService->getOrders();
        return $this->respond($orders, 200);
    }

    public function testCategories()
    {
        $categories=$this->categoryService->getCategories();
        return $this->respond($categories, 200);
    }

    public function getCategoryAttributes($categoryId)
    {
        $categoryAttributes= $this->categoryService->getCategoryAttributes($categoryId);
        return $this->respond($categoryAttributes, 200);
    }

    public function updateStock()
    {
        $items = [
            [
                'barcode' => '8691234567890',
                'quantity' => 50,
                'stockCode' => 'ABC001'
            ]
        ];
        $res = $this->stockService->updateStock($items);
        return $this->response->setJSON($res);
    }

    public function updatePrice()
    {
        $items = [
            [
                'barcode' => '8691234567890',
                'salePrice' => 120.50,
                'listPrice' => 130.00
            ]
        ];
        $res = $this->priceService->updatePrice($items);
        return $this->response->setJSON($res);
    }

    public function updatePriceAndStockTogether()
    {
        $items = [
            [
                'barcode' => '8691234567890',
                'quantity' => 30,
                'salePrice' => 115.00,
                'listPrice' => 125.00
            ]
        ];

        $res = $this->priceService->updatePrice($items);
        return $this->response->setJSON($res);
    }
}
