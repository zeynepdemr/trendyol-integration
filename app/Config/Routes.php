<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
/*
$routes->get('/', 'Home::index');
*/
//$routes->get('trendyol', 'TrendyolTestController::index');

$routes->get('/api/trendyol/test/orders', 'TrendyolTestController::testOrders');
$routes->get('/api/trendyol/test/product/product-categories', 'TrendyolTestController::testCategories');
$routes->get('/api/trendyol/test/products', 'TrendyolTestController::testProducts');
$routes->get('/api/trendyol/test/product/product-categories/(:num)/attributes', 'TrendyolTestController::getCategoryAttributes/$1');