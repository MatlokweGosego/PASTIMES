<?php
include '../DBConn.php';

// Generate proper password hash for admin123
$password = "admin123";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Admin Account Reset</h2>";

// Clear existing admin
$conn->query("DELETE FROM tblAdmin");
echo "✓ Cleared existing admin accounts<br>";

// Insert admin with correct hash
$sql = "INSERT INTO tblAdmin (username, password_hash, email, full_name) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$username = "admin";
$email = "admin@pastimes.com";
$full_name = "System Administrator";
$stmt->bind_param("ssss", $username, $hashed_password, $email, $full_name);

if($stmt->execute()) {
    echo "✓ Admin account created successfully!<br><br>";
    echo "<div style='background: #d4edda; padding: 1rem; border-radius: 5px;'>";
    echo "<strong>Login Credentials:</strong><br>";
    echo "Username: <code>admin</code><br>";
    echo "Password: <code>admin123</code><br>";
    echo "</div>";
} else {
    echo "✗ Error: " . $conn->error;
}

$stmt->close();

// Verify
$result = $conn->query("SELECT * FROM tblAdmin");
if($row = $result->fetch_assoc()) {
    echo "<br><br>✓ Verification: Admin record exists in database.<br>";
    if(password_verify("admin123", $row['password_hash'])) {
        echo "✓ Password verification successful!<br>";
    }
}

echo "<br><a href='login.php'>Go to Admin Login →</a>";
?>