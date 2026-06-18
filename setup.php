<?php
include 'DBConn.php';

// Drop all tables in correct FK order
foreach (['tblMessage','tblOrderItem','tblOrder','tblCartItem','tblProduct','tblAddress','tblUser','tblAdmin'] as $t) {
    $conn->query("DROP TABLE IF EXISTS $t");
}
echo "Tables dropped.<br>";

// tblUser
$conn->query("CREATE TABLE tblUser (
    user_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    user_status ENUM('pending','verified','suspended') DEFAULT 'pending',
    user_role ENUM('customer','seller','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    phone VARCHAR(20),
    profile_pic VARCHAR(255)
)");

// tblAdmin
$conn->query("CREATE TABLE tblAdmin (
    admin_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// tblAddress
$conn->query("CREATE TABLE tblAddress (
    address_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    address_type ENUM('residential','work') DEFAULT 'residential',
    street_address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    postal_code VARCHAR(10) NOT NULL,
    is_default BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES tblUser(user_id) ON DELETE CASCADE
)");

// tblProduct
$conn->query("CREATE TABLE tblProduct (
    product_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    seller_id INT(11) NOT NULL,
    category ENUM('men','women','accessories','designer') NOT NULL,
    brand VARCHAR(50) NOT NULL,
    size VARCHAR(20) NOT NULL,
    condition_grade ENUM('Mint','Excellent','Very Good','Good') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    product_status ENUM('pending','approved','sold','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    image_path VARCHAR(255),
    FOREIGN KEY (seller_id) REFERENCES tblUser(user_id) ON DELETE CASCADE
)");

// tblCartItem
$conn->query("CREATE TABLE tblCartItem (
    cart_item_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES tblUser(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES tblProduct(product_id) ON DELETE CASCADE
)");

// tblOrder
$conn->query("CREATE TABLE tblOrder (
    order_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    buyer_id INT(11) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    delivery_address_id INT(11) NOT NULL,
    order_status ENUM('pending','confirmed','shipped','delivered','cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
    FOREIGN KEY (buyer_id) REFERENCES tblUser(user_id) ON DELETE CASCADE,
    FOREIGN KEY (delivery_address_id) REFERENCES tblAddress(address_id)
)");

// tblOrderItem
$conn->query("CREATE TABLE tblOrderItem (
    order_item_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL,
    price_at_time DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES tblOrder(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES tblProduct(product_id)
)");

// tblMessage
$conn->query("CREATE TABLE tblMessage (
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
)");

echo "All tables created.<br>";

// Insert default admin
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
$conn->query("INSERT INTO tblAdmin (username, password_hash, email, full_name)
    VALUES ('admin', '$admin_pass', 'admin@pastimes.com', 'System Administrator')");
echo "Admin inserted.<br>";

// Load users from userData.txt
$file = fopen("userData.txt", "r");
if ($file) {
    $count = 0;
    while (($line = fgets($file)) !== false) {
        $d = explode("|", trim($line));
        if (count($d) == 5) {
            $name  = $conn->real_escape_string($d[0]);
            $email = $conn->real_escape_string($d[1]);
            $pass  = $conn->real_escape_string($d[2]);
            $status = $conn->real_escape_string($d[3]);
            $role  = $conn->real_escape_string($d[4]);
            $conn->query("INSERT INTO tblUser (full_name, email, password_hash, user_status, user_role)
                VALUES ('$name','$email','$pass','$status','$role')");
            $count++;
        }
    }
    fclose($file);
    echo "Loaded $count users from userData.txt.<br>";
} else {
    echo "Could not open userData.txt.<br>";
}

// Parse imageLinks.txt into a lookup array [index => url]
$imageMap = [];
$imgFile = fopen("imageLinks.txt", "r");
if ($imgFile) {
    $i = 1;
    while (($line = fgets($imgFile)) !== false) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        $parts = explode("|", $line);
        if (count($parts) == 4) {
            $imageMap[$i] = $parts[3];
            $i++;
        }
    }
    fclose($imgFile);
}

// Insert 30 sample products with image URLs
$products = [
    [2,'men','Nike','42','Very Good',1200.00,'Nike Air Max - Great condition','approved'],
    [4,'women','Zara','M','Mint',450.00,'Zara wool blazer - Like new','approved'],
    [2,'men',"Levi's",'32x32','Very Good',650.00,"Classic Levi's 501 jeans",'approved'],
    [2,'accessories','Gucci','One Size','Excellent',3500.00,'Authentic Gucci bag','approved'],
    [3,'women','H&M','S','Good',200.00,'Summer dress','approved'],
    [2,'men','Adidas','43','Excellent',950.00,'Adidas Ultraboost','approved'],
    [4,'women','Michael Kors','L','Excellent',2800.00,'Designer handbag','pending'],
    [2,'accessories','Ray-Ban','One Size','Mint',1200.00,'Sunglasses with case','approved'],
    [2,'men','Calvin Klein','L','Very Good',550.00,'CK jeans','approved'],
    [3,'women','Nike','38','Good',350.00,'Nike sneakers','approved'],
    [2,'designer','Louis Vuitton','M','Excellent',4500.00,'LV belt','approved'],
    [4,'women','Forever 21','S','Very Good',150.00,'Floral top','approved'],
    [2,'men','Polo Ralph Lauren','XL','Mint',750.00,'Polo shirt','approved'],
    [2,'accessories','Fossil','One Size','Good',450.00,'Leather wallet','approved'],
    [2,'men','Tommy Hilfiger','L','Very Good',400.00,'Tommy jeans','approved'],
    [2,'women',"Victoria's Secret",'M','Mint',300.00,'Pajama set','approved'],
    [3,'designer','Prada','42','Excellent',3200.00,'Prada shoes','pending'],
    [4,'men','Under Armour','XXL','Good',280.00,'Gym hoodie','approved'],
    [4,'women','Mango','L','Very Good',380.00,'Mango blazer','approved'],
    [2,'accessories','Swatch','One Size','Excellent',850.00,'Swatch watch','approved'],
    [2,'men','Jack & Jones','M','Good',220.00,'Casual shirt','approved'],
    [4,'women','Bershka','S','Very Good',180.00,'Denim jacket','approved'],
    [3,'designer','Versace','L','Mint',5500.00,'Versace shirt','pending'],
    [2,'men','New Balance','44','Excellent',800.00,'New Balance 574','approved'],
    [3,'women','Cotton On','XS','Good',120.00,'Basic tee set','approved'],
    [2,'accessories','Casio','One Size','Very Good',250.00,'Casio watch','approved'],
    [4,'men','Wrangler','34x34','Good',350.00,'Wrangler jeans','approved'],
    [3,'women','PrettyLittleThing','M','Very Good',280.00,'Bodycon dress','approved'],
    [2,'designer','Balenciaga','41','Excellent',4200.00,'Balenciaga sneakers','pending'],
    [2,'men','Hugo Boss','M','Mint',1300.00,'Boss suit jacket','approved'],
];

$inserted = 0;
foreach ($products as $i => $p) {
    $pid = $i + 1;
    $img = isset($imageMap[$pid]) ? $conn->real_escape_string($imageMap[$pid]) : '';
    $brand = $conn->real_escape_string($p[2]);
    $size  = $conn->real_escape_string($p[3]);
    $desc  = $conn->real_escape_string($p[6]);
    $conn->query("INSERT INTO tblProduct (seller_id, category, brand, size, condition_grade, price, description, product_status, image_path)
        VALUES ({$p[0]}, '{$p[1]}', '$brand', '$size', '{$p[4]}', {$p[5]}, '$desc', '{$p[7]}', '$img')");
    $inserted++;
}

echo "Inserted $inserted products with image URLs.<br>";
echo "<strong>Setup complete!</strong> <a href='shop/products.php'>Go to Shop</a>";

$conn->close();
?>
