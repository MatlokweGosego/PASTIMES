<?php
session_start();
include '../DBConn.php';

// Check admin authentication
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle logout
if(isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Get stats for dashboard
$stats = [];
$stats['users'] = $conn->query("SELECT COUNT(*) as c FROM tblUser")->fetch_assoc()['c'];
$stats['pending_users'] = $conn->query("SELECT COUNT(*) as c FROM tblUser WHERE user_status = 'pending'")->fetch_assoc()['c'];
$stats['products'] = $conn->query("SELECT COUNT(*) as c FROM tblProduct")->fetch_assoc()['c'];
$stats['pending_products'] = $conn->query("SELECT COUNT(*) as c FROM tblProduct WHERE product_status = 'pending'")->fetch_assoc()['c'];
$stats['orders'] = $conn->query("SELECT COUNT(*) as c FROM tblOrder")->fetch_assoc()['c'];
$total_sales_result = $conn->query("SELECT SUM(total_amount) as total FROM tblOrder WHERE payment_status = 'paid'");
$stats['total_sales'] = $total_sales_result ? $total_sales_result->fetch_assoc()['total'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Pastimes</title>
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
                <a href="../index.php">View Site</a>
                <a href="?logout=1" style="color: #ff9999;">Logout</a>
            </div>
        </nav>
    </header>

    <main style="max-width: 1200px; margin: 2rem auto; padding: 0 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Admin Dashboard</h2>
            <p>Welcome, <strong><?php echo $_SESSION['admin_name']; ?></strong>!</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin: 2rem 0;">
            <div style="background: #f9f9f9; padding: 1rem; text-align: center; border-radius: 10px;">
                <h3><?php echo $stats['users']; ?></h3>
                <p>Total Users</p>
                <?php if($stats['pending_users'] > 0): ?>
                    <small style="color: #e74c3c;"><?php echo $stats['pending_users']; ?> pending verification</small>
                <?php endif; ?>
            </div>
            <div style="background: #f9f9f9; padding: 1rem; text-align: center; border-radius: 10px;">
                <h3><?php echo $stats['products']; ?></h3>
                <p>Total Products</p>
                <?php if($stats['pending_products'] > 0): ?>
                    <small style="color: #e74c3c;"><?php echo $stats['pending_products']; ?> pending approval</small>
                <?php endif; ?>
            </div>
            <div style="background: #f9f9f9; padding: 1rem; text-align: center; border-radius: 10px;">
                <h3><?php echo $stats['orders']; ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div style="background: #2c3e50; color: white; padding: 1.5rem; border-radius: 10px;">
                <h3>Total Sales Revenue</h3>
                <h2 style="font-size: 2rem;">R <?php echo number_format($stats['total_sales'] ?? 0, 2); ?></h2>
            </div>
            <div style="background: #f9f9f9; padding: 1.5rem; border-radius: 10px;">
                <h3>Quick Actions</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin: 0.5rem 0;">📋 <a href="verify.php">Verify Pending Sellers (<?php echo $stats['pending_users']; ?>)</a></li>
                    <li style="margin: 0.5rem 0;">✓ <a href="listings.php">Approve Product Listings (<?php echo $stats['pending_products']; ?>)</a></li>
                    <li style="margin: 0.5rem 0;">👥 <a href="users.php">Manage All Users</a></li>
                    <li style="margin: 0.5rem 0;">📊 <a href="reports.php">View Sales Reports</a></li>
                </ul>
            </div>
        </div>
        
        <div style="margin-top: 2rem; background: #f0f0f0; padding: 1rem; border-radius: 10px;">
            <h3>Recent System Activity</h3>
            <table class="data-table">
                <tr><th>Type</th><th>Count</th><th>Action Needed</th></tr>
                <tr><td>Pending User Verifications</td><td><?php echo $stats['pending_users']; ?></td><td><a href="verify.php">Verify Now</a></td></tr>
                <tr><td>Pending Product Approvals</td><td><?php echo $stats['pending_products']; ?></td><td><a href="listings.php">Approve Now</a></td></tr>
            </table>
        </div>
    </main>
</body>
</html>