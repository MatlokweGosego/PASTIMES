<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : 0;

$sql = "SELECT o.*, a.street_address, a.city, a.postal_code 
        FROM tblOrder o 
        JOIN tblAddress a ON o.delivery_address_id = a.address_id 
        WHERE o.order_id = $order_id AND o.buyer_id = {$_SESSION['user_id']}";
$order = $conn->query($sql)->fetch_assoc();

if(!$order) {
    header("Location: ../user/orders.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation - Pastimes</title>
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
                <a href="../user/login.php?logout=1">Logout</a>
            </div>
        </nav>
    </header>

    <main style="max-width: 800px; margin: 3rem auto; padding: 0 2rem; text-align: center;">
        <div class="success-message" style="font-size: 1.2rem; padding: 1rem;">
            ✓ Thank you for your order!
        </div>
        
        <h2>Order Confirmation</h2>
        <p>Your order has been placed successfully.</p>
        
        <div style="background: #f9f9f9; padding: 1.5rem; border-radius: 10px; text-align: left; margin-top: 1rem;">
            <p><strong>Order Number:</strong> #<?php echo $order['order_id']; ?></p>
            <p><strong>Order Date:</strong> <?php echo date('F j, Y g:i A', strtotime($order['order_date'])); ?></p>
            <p><strong>Total Amount:</strong> R <?php echo number_format($order['total_amount'], 2); ?></p>
            <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>
            <p><strong>Delivery Address:</strong><br>
            <?php echo $order['street_address'] . '<br>' . $order['city'] . ', ' . $order['postal_code']; ?></p>
        </div>
        
        <p style="margin-top: 2rem;">
            <a href="../user/orders.php" class="btn-primary">View My Orders</a>
            <a href="../shop/products.php" class="btn-secondary">Continue Shopping</a>
        </p>
    </main>

    <footer>
        <p>&copy; 2026 Pastimes | <a href="../support/about.php">About</a> | <a href="../support/contact.php">Contact</a> | <a href="../support/faq.php">FAQ</a></p>
    </footer>
</body>
</html>