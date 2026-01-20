<?php
require_once 'session.php';
require_once 'db.php';

/* Generate CSRF token if not set */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* Handle logout securely */
if (isset($_POST['logout'])) {
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die('Invalid request');
    }

    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

/* Check authentication */
if (!isset($_SESSION['user_id'])) {
    echo '<a href="login.php">Login</a>';
    exit;
}

/* Fetch user email securely */
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<link rel="stylesheet" href="style.css">

<div class="container dashboard">
    <h2>Dashboard</h2>
    <p>Welcome, <?= htmlspecialchars($user['email']) ?></p>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <button type="submit" name="logout">Logout</button>
    </form>
</div>
