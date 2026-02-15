<?php
require_once 'db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Aion password hashing: base64(sha1(password))
    $hashed_password = base64_encode(sha1($password, true));

    $stmt = $ls_conn->prepare("SELECT id, name, password FROM account_data WHERE name = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && $user['password'] === $hashed_password) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['name'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Beyond Aion</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { justify-content: center; align-items: center; background: var(--bg-dark); }
        .app-container { width: auto; }
    </style>
</head>
<body>
    <div class="auth-form card">
        <div class="logo" style="justify-content: center;">
            <span class="logo-icon">⚔️</span>
            <span class="logo-text">Beyond Aion</span>
        </div>

        <h2 style="text-align: center; margin-bottom: 2rem;">Welcome Back</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-accent" style="width: 100%;">Login</button>
        </form>
        <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted);">
            Don't have an account? <a href="register.php" style="color: var(--accent); text-decoration: none;">Register</a>
        </p>
    </div>
</body>
</html>
