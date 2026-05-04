<?php
session_start();
include '../DBConn.php';

// Redirect if already logged in as admin
if(isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

// Handle admin login
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Query to find admin
    $stmt = $conn->prepare("SELECT * FROM tblAdmin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($row = $result->fetch_assoc()) {
        // Verify password
        if(password_verify($password, $row['password_hash'])) {
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['admin_name'] = $row['full_name'];
            $_SESSION['admin_username'] = $row['username'];
            $_SESSION['user_type'] = 'admin';
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid password! Please try again.";
        }
    } else {
        $error = "Admin username not found!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Pastimes</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header style="background: #c0392b;">
        <nav>
            <div class="logo"><h1>PASTIMES ADMIN</h1></div>
            <div class="nav-links">
                <a href="../index.php">Home</a>
                <a href="../shop/products.php">Shop</a>
                <a href="../user/login.php">Customer Login</a>
                <a href="login.php">Admin Login</a>
            </div>
        </nav>
    </header>

    <main style="max-width: 450px; margin: 4rem auto; padding: 0 2rem;">
        <div class="auth-card" style="border-top: 5px solid #c0392b;">
            <div style="text-align: center; margin-bottom: 1rem;">
                <span class="condition" style="background: #c0392b;">ADMIN ACCESS</span>
            </div>
            <h2 style="text-align: center;">Administrator Login</h2>
            <p style="text-align: center; color: #666; margin-bottom: 1.5rem;">Please enter your admin credentials</p>
            
            <?php if($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="username">Admin Username</label>
                    <input type="text" id="username" name="username" 
                           placeholder="Enter admin username" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password">Admin Password</label>
                    <input type="password" id="password" name="password" 
                           placeholder="Enter admin password" required>
                </div>
                
                <button type="submit" name="admin_login" class="btn-primary" 
                        style="background: #c0392b; width: 100%;">LOGIN AS ADMIN</button>
            </form>
            
            <hr style="margin: 1.5rem 0;">
            
            <div style="text-align: center;">
                <p><strong>Admin Credentials:</strong></p>
                <p style="font-size: 0.9rem;">Username: <strong>admin</strong></p>
                <p style="font-size: 0.9rem;">Password: <strong>admin123</strong></p>
            </div>
            
            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="../index.php">← Back to Website</a>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2rem; padding: 1rem; background: #f9f9f9; border-radius: 10px;">
            <h4>Admin Functions:</h4>
            <p style="font-size: 0.85rem;">✓ Manage Users & Sellers</p>
            <p style="font-size: 0.85rem;">✓ Verify Seller Accounts</p>
            <p style="font-size: 0.85rem;">✓ Approve Product Listings</p>
            <p style="font-size: 0.85rem;">✓ View Sales Reports</p>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Pastimes | <a href="../support/about.php">About</a> | <a href="../support/contact.php">Contact</a> | <a href="../support/faq.php">FAQ</a></p>
    </footer>
</body>
</html>