<?php
include '../DBConn.php';

// Generate proper password hash for admin123
$password = "admin123";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "<br>";
echo "Hash: " . $hashed_password . "<br><br>";

// First, clear existing admin
$conn->query("DELETE FROM tblAdmin");

// Insert admin with correct hash
$sql = "INSERT INTO tblAdmin (username, password_hash, email, full_name) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$username = "admin";
$email = "admin@pastimes.com";
$full_name = "System Administrator";
$stmt->bind_param("ssss", $username, $hashed_password, $email, $full_name);

if($stmt->execute()) {
    echo "Admin account created successfully!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
} else {
    echo "Error: " . $conn->error;
}

$stmt->close();

// Verify the admin was inserted
$result = $conn->query("SELECT * FROM tblAdmin");
if($row = $result->fetch_assoc()) {
    echo "<br>Admin record found:<br>";
    echo "ID: " . $row['admin_id'] . "<br>";
    echo "Username: " . $row['username'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Hash: " . $row['password_hash'] . "<br>";
    
    // Verify password works
    if(password_verify("admin123", $row['password_hash'])) {
        echo "<br><span style='color:green'>✓ Password 'admin123' works correctly!</span>";
    } else {
        echo "<br><span style='color:red'>✗ Password verification failed!</span>";
    }
}
?>