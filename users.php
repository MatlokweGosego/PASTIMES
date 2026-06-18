<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle delete
if(isset($_GET['delete'])) {
    $conn->query("DELETE FROM tblUser WHERE user_id = " . intval($_GET['delete']));
    header("Location: users.php"); exit();
}

// Handle add user
if(isset($_POST['add_user'])) {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email     = $conn->real_escape_string($_POST['email']);
    $username  = $conn->real_escape_string($_POST['username']);
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role      = $conn->real_escape_string($_POST['user_role']);
    $status    = $conn->real_escape_string($_POST['user_status']);
    $conn->query("INSERT INTO tblUser (full_name, email, username, password_hash, user_role, user_status)
                  VALUES ('$full_name', '$email', '$username', '$password', '$role', '$status')");
    header("Location: users.php"); exit();
}

// Handle edit user
if(isset($_POST['edit_user'])) {
    $uid       = intval($_POST['user_id']);
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email     = $conn->real_escape_string($_POST['email']);
    $username  = $conn->real_escape_string($_POST['username']);
    $role      = $conn->real_escape_string($_POST['user_role']);
    $status    = $conn->real_escape_string($_POST['user_status']);
    $conn->query("UPDATE tblUser SET full_name='$full_name', email='$email', username='$username',
                  user_role='$role', user_status='$status' WHERE user_id=$uid");
    header("Location: users.php"); exit();
}

$users = $conn->query("SELECT * FROM tblUser ORDER BY created_at DESC");

$edit_user = null;
if(isset($_GET['edit'])) {
    $edit_user = $conn->query("SELECT * FROM tblUser WHERE user_id = " . intval($_GET['edit']))->fetch_assoc();
}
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
                <a href="messages.php">Messages</a>
            </div>
        </nav>
    </header>

    <main style="max-width: 1200px; margin: 2rem auto; padding: 0 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>User Management</h2>
            <button class="btn-primary" onclick="document.getElementById('add-form').style.display=document.getElementById('add-form').style.display=='none'?'block':'none'">+ Add User</button>
        </div>

        <!-- Add User Form -->
        <div id="add-form" style="display:none; background:#f9f9f9; padding:1.5rem; border-radius:10px; margin:1rem 0;">
            <h3>Add New User</h3>
            <form method="POST" style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="user_role">
                        <option value="customer">Customer</option>
                        <option value="seller">Seller</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="user_status">
                        <option value="pending">Pending</option>
                        <option value="verified">Verified</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
                <div style="grid-column:1/-1;">
                    <button type="submit" name="add_user" class="btn-primary">Add User</button>
                </div>
            </form>
        </div>

        <!-- Edit User Form -->
        <?php if($edit_user): ?>
        <div style="background:#fff3cd; padding:1.5rem; border-radius:10px; margin:1rem 0;">
            <h3>Edit User #<?php echo $edit_user['user_id']; ?></h3>
            <form method="POST" style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <input type="hidden" name="user_id" value="<?php echo $edit_user['user_id']; ?>">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($edit_user['full_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($edit_user['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($edit_user['username']); ?>">
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="user_role">
                        <?php foreach(['customer','seller'] as $r): ?>
                        <option value="<?php echo $r; ?>" <?php echo $edit_user['user_role']==$r?'selected':''; ?>><?php echo ucfirst($r); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="user_status">
                        <?php foreach(['pending','verified','suspended'] as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo $edit_user['user_status']==$s?'selected':''; ?>><?php echo ucfirst($s); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="grid-column:1/-1;">
                    <button type="submit" name="edit_user" class="btn-primary">Save Changes</button>
                    <a href="users.php" class="btn-secondary" style="margin-left:0.5rem;">Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- Users Table -->
        <table class="data-table" style="margin-top:1rem;">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Role</th><th>Status</th><th>Registered</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php while($user = $users->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $user['user_id']; ?></td>
                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo ucfirst($user['user_role']); ?></td>
                    <td><span class="condition" style="background:<?php echo $user['user_status']=='verified'?'#27ae60':($user['user_status']=='pending'?'#f39c12':'#e74c3c'); ?>;"><?php echo ucfirst($user['user_status']); ?></span></td>
                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    <td style="white-space:nowrap;">
                        <a href="messages.php?compose=<?php echo $user['user_id']; ?>" class="btn-small" style="background:#8e44ad;">Message</a>
                        <a href="?edit=<?php echo $user['user_id']; ?>" class="btn-small" style="background:#2980b9;">Edit</a>
                        <a href="?delete=<?php echo $user['user_id']; ?>" class="btn-small" style="background:#e74c3c;" onclick="return confirm('Delete this user?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
