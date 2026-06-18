<?php
session_start();
include '../DBConn.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Admin sends as a virtual user — use admin_id stored as negative or use a dedicated admin user_id.
// We store admin_id in session; messages use tblUser. We need an admin tblUser account.
// Get or create an admin user record linked to this admin.
$admin_id   = $_SESSION['admin_id'];
$admin_name = $_SESSION['admin_name'];

// Get all users to compose to
$users = $conn->query("SELECT user_id, full_name, user_role FROM tblUser ORDER BY full_name");

// Handle send message (admin uses a special sender marker via product_id = NULL, sender name from session)
// We insert into tblMessage using a proxy: sender_id = 0 not allowed due to FK.
// Instead, we find/create a tblUser record for admin.
$admin_user = $conn->query("SELECT user_id FROM tblUser WHERE email = 'admin@pastimes.com'")->fetch_assoc();
$admin_user_id = $admin_user ? $admin_user['user_id'] : 0;

// Handle send
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send'])) {
    $receiver_id = intval($_POST['receiver_id']);
    $message     = $conn->real_escape_string($_POST['message']);
    if($admin_user_id) {
        $conn->query("INSERT INTO tblMessage (sender_id, receiver_id, message_text) VALUES ($admin_user_id, $receiver_id, '$message')");
    }
    header("Location: messages.php?user_id=$receiver_id"); exit();
}

// Active conversation
$conv_user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$conv_user    = null;
$messages     = null;

if($conv_user_id && $admin_user_id) {
    $conn->query("UPDATE tblMessage SET is_read = 1 WHERE receiver_id = $admin_user_id AND sender_id = $conv_user_id");
    $conv_user = $conn->query("SELECT * FROM tblUser WHERE user_id = $conv_user_id")->fetch_assoc();
    $messages  = $conn->query("SELECT m.*, u.full_name as sender_name FROM tblMessage m
                                JOIN tblUser u ON m.sender_id = u.user_id
                                WHERE (m.sender_id = $admin_user_id AND m.receiver_id = $conv_user_id)
                                   OR (m.sender_id = $conv_user_id AND m.receiver_id = $admin_user_id)
                                ORDER BY m.sent_at ASC");
}

// Compose to specific user
$compose_to = isset($_GET['compose']) ? intval($_GET['compose']) : 0;

// Get all conversations admin is part of
$conversations = $admin_user_id ? $conn->query("SELECT DISTINCT
    CASE WHEN m.sender_id = $admin_user_id THEN m.receiver_id ELSE m.sender_id END as other_id,
    u.full_name, u.user_role,
    (SELECT COUNT(*) FROM tblMessage WHERE receiver_id = $admin_user_id AND sender_id = u.user_id AND is_read = 0) as unread
    FROM tblMessage m
    JOIN tblUser u ON u.user_id = CASE WHEN m.sender_id = $admin_user_id THEN m.receiver_id ELSE m.sender_id END
    WHERE m.sender_id = $admin_user_id OR m.receiver_id = $admin_user_id
    GROUP BY other_id ORDER BY unread DESC") : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Messages - Pastimes</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .msg-layout { display: grid; grid-template-columns: 280px 1fr; gap: 1.5rem; margin-top: 1.5rem; }
        .msg-sidebar { background: #f9f9f9; border-radius: 10px; padding: 1rem; }
        .msg-conv-item { padding: 0.75rem; border-bottom: 1px solid #eee; cursor: pointer; text-decoration: none; color: inherit; display: block; }
        .msg-conv-item:hover { background: #eee; }
        .msg-box { background: #f9f9f9; border-radius: 10px; padding: 1rem; }
        .bubble { max-width: 70%; padding: 0.7rem 1rem; border-radius: 15px; margin-bottom: 0.75rem; }
        .bubble-sent { background: #c0392b; color: white; margin-left: auto; }
        .bubble-recv { background: #e0e0e0; }
        .chat-area { height: 350px; overflow-y: auto; margin-bottom: 1rem; }
    </style>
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
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2>Messages</h2>
        </div>

        <?php if(!$admin_user_id): ?>
            <div class="error-message">No admin user account found in tblUser. Please ensure admin@pastimes.com exists as a tblUser record to enable messaging.</div>
        <?php else: ?>

        <!-- New Message / Compose Form -->
        <div style="background:#f0f0f0; padding:1rem; border-radius:10px; margin-bottom:1rem;">
            <strong>New Message:</strong>
            <form method="POST" style="display:flex; gap:1rem; align-items:flex-end; flex-wrap:wrap; margin-top:0.5rem;">
                <div class="form-group" style="margin:0; flex:1; min-width:200px;">
                    <select name="receiver_id" required>
                        <option value="">Select user...</option>
                        <?php $users->data_seek(0); while($u = $users->fetch_assoc()): ?>
                        <option value="<?php echo $u['user_id']; ?>" <?php echo $compose_to == $u['user_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($u['full_name']); ?> (<?php echo ucfirst($u['user_role']); ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group" style="margin:0; flex:2; min-width:300px;">
                    <input type="text" name="message" placeholder="Type a message..." required style="width:100%;">
                </div>
                <button type="submit" name="send" class="btn-primary">Send</button>
            </form>
        </div>

        <div class="msg-layout">
            <!-- Sidebar: conversations -->
            <div class="msg-sidebar">
                <strong>Conversations</strong>
                <?php if($conversations && $conversations->num_rows > 0): ?>
                    <?php while($c = $conversations->fetch_assoc()): ?>
                    <a href="messages.php?user_id=<?php echo $c['other_id']; ?>" class="msg-conv-item" style="background:<?php echo $conv_user_id == $c['other_id'] ? '#e8e8e8' : ''; ?>">
                        <?php echo htmlspecialchars($c['full_name']); ?>
                        <small style="color:#888;">(<?php echo ucfirst($c['user_role']); ?>)</small>
                        <?php if($c['unread'] > 0): ?>
                            <span class="condition" style="background:#e74c3c; float:right;"><?php echo $c['unread']; ?></span>
                        <?php endif; ?>
                    </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color:#999; font-size:0.9rem; margin-top:0.5rem;">No conversations yet.</p>
                <?php endif; ?>
            </div>

            <!-- Conversation view -->
            <div class="msg-box">
                <?php if($conv_user && $messages): ?>
                    <h3>Conversation with <?php echo htmlspecialchars($conv_user['full_name']); ?></h3>
                    <div class="chat-area">
                        <?php while($msg = $messages->fetch_assoc()): ?>
                        <div class="bubble <?php echo $msg['sender_id'] == $admin_user_id ? 'bubble-sent' : 'bubble-recv'; ?>">
                            <p style="margin:0;"><?php echo htmlspecialchars($msg['message_text']); ?></p>
                            <small style="opacity:0.7;"><?php echo date('g:i A, M d', strtotime($msg['sent_at'])); ?></small>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <form method="POST" style="display:flex; gap:0.5rem;">
                        <input type="hidden" name="receiver_id" value="<?php echo $conv_user_id; ?>">
                        <input type="text" name="message" placeholder="Reply..." required style="flex:1; padding:0.5rem; border:1px solid #ddd; border-radius:5px;">
                        <button type="submit" name="send" class="btn-primary">Send</button>
                    </form>
                <?php else: ?>
                    <p style="color:#999; margin-top:2rem; text-align:center;">Select a conversation or send a new message.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>
