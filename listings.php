<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle approval
if(isset($_GET['approve'])) {
    $product_id = $_GET['approve'];
    $conn->query("UPDATE tblProduct SET product_status = 'approved' WHERE product_id = $product_id");
    header("Location: listings.php");
    exit();
}

if(isset($_GET['reject'])) {
    $product_id = $_GET['reject'];
    $conn->query("UPDATE tblProduct SET product_status = 'rejected' WHERE product_id = $product_id");
    header("Location: listings.php");
    exit();
}

$pending = $conn->query("SELECT p.*, u.full_name as seller_name FROM tblProduct p 
                         JOIN tblUser u ON p.seller_id = u.user_id 
                         WHERE p.product_status = 'pending'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Approve Listings - Pastimes Admin</title>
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
        <h2>Pending Product Approvals</h2>
        
        <?php if($pending->num_rows > 0): ?>
            <table class="data-table">
                <thead>
                    <tr><th>Seller</th><th>Brand</th><th>Size</th><th>Condition</th><th>Price</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php while($product = $pending->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $product['seller_name']; ?>记
                        <td><?php echo $product['brand']; ?>记
                        <td><?php echo $product['size']; ?>记
                        <td><?php echo $product['condition_grade']; ?>记
                        <td>R <?php echo number_format($product['price'], 2); ?>记
                        <td>
                            <a href="?approve=<?php echo $product['product_id']; ?>" class="btn-small" style="background: #27ae60;">Approve</a>
                            <a href="?reject=<?php echo $product['product_id']; ?>" class="btn-small" style="background: #e74c3c;">Reject</a>
                         </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No pending approvals.</p>
        <?php endif; ?>
    </main>
</body>
</html>