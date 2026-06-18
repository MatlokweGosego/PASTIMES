<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total = 0;

// Handle update quantity
if(isset($_POST['update'])) {
    foreach($_POST['quantity'] as $item_id => $qty) {
        $qty = max(1, intval($qty));
        $conn->query("UPDATE tblCartItem SET quantity = $qty WHERE cart_item_id = $item_id AND user_id = $user_id");
    }
    header("Location: cart.php");
    exit();
}

// Handle remove item
if(isset($_GET['remove'])) {
    $item_id = $_GET['remove'];
    $conn->query("DELETE FROM tblCartItem WHERE cart_item_id = $item_id AND user_id = $user_id");
    header("Location: cart.php");
    exit();
}

$cart_items = $conn->query("SELECT c.*, p.brand, p.size, p.price, p.product_id 
                            FROM tblCartItem c 
                            JOIN tblProduct p ON c.product_id = p.product_id 
                            WHERE c.user_id = $user_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart - Pastimes</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo"><h1>PASTIMES</h1></div>
            <div class="nav-links">
                <a href="../index.php">Home</a>
                <a href="../shop/products.php">Shop</a>
                <a href="../user/dashboard.php">Dashboard</a>
                <a href="../cart/cart.php">Cart</a>
                <a href="../user/login.php?logout=1">Logout</a>
            </div>
        </nav>
    </header>

    <main style="max-width: 1200px; margin: 2rem auto; padding: 0 2rem;">
        <h2>Shopping Cart</h2>
        
        <form method="POST">
            <table class="data-table">
                <thead>
                    <tr><th>Product</th><th>Size</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                    <?php if($cart_items->num_rows > 0): ?>
                        <?php while($item = $cart_items->fetch_assoc()): 
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td><?php echo $item['brand']; ?></td>
                            <td><?php echo $item['size']; ?></td>
                            <td>R <?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <input type="number" name="quantity[<?php echo $item['cart_item_id']; ?>]" 
                                       value="<?php echo $item['quantity']; ?>" min="1" style="width: 60px;">
                            </td>
                            <td>R <?php echo number_format($subtotal, 2); ?></td>
                            <td><a href="?remove=<?php echo $item['cart_item_id']; ?>" style="color: red;">Remove</a></td>
                        </tr>
                        <?php endwhile; ?>
                        <tr>
                            <td colspan="4" style="text-align: right;"><strong>Total:</strong></td>
                            <td colspan="2"><strong>R <?php echo number_format($total, 2); ?></strong></td>
                        </tr>
                    <?php else: ?>
                        <tr><td colspan="6">Your cart is empty. <a href="../shop/products.php">Continue shopping</a></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <?php if($cart_items->num_rows > 0): ?>
                <button type="submit" name="update" class="btn-secondary">Update Cart</button>
                <a href="checkout.php" class="btn-primary">Proceed to Checkout</a>
            <?php endif; ?>
        </form>
    </main>

    <footer>
        <p>&copy; 2026 Pastimes | <a href="../support/about.php">About</a> | <a href="../support/contact.php">Contact</a> | <a href="../support/faq.php">FAQ</a></p>
    </footer>
</body>
</html>