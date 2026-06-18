<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items
$cart_items = $conn->query("SELECT c.*, p.brand, p.price, p.product_id, p.seller_id 
                            FROM tblCartItem c 
                            JOIN tblProduct p ON c.product_id = p.product_id 
                            WHERE c.user_id = $user_id");
$total = 0;
while($item = $cart_items->fetch_assoc()) {
    $total += $item['price'] * $item['quantity'];
}
$cart_items->data_seek(0);

// Get user addresses
$addresses = $conn->query("SELECT * FROM tblAddress WHERE user_id = $user_id");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address_id = $_POST['address_id'];
    $payment_method = $_POST['payment_method'];
    
    // Create order
    $shipping = 99;
    $grand_total = $total + $shipping;
    
    $sql = "INSERT INTO tblOrder (buyer_id, total_amount, delivery_address_id, payment_method, order_status, payment_status) 
            VALUES ($user_id, $grand_total, $address_id, '$payment_method', 'pending', 'pending')";
    $conn->query($sql);
    $order_id = $conn->insert_id;
    
    // Add order items
    $cart_items->data_seek(0);
    while($item = $cart_items->fetch_assoc()) {
        $conn->query("INSERT INTO tblOrderItem (order_id, product_id, quantity, price_at_time) 
                      VALUES ($order_id, {$item['product_id']}, {$item['quantity']}, {$item['price']})");
        
        // Mark product as sold
        $conn->query("UPDATE tblProduct SET product_status = 'sold' WHERE product_id = {$item['product_id']}");
    }
    
    // Clear cart
    $conn->query("DELETE FROM tblCartItem WHERE user_id = $user_id");
    
    header("Location: confirmation.php?order_id=$order_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Pastimes</title>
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

    <main style="max-width: 1000px; margin: 2rem auto; padding: 0 2rem;">
        <h2>CHECKOUT - STEP 1 OF 2</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Delivery Address -->
            <div>
                <h3>DELIVERY ADDRESS</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Select Address:</label>
                        <?php if($addresses->num_rows > 0): ?>
                            <?php while($addr = $addresses->fetch_assoc()): ?>
                            <div style="margin: 0.5rem 0;">
                                <label>
                                    <input type="radio" name="address_id" value="<?php echo $addr['address_id']; ?>" required>
                                    <strong><?php echo ucfirst($addr['address_type']); ?></strong><br>
                                    <?php echo $addr['street_address']; ?><br>
                                    <?php echo $addr['city'] . ', ' . $addr['postal_code']; ?>
                                </label>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p>No saved addresses. <a href="../user/addresses.php">Add an address</a></p>
                        <?php endif; ?>
                    </div>
                    
                    <h3>PAYMENT METHOD</h3>
                    <div class="form-group">
                        <select name="payment_method" required>
                            <option value="Credit Card">Credit/Debit Card</option>
                            <option value="PayPal">PayPal</option>
                            <option value="EFT">EFT / Bank Transfer</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn-primary">PLACE ORDER</button>
                </form>
            </div>
            
            <!-- Order Summary -->
            <div style="background: #f9f9f9; padding: 1rem; border-radius: 10px;">
                <h3>ORDER SUMMARY</h3>
                <?php while($item = $cart_items->fetch_assoc()): ?>
                <div style="display: flex; justify-content: space-between; margin: 0.5rem 0;">
                    <span><?php echo $item['brand']; ?> x<?php echo $item['quantity']; ?></span>
                    <span>R <?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
                <?php endwhile; ?>
                <hr>
                <div style="display: flex; justify-content: space-between; margin: 0.5rem 0;">
                    <span>Subtotal</span>
                    <span>R <?php echo number_format($total, 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Shipping</span>
                    <span>R 99.00</span>
                </div>
                <hr>
                <div style="display: flex; justify-content: space-between; font-weight: bold;">
                    <span>TOTAL</span>
                    <span>R <?php echo number_format($total + 99, 2); ?></span>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Pastimes | <a href="../support/about.php">About</a> | <a href="../support/contact.php">Contact</a> | <a href="../support/faq.php">FAQ</a></p>
    </footer>
</body>
</html>