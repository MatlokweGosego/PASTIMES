<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle approve/reject/delete
if(isset($_GET['approve'])) {
    $conn->query("UPDATE tblProduct SET product_status = 'approved' WHERE product_id = " . intval($_GET['approve']));
    header("Location: listings.php"); exit();
}
if(isset($_GET['reject'])) {
    $conn->query("UPDATE tblProduct SET product_status = 'rejected' WHERE product_id = " . intval($_GET['reject']));
    header("Location: listings.php"); exit();
}
if(isset($_GET['delete'])) {
    $conn->query("DELETE FROM tblProduct WHERE product_id = " . intval($_GET['delete']));
    header("Location: listings.php"); exit();
}

// Handle add product
if(isset($_POST['add_product'])) {
    $seller_id = intval($_POST['seller_id']);
    $category  = $conn->real_escape_string($_POST['category']);
    $brand     = $conn->real_escape_string($_POST['brand']);
    $size      = $conn->real_escape_string($_POST['size']);
    $condition = $conn->real_escape_string($_POST['condition_grade']);
    $price     = floatval($_POST['price']);
    $desc      = $conn->real_escape_string($_POST['description']);
    $image     = $conn->real_escape_string($_POST['image_path']);
    $status    = $conn->real_escape_string($_POST['product_status']);
    $conn->query("INSERT INTO tblProduct (seller_id, category, brand, size, condition_grade, price, description, image_path, product_status)
                  VALUES ($seller_id, '$category', '$brand', '$size', '$condition', $price, '$desc', '$image', '$status')");
    header("Location: listings.php"); exit();
}

// Handle edit product
if(isset($_POST['edit_product'])) {
    $pid       = intval($_POST['product_id']);
    $category  = $conn->real_escape_string($_POST['category']);
    $brand     = $conn->real_escape_string($_POST['brand']);
    $size      = $conn->real_escape_string($_POST['size']);
    $condition = $conn->real_escape_string($_POST['condition_grade']);
    $price     = floatval($_POST['price']);
    $desc      = $conn->real_escape_string($_POST['description']);
    $image     = $conn->real_escape_string($_POST['image_path']);
    $status    = $conn->real_escape_string($_POST['product_status']);
    $conn->query("UPDATE tblProduct SET category='$category', brand='$brand', size='$size', condition_grade='$condition',
                  price=$price, description='$desc', image_path='$image', product_status='$status'
                  WHERE product_id=$pid");
    header("Location: listings.php"); exit();
}

$products = $conn->query("SELECT p.*, u.full_name as seller_name FROM tblProduct p JOIN tblUser u ON p.seller_id = u.user_id ORDER BY p.created_at DESC");
$sellers  = $conn->query("SELECT user_id, full_name FROM tblUser WHERE user_role = 'seller' OR user_status = 'verified'");

// Fetch edit target
$edit_product = null;
if(isset($_GET['edit'])) {
    $edit_product = $conn->query("SELECT * FROM tblProduct WHERE product_id = " . intval($_GET['edit']))->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Listings - Pastimes Admin</title>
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
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Manage Listings</h2>
            <button class="btn-primary" onclick="document.getElementById('add-form').style.display=document.getElementById('add-form').style.display=='none'?'block':'none'">+ Add Product</button>
        </div>

        <!-- Add Product Form -->
        <div id="add-form" style="display:none; background:#f9f9f9; padding:1.5rem; border-radius:10px; margin:1rem 0;">
            <h3>Add New Product</h3>
            <form method="POST" style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label>Seller *</label>
                    <select name="seller_id" required>
                        <?php $sellers->data_seek(0); while($s = $sellers->fetch_assoc()): ?>
                        <option value="<?php echo $s['user_id']; ?>"><?php echo htmlspecialchars($s['full_name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="men">Men</option>
                        <option value="women">Women</option>
                        <option value="accessories">Accessories</option>
                        <option value="designer">Designer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Brand *</label>
                    <input type="text" name="brand" required>
                </div>
                <div class="form-group">
                    <label>Size *</label>
                    <input type="text" name="size" required>
                </div>
                <div class="form-group">
                    <label>Condition *</label>
                    <select name="condition_grade" required>
                        <option value="Mint">Mint</option>
                        <option value="Excellent">Excellent</option>
                        <option value="Very Good">Very Good</option>
                        <option value="Good">Good</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price (R) *</label>
                    <input type="number" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Image URL</label>
                    <input type="url" name="image_path" placeholder="https://example.com/image.jpg">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="product_status">
                        <option value="approved">Approved</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Description</label>
                    <textarea name="description" rows="3" style="width:100%;"></textarea>
                </div>
                <div style="grid-column:1/-1;">
                    <button type="submit" name="add_product" class="btn-primary">Add Product</button>
                </div>
            </form>
        </div>

        <!-- Edit Product Form -->
        <?php if($edit_product): ?>
        <div style="background:#fff3cd; padding:1.5rem; border-radius:10px; margin:1rem 0;">
            <h3>Edit Product #<?php echo $edit_product['product_id']; ?></h3>
            <form method="POST" style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <input type="hidden" name="product_id" value="<?php echo $edit_product['product_id']; ?>">
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <?php foreach(['men','women','accessories','designer'] as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo $edit_product['category']==$cat?'selected':''; ?>><?php echo ucfirst($cat); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Brand *</label>
                    <input type="text" name="brand" value="<?php echo htmlspecialchars($edit_product['brand']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Size *</label>
                    <input type="text" name="size" value="<?php echo htmlspecialchars($edit_product['size']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Condition *</label>
                    <select name="condition_grade" required>
                        <?php foreach(['Mint','Excellent','Very Good','Good'] as $cond): ?>
                        <option value="<?php echo $cond; ?>" <?php echo $edit_product['condition_grade']==$cond?'selected':''; ?>><?php echo $cond; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price (R) *</label>
                    <input type="number" name="price" step="0.01" value="<?php echo $edit_product['price']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Image URL</label>
                    <input type="url" name="image_path" value="<?php echo htmlspecialchars($edit_product['image_path']); ?>">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="product_status">
                        <?php foreach(['approved','pending','sold','rejected'] as $st): ?>
                        <option value="<?php echo $st; ?>" <?php echo $edit_product['product_status']==$st?'selected':''; ?>><?php echo ucfirst($st); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Description</label>
                    <textarea name="description" rows="3" style="width:100%;"><?php echo htmlspecialchars($edit_product['description']); ?></textarea>
                </div>
                <div style="grid-column:1/-1;">
                    <button type="submit" name="edit_product" class="btn-primary">Save Changes</button>
                    <a href="listings.php" class="btn-secondary" style="margin-left:0.5rem;">Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- All Products Table -->
        <table class="data-table" style="margin-top:1rem;">
            <thead>
                <tr><th>Image</th><th>Seller</th><th>Brand</th><th>Size</th><th>Condition</th><th>Price</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php while($product = $products->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php if(!empty($product['image_path'])): ?>
                        <img src="<?php echo filter_var($product['image_path'], FILTER_VALIDATE_URL) ? htmlspecialchars($product['image_path']) : '../uploads/'.htmlspecialchars($product['image_path']); ?>" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($product['seller_name']); ?></td>
                    <td><?php echo htmlspecialchars($product['brand']); ?></td>
                    <td><?php echo htmlspecialchars($product['size']); ?></td>
                    <td><?php echo htmlspecialchars($product['condition_grade']); ?></td>
                    <td>R <?php echo number_format($product['price'], 2); ?></td>
                    <td><span class="condition" style="background:<?php echo $product['product_status']=='approved'?'#27ae60':($product['product_status']=='pending'?'#f39c12':'#e74c3c'); ?>;"><?php echo ucfirst($product['product_status']); ?></span></td>
                    <td style="white-space:nowrap;">
                        <?php if($product['product_status']=='pending'): ?>
                        <a href="?approve=<?php echo $product['product_id']; ?>" class="btn-small" style="background:#27ae60;">Approve</a>
                        <a href="?reject=<?php echo $product['product_id']; ?>" class="btn-small" style="background:#e74c3c;">Reject</a>
                        <?php endif; ?>
                        <a href="?edit=<?php echo $product['product_id']; ?>" class="btn-small" style="background:#2980b9;">Edit</a>
                        <a href="?delete=<?php echo $product['product_id']; ?>" class="btn-small" style="background:#7f8c8d;" onclick="return confirm('Delete this product?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
