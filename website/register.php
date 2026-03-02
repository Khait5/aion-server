<?php
require_once 'db.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if user exists
    $stmt = $ls_conn->prepare("SELECT id FROM account_data WHERE name = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $error = "Username already exists.";
    } else {
        // Aion password hashing: base64(sha1(password))
        $hashed_password = base64_encode(sha1($password, true));

        $stmt = $ls_conn->prepare("INSERT INTO account_data (name, email, password, access_level) VALUES (?, ?, ?, 0)");
        if ($stmt->execute([$username, $email, $hashed_password])) {
            $success = "Registration successful! You can now <a href='login.php'>login</a>.";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Beyond Aion</title>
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

        <h2 style="text-align: center; margin-bottom: 2rem;">Create Account</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-accent" style="width: 100%;">Create Account</button>
        </form>
        <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted);">
            Already have an account? <a href="login.php" style="color: var(--accent); text-decoration: none;">Login</a>
        </p>
    </div>
</body>
</html>
