<?php
// src/register.php
require_once __DIR__ . '/lib/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['user_firstname'] ?? '');
    $last  = trim($_POST['user_lastname'] ?? '');
    $gender= trim($_POST['user_gender'] ?? '');
    $email = trim($_POST['user_email'] ?? '');
    $pass  = $_POST['user_password'] ?? '';

    if (!$email || !$pass) {
        $message = 'Email and password are required.';
    } else {
        // check if email exists
        $stmt = $pdo->prepare("SELECT user_id FROM tbl_users WHERE user_email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = 'Email already registered.';
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO tbl_users (user_firstname, user_lastname, user_gender, user_email, user_password) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$first, $last, $gender, $email, $hash]);
            $message = 'Registration successful. You may <a href="/login.php">login now</a>.';
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h2>Register</h2>
  <?php if ($message): ?>
    <p><?= $message ?></p>
  <?php endif; ?>
  <form method="post" action="">
    <input name="user_firstname" placeholder="First name"><br>
    <input name="user_lastname" placeholder="Last name"><br>
    <input name="user_gender" placeholder="Gender"><br>
    <input name="user_email" placeholder="Email"><br>
    <input name="user_password" placeholder="Password" type="password"><br>
    <button type="submit">Register</button>
  </form>
</body>
</html>
