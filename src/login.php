<?php
// src/login.php
require_once __DIR__ . '/lib/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['user_email'] ?? '');
    $pass  = $_POST['user_password'] ?? '';

    if (!$email || !$pass) {
        $message = 'Email and password are required.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM tbl_users WHERE user_email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user) {
            $message = 'Invalid credentials.';
        } else {
            if (password_verify($pass, $user['user_password'])) {
                // NOTE: production should use sessions/JWTs with secure settings
                $message = 'Login successful. Welcome ' . htmlspecialchars($user['user_firstname']);
            } else {
                $message = 'Invalid credentials.';
            }
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h2>Login</h2>
  <?php if ($message): ?>
    <p><?= $message ?></p>
  <?php endif; ?>
  <form method="post" action="">
    <input name="user_email" placeholder="Email"><br>
    <input name="user_password" placeholder="Password" type="password"><br>
    <button type="submit">Login</button>
  </form>
</body>
</html>
