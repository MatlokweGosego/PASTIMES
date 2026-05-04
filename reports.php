<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$total_users = $conn->query("SELECT COUNT(*) as c FROM tblUser")->fetch_assoc()['c'];
$total_sellers = $conn->query("SELECT COUNT(*) as c FROM tblUser WHERE user_role = 'seller'")->fetch_assoc()['c'];
$total_products = $conn->query("SELECT COUNT(*) as c FROM tblProduct")->fetch_assoc()['c'];
$total_orders = $conn->query("SELECT COUNT(*) as c FROM tblOrder")->fetch_assoc()['c'];
$total_sales = $conn->query("SELECT SUM(total_amount) as total FROM tblOrder WHERE payment_status = 'paid'")->fetch_assoc()['total'];

$monthly_sales = $conn->query("SELECT DATE_FORMAT(order_date, '%Y-%m') as month, SUM(total_amount) as total 
                               FROM tblOrder WHERE payment_status = 'paid' 
                               GROUP BY DATE_FORMAT(order_date, '%Y-%m') 
                               ORDER BY month DESC LIMIT 6");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports - Pastimes Admin</title>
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
            </div>
        </nav>
    </header>

    <main style="max-width: 1200px; margin: 2rem auto; padding: 0 2rem;">
        <h2>Sales Reports</h2>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin: 2rem 0;">
            <div style="background: #f9f9f9; padding: 1rem; text-align: center; border-radius: 10px;">
                <h3><?php echo $total_users; ?></h3>
                <p>Total Users</p>
            </div>
            <div style="background: #f9f9f9; padding: 1rem; text-align: center; border-radius: 10px;">
                <h3><?php echo $total_sellers; ?></h3>
                <p>Sellers</p>
            </div>
            <div style="background: #f9f9f9; padding: 1rem; text-align: center; border-radius: 10px;">
                <h3><?php echo $total_products; ?></h3>
                <p>Total Products</p>
            </div>
            <div style="background: #f9f9f9; padding: 1rem; text-align: center; border-radius: 10px;">
                <h3><?php echo $total_orders; ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
        
        <div style="background: #2c3e50; color: white; padding: 1.5rem; text-align: center; border-radius: 10px; margin: 2rem 0;">
            <h3>Total Revenue</h3>
            <h2 style="font-size: 3rem;">R <?php echo number_format($total_sales ?? 0, 2); ?></h2>
        </div>
        
        <h3>Monthly Sales</h3>
        <table class="data-table">
            <thead><tr><th>Month</th><th>Sales</th></tr></thead>
            <tbody>
                <?php while($row = $monthly_sales->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('F Y', strtotime($row['month'] . '-01')); ?></td>
                    <td>R <?php echo number_format($row['total'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>