<?php
require_once 'db.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $db = DB::getLogin();
            $stmt = $db->prepare("SELECT id FROM account_data WHERE name = :name");
            $stmt->execute([':name' => $username]);
            if ($stmt->fetch()) {
                $error = 'Username already exists.';
            } else {
                $hashed_password = hash_password($password);
                $stmt = $db->prepare("INSERT INTO account_data (name, password, email) VALUES (:name, :password, :email)");
                if ($stmt->execute([
                    ':name' => $username,
                    ':password' => $hashed_password,
                    ':email' => $username . '@example.com' // Default email
                ])) {
                    $success = 'Registration successful! You can now login.';
                } else {
                    $error = 'Registration failed.';
                }
            }
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <div class="glass-card">
            <h1>Create Account</h1>
            <?php if ($error): ?><div class="alert error"><?php echo $error; ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert success"><?php echo $success; ?></div><?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Enter username">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Enter password">
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" required placeholder="Confirm password">
                </div>
                <button type="submit" class="btn">Register Now</button>
            </form>
            <p style="margin-top: 20px; text-align: center;">
                Already have an account? <a href="login.php">Login here</a>
            </p>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
