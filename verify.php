<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle verification
if(isset($_GET['verify'])) {
    $user_id = $_GET['verify'];
    $conn->query("UPDATE tblUser SET user_status = 'verified' WHERE user_id = $user_id");
    header("Location: verify.php");
    exit();
}

if(isset($_GET['reject'])) {
    $user_id = $_GET['reject'];
    $conn->query("UPDATE tblUser SET user_status = 'suspended' WHERE user_id = $user_id");
    header("Location: verify.php");
    exit();
}

$pending = $conn->query("SELECT * FROM tblUser WHERE user_status = 'pending'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Sellers - Pastimes Admin</title>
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
        <h2>Pending Seller Verifications</h2>
        
        <?php if($pending->num_rows > 0): ?>
            <table class="data-table">
                <thead>
                    <tr><th>Name</th><th>Email</th><th>Username</th><th>Registered</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php while($user = $pending->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user['full_name']; ?>记
                        <td><?php echo $user['email']; ?>记
                        <td><?php echo $user['username']; ?>记
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?>记
                        <td>
                            <a href="?verify=<?php echo $user['user_id']; ?>" class="btn-small" style="background: #27ae60;">Approve</a>
                            <a href="?reject=<?php echo $user['user_id']; ?>" class="btn-small" style="background: #e74c3c;">Reject</a>
                         </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No pending verifications.</p>
        <?php endif; ?>
    </main>
</body>
</html>