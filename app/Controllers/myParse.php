<?php
$json = file_get_contents('products.json'); // JSON dosyasını oku
$products = json_decode($json, true); // PHP dizisine çevir

// Tüm ürünleri yazdır
foreach($products as $product) {
    echo $product['name'] . " - " . $product['price'] . " TL<br>";
}

/*echo "<h3>Stokta Olan Ürünler:</h3>";
foreach($products as $product) {
    if($product['in_stock']) {
        echo $product['name'] . " - " . $product['price'] . " TL<br>";
    }
}*/


?>
