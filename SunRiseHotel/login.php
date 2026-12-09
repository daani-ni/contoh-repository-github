<?php
require 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Username atau password salah!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | SunriseHotel</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { justify-content: center; align-items: center; height: 100vh; }
        .box { background: #fff; padding: 30px; width: 340px; border-radius: 8px;
               box-shadow: 0 2px 10px rgba(0,0,0,0.15); }
        .box h2 { text-align: center; color: #e67e22; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="box">
    <h2>🌅 SunriseHotel</h2>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" style="width:100%">Login</button>
    </form>
</div>
</body>
</html>