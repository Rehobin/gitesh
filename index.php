<?php
session_start();

$products = [
    1 => ["name" => "Laptop", "price" => 55000],
    2 => ["name" => "Headphones", "price" => 2000],
    3 => ["name" => "Smartphone", "price" => 30000],
    4 => ["name" => "Keyboard", "price" => 1200]
];

if (isset($_GET['add'])) {
    $id = $_GET['add'];
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity']++;
    } else {
        $_SESSION['cart'][$id] = [
            "name" => $products[$id]["name"],
            "price" => $products[$id]["price"],
            "quantity" => 1
        ];
    }
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Product List</h1>
    <div class="products">
        <?php foreach ($products as $id => $p): ?>
            <div class="product">
                <h3><?php echo $p["name"]; ?></h3>
                <p>₹<?php echo $p["price"]; ?></p>
                <a href="index.php?add=<?php echo $id; ?>" class="btn">Add to Cart</a>
            </div>
        <?php endforeach; ?>
    </div>
    <a href="cart.php" class="cart-link">Go to Cart</a>
</body>
</html>
