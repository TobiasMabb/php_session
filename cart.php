<?php
session_start();

// Create cart if not existing
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add an item to cart
if (isset($_POST['item'])) {
    $_SESSION['cart'][] = $_POST['item'];
}
?>
<!DOCTYPE html>
<html>
<body>

<h2>Shopping Cart</h2>

<form method="POST">
    <select name="item">
        <option value="Laptop">Laptop</option>
        <option value="Headphones">Headphones</option>
        <option value="Keyboard">Keyboard</option>
    </select>
    <button type="submit">Add to Cart</button>
</form>

<h3>Items in your cart:</h3>
<ul>
<?php
foreach ($_SESSION['cart'] as $c) {
    echo "<li>$c</li>";
}
?>
</ul>

</body>
</html>
