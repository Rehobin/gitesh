<?php
session_start();

if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
}

$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Your Cart</h1>
    <?php if (!empty($_SESSION['cart'])): ?>
        <table>
            <tr>
                <th>Product</th>
                <th>Price (₹)</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
            <?php foreach ($_SESSION['cart'] as $id => $item): 
                $item_total = $item['price'] * $item['quantity'];
                $total += $item_total;
            ?>
            <tr>
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['price']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo $item_total; ?></td>
                <td><a href="cart.php?remove=<?php echo $id; ?>" class="btn">Remove</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <h2>Grand Total: ₹<?php echo $total; ?></h2>
        <a href="index.php" class="btn">Continue Shopping</a>
    <?php else: ?>
        <p>Your cart is empty.</p>
        <a href="index.php" class="btn">Shop Now</a>
    <?php endif; ?>
</body>
</html>
