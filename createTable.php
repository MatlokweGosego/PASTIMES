<?php
// Script to create/recreate tblUser and load data from userData.txt
include 'DBConn.php';

// Drop table if exists
$sql = "DROP TABLE IF EXISTS tblUser";
if ($conn->query($sql) === TRUE) {
    echo "Table tblUser dropped successfully.<br>";
} else {
    echo "Error dropping table: " . $conn->error . "<br>";
}

// Create tblUser table
$sql = "CREATE TABLE tblUser (
    user_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    user_status ENUM('pending', 'verified', 'suspended') DEFAULT 'pending',
    user_role ENUM('customer', 'seller', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    phone VARCHAR(20),
    profile_pic VARCHAR(255)
)";

if ($conn->query($sql) === TRUE) {
    echo "Table tblUser created successfully.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Load data from userData.txt
$file = fopen("userData.txt", "r");
if ($file) {
    while (($line = fgets($file)) !== false) {
        $data = explode("|", trim($line));
        if (count($data) == 5) {
            $full_name = $conn->real_escape_string($data[0]);
            $email = $conn->real_escape_string($data[1]);
            $password_hash = $conn->real_escape_string($data[2]);
            $user_status = $conn->real_escape_string($data[3]);
            $user_role = $conn->real_escape_string($data[4]);
            
            $sql = "INSERT INTO tblUser (full_name, email, password_hash, user_status, user_role) 
                    VALUES ('$full_name', '$email', '$password_hash', '$user_status', '$user_role')";
            
            if ($conn->query($sql) === TRUE) {
                echo "Inserted: $full_name<br>";
            } else {
                echo "Error inserting: " . $conn->error . "<br>";
            }
        }
    }
    fclose($file);
    echo "Data loaded successfully from userData.txt<br>";
} else {
    echo "Error opening userData.txt file.<br>";
}

$conn->close();
?>