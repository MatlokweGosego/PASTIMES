<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$orders = $conn->query("SELECT o.*, u.full_name as buyer_name 
                        FROM tblOrder o 
                        JOIN tblUser u ON o.buyer_id = u.user_id 
                        ORDER BY o.order_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Management - Pastimes Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header style="background: #c0392b;">
        <nav>
            <div class="logo"><h1>PASTIMES ADMIN</h1></div>
            <div class="nav-links">
                <a href="index.php">Dashboard</a>
                <a href="users.php">Users</a>
                <a href="verify.php">Verify Sellers</a>
                <a href="listings.php">Listings</a>
                <a href="orders.php">Orders</a>
                <a href="reports.php">Reports</a>
                <a href="messages.php">Messages</a>
            </div>
        </nav>
    </header>

    <main style="max-width: 1200px; margin: 2rem auto; padding: 0 2rem;">
        <h2>Order Management</h2>
        
        <table class="data-table">
            <thead>
                <tr><th>Order ID</th><th>Buyer</th><th>Date</th><th>Total</th><th>Status</th><th>Payment</th></tr>
            </thead>
            <tbody>
                <?php while($order = $orders->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $order['order_id']; ?></td>
                    <td><?php echo $order['buyer_name']; ?>记
                    <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?>记
                    <td>R <?php echo number_format($order['total_amount'], 2); ?>记
                    <td><?php echo ucfirst($order['order_status']); ?>记
                    <td><?php echo ucfirst($order['payment_status']); ?>记
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>