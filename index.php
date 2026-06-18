<?php
session_start();
include 'DBConn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastimes - Second-Hand Branded Clothing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <h1>PASTIMES</h1>
            </div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="shop/products.php">Shop</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="user/dashboard.php">Dashboard</a>
                    <a href="seller/sell.php">Sell</a>
                    <a href="cart/cart.php">Cart</a>
                    <a href="messages/messages.php">Messages</a>
                    <a href="user/login.php?logout=1">Logout</a>
                <?php else: ?>
                    <a href="user/login.php">Login</a>
                    <a href="user/register.php">Register</a>
                <?php endif; ?>
                <a href="support/about.php">About</a>
                <a href="admin/index.php">Admin</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h2>SECOND-HAND, FIRST QUALITY</h2>
                <p>Discover pre-loved branded clothing in excellent condition</p>
                <div class="hero-buttons">
                    <a href="shop/products.php" class="btn-primary">Shop Now</a>
                    <a href="seller/sell.php" class="btn-secondary">Sell Your Closet</a>
                </div>
            </div>
        </section>

        <section class="categories">
            <div class="category-card">
                <h3>MEN</h3>
                <a href="shop/category-men.php">Shop Now →</a>
            </div>
            <div class="category-card">
                <h3>WOMEN</h3>
                <a href="shop/category-women.php">Shop Now →</a>
            </div>
            <div class="category-card">
                <h3>ACCESSORIES</h3>
                <a href="shop/category-accessories.php">Shop Now →</a>
            </div>
            <div class="category-card">
                <h3>DESIGNER</h3>
                <a href="shop/products.php?category=designer">Shop Now →</a>
            </div>
        </section>

        <section class="featured">
            <h2>FEATURED ITEMS</h2>
            <div class="products-grid">
                <?php
                // Check if table exists first
                $table_check = $conn->query("SHOW TABLES LIKE 'tblProduct'");
                if($table_check && $table_check->num_rows > 0) {
                    $sql = "SELECT * FROM tblProduct WHERE product_status = 'approved' LIMIT 4";
                    $result = $conn->query($sql);
                    
                    if($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()):
                ?>
                <div class="product-card">
                    <?php if(!empty($row['image_path'])): ?>
                    <img src="<?php echo (filter_var($row['image_path'], FILTER_VALIDATE_URL)) ? htmlspecialchars($row['image_path']) : 'uploads/' . htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['brand']); ?>" style="width:100%;height:200px;object-fit:cover;border-radius:6px;">
                <?php else: ?>
                    <div class="product-image">[No Image]</div>
                <?php endif; ?>
                    <h4><?php echo htmlspecialchars($row['brand']); ?></h4>
                    <p>Size: <?php echo htmlspecialchars($row['size']); ?></p>
                    <span class="condition"><?php echo htmlspecialchars($row['condition_grade']); ?></span>
                    <p class="price">R <?php echo number_format($row['price'], 2); ?></p>
                    <a href="shop/product.php?id=<?php echo $row['product_id']; ?>" class="btn-small">View Details</a>
                </div>
                <?php 
                        endwhile;
                    } else {
                        echo '<p>No products available yet. Please run loadClothingStore.php first.</p>';
                    }
                } else {
                    echo '<p>Database not set up. Please run <a href="loadClothingStore.php">loadClothingStore.php</a> first.</p>';
                }
                ?>
            </div>
        </section>

        <section class="how-it-works">
            <h2>HOW PASTIMES WORKS</h2>
            <div class="steps">
                <div class="step">
                    <h3>1. Register</h3>
                    <p>Create your free account</p>
                </div>
                <div class="step">
                    <h3>2. List/Sell</h3>
                    <p>Verified sellers</p>
                </div>
                <div class="step">
                    <h3>3. Enjoy!</h3>
                    <p>Sustainable fashion</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Pastimes | <a href="support/about.php">About</a> | <a href="support/contact.php">Contact</a> | <a href="support/faq.php">FAQ</a> | Terms</p>
    </footer>
</body>
</html>