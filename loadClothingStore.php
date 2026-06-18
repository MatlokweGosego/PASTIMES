<?php
// Script to create all tables in ClothingStore database
include 'DBConn.php';

// Drop all tables if they exist (in correct order due to foreign keys)
$tables = ['tblMessage', 'tblOrderItem', 'tblOrder', 'tblCartItem', 'tblProduct', 'tblAddress', 'tblUser', 'tblAdmin'];

foreach ($tables as $table) {
    $sql = "DROP TABLE IF EXISTS $table";
    $conn->query($sql);
}
echo "Existing tables dropped.<br>";

// Create tblUser
$sql = "CREATE TABLE IF NOT EXISTS tblUser (
    user_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    user_status ENUM('pending', 'verified', 'suspended') DEFAULT 'pending',
    user_role ENUM('customer', 'seller', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    phone VARCHAR(20),
    profile_pic VARCHAR(255)
)";
$conn->query($sql);

// Create tblAdmin
$sql = "CREATE TABLE IF NOT EXISTS tblAdmin (
    admin_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);

// Insert default admin
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
$sql = "INSERT INTO tblAdmin (username, password_hash, email, full_name) 
        VALUES ('admin', '$admin_pass', 'admin@pastimes.com', 'System Administrator')";
$conn->query($sql);

// Create tblAddress
$sql = "CREATE TABLE IF NOT EXISTS tblAddress (
    address_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    address_type ENUM('residential', 'work') DEFAULT 'residential',
    street_address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    postal_code VARCHAR(10) NOT NULL,
    is_default BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES tblUser(user_id) ON DELETE CASCADE
)";
$conn->query($sql);

// Create tblProduct
$sql = "CREATE TABLE IF NOT EXISTS tblProduct (
    product_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    seller_id INT(11) NOT NULL,
    category ENUM('men', 'women', 'accessories', 'designer') NOT NULL,
    brand VARCHAR(50) NOT NULL,
    size VARCHAR(20) NOT NULL,
    condition_grade ENUM('Mint', 'Excellent', 'Very Good', 'Good') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    product_status ENUM('pending', 'approved', 'sold', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    image_path VARCHAR(255),
    FOREIGN KEY (seller_id) REFERENCES tblUser(user_id) ON DELETE CASCADE
)";
$conn->query($sql);

// Create tblCartItem
$sql = "CREATE TABLE IF NOT EXISTS tblCartItem (
    cart_item_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES tblUser(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES tblProduct(product_id) ON DELETE CASCADE
)";
$conn->query($sql);

// Create tblOrder
$sql = "CREATE TABLE IF NOT EXISTS tblOrder (
    order_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    buyer_id INT(11) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    delivery_address_id INT(11) NOT NULL,
    order_status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    FOREIGN KEY (buyer_id) REFERENCES tblUser(user_id) ON DELETE CASCADE,
    FOREIGN KEY (delivery_address_id) REFERENCES tblAddress(address_id)
)";
$conn->query($sql);

// Create tblOrderItem
$sql = "CREATE TABLE IF NOT EXISTS tblOrderItem (
    order_item_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL,
    price_at_time DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES tblOrder(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES tblProduct(product_id)
)";
$conn->query($sql);

// Create tblMessage
$sql = "CREATE TABLE IF NOT EXISTS tblMessage (
    message_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    sender_id INT(11) NOT NULL,
    receiver_id INT(11) NOT NULL,
    product_id INT(11),
    message_text TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES tblUser(user_id),
    FOREIGN KEY (receiver_id) REFERENCES tblUser(user_id),
    FOREIGN KEY (product_id) REFERENCES tblProduct(product_id)
)";
$conn->query($sql);

echo "All tables created successfully!<br>";

// Insert sample products
$sample_products = [
    [2, 'men', 'Nike', '42', 'Very Good', 1200.00, 'Nike Air Max - Very good condition, worn only a few times', 'approved', 'nike_airmax.jpg'],
    [2, 'women', 'Zara', 'M', 'Mint', 450.00, 'Zara blazer - Like new, never worn', 'approved', 'zara_blazer.jpg'],
    [4, 'men', 'Levi\'s', '32x32', 'Very Good', 650.00, 'Levi\'s 501 jeans - Classic fit', 'approved', 'levis_501.jpg'],
    [5, 'accessories', 'Gucci', 'One Size', 'Excellent', 3500.00, 'Gucci bag - Excellent condition, authentic', 'approved', 'gucci_bag.jpg']
];

foreach ($sample_products as $product) {
    $sql = "INSERT INTO tblProduct (seller_id, category, brand, size, condition_grade, price, description, product_status, image_path) 
            VALUES ($product[0], '$product[1]', '$product[2]', '$product[3]', '$product[4]', $product[5], '$product[6]', '$product[7]', '$product[8]')";
    $conn->query($sql);
}

echo "Sample products inserted.<br>";

$conn->close();
?>