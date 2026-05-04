<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle delete user
if(isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    $conn->query("DELETE FROM tblUser WHERE user_id = $user_id");
    header("Location: users.php");
    exit();
}

$users = $conn->query("SELECT * FROM tblUser ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management - Pastimes Admin</title>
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
        <h2>User Management</h2>
        
        <table class="data-table">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Status</th><th>Role</th><th>Registered</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php while($user = $users->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $user['user_id']; ?></td>
                    <td><?php echo $user['full_name']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td><?php echo $user['username']; ?></td>
                    <td><span class="condition"><?php echo ucfirst($user['user_status']); ?></span></td>
                    <td><?php echo ucfirst($user['user_role']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    <td>
                        <a href="users.php?delete=<?php echo $user['user_id']; ?>" onclick="return confirm('Delete this user?')" style="color: red;">Delete</a>
                     </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>