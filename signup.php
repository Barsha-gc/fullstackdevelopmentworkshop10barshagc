<?php
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || empty($password) || strlen($password) < 6) {
        $error = "Invalid email or password";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->execute([$email, $hashed]);
        header("Location: login.php");
        exit;
    }
}
?>
<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Signup</h2>
    <form method="post">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Signup</button>
    </form>

    <p class="error"><?= htmlspecialchars($error) ?></p>
    <a href="login.php">Go to Login</a>
</div>
