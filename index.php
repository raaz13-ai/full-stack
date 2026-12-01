<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
      
    ?>
    <?php

$categories = ["Laptops", "Phones", "Accessories", "Audio"];
echo "<h2>exercise 1: categories</h2>";

foreach ($categories as $category) {
    echo $category . "<br>";
}
echo "<h2>exercise 2: associative array</h2>";

$product = [
    "name"  => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

echo "Product Name: " . $product["name"] . "<br>";
echo "Price: Rs. " . $product["price"] . "<br>";
echo "Stock: " . $product["stock"];

echo "<h2>exercise 3: Multi-dimensional Array</h2>";

$product = [
    "name"  => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

echo "Product Name: " . $product["name"] . "<br>";
echo "Price: Rs. " . $product["price"] . "<br>";
echo "Stock: " . $product["stock"];

echo "<h2>exercise 4: simple product list</h2>";
$products = [
    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
    ["id" => 103, "name" => "Laptop", "category" => "Laptops", "price" => 75000, "stock" => 8],
    ["id" => 104, "name" => "Smartphone", "category" => "Phones", "price" => 28000, "stock" => 15],
    ["id" => 105, "name" => "Bluetooth Speaker", "category" => "Audio", "price" => 4500, "stock" => 10]
];

foreach ($products as $product) {
    echo "Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br><br>";
}
echo "<h2>exercise 5:  In-built array functions</h2>";

$expensiveProducts = array_filter($products, function ($product) {
    return $product["price"] > 500;
});

foreach ($expensiveProducts as $product) {
    echo $product["name"] . " - Rs. " . $product["price"] . "<br>";
}
echo "<h2>exercise 6: filter that selects products </h2>";
$lowStockProducts = array_filter($products, function ($product) {
    return $product["stock"] < 10;
});

foreach ($lowStockProducts as $product) {
    echo $product["name"] . " - Stock: " . $product["stock"] . "<br>";
}
echo "<h2>exercise 7: Use array_map() </h2>";

$productNames = array_map(function ($product) {
    return $product["name"];
}, $products);

foreach ($productNames as $name) {
    echo $name . "<br>";
}

echo "<h2>exercise 8: Use array_map() </h2>";

$productDisplay = array_map(function ($product) {
    return $product["name"] . " - Rs. " . $product["price"];
}, $products);

foreach ($productDisplay as $item) {
    echo $item . "<br>";
}
echo "<h2>exercise 9: Use array_reduce() </h2>";

$totalValue = array_reduce($products, function ($total, $product) {
    return $total + ($product["price"] * $product["stock"]);
}, 0);

echo "Total Stock Value: Rs. " . $totalValue;

echo "<h2>exercise 10: to count how many products  </h2>";

$productCount = array_reduce($products, function ($count, $product) {
    return ($product["stock"] > 0) ? $count + 1 : $count;
}, 0);

echo "Number of products in stock: " . $productCount;

echo "<h2>exercise 11: to count how many products  </h2>";

$reversedProducts = array_reverse($products);

echo "<h3>Reversed Catalogue</h3>";

foreach ($reversedProducts as $product) {
    echo $product["name"] . " - " . $product["category"] . "<br>";
}

echo "<h2>exercise 12: Create a function called formatPrice()  </h2>";

function formatPrice($price)
{
    return "Rs. " . $price;
}

foreach ($products as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}

echo "<h2>exercise 13: Create a function called getProductsUnderPrice()  </h2>";

function getProductsUnderPrice($products, $maxPrice)
{
    return array_filter($products, function ($product) use ($maxPrice) {
        return $product["price"] <= $maxPrice;
    });
}

$affordableProducts = getProductsUnderPrice($products, 1000);

foreach ($affordableProducts as $product) {
    echo $product["name"] . " - Rs. " . $product["price"] . "<br>";
}

?>
</body>
</html>
