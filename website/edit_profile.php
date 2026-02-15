<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($current_password) || empty($new_password)) {
        $error = 'All fields are required.';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match.';
    } else {
        try {
            $db = DB::getLogin();
            $stmt = $db->prepare("SELECT password FROM account_data WHERE id = :id");
            $stmt->execute([':id' => $user_id]);
            $user = $stmt->fetch();

            if ($user && $user['password'] === hash_password($current_password)) {
                $hashed_new_password = hash_password($new_password);
                $stmt = $db->prepare("UPDATE account_data SET password = :password WHERE id = :id");
                if ($stmt->execute([
                    ':password' => $hashed_new_password,
                    ':id' => $user_id
                ])) {
                    $success = 'Password updated successfully!';
                } else {
                    $error = 'Failed to update password.';
                }
            } else {
                $error = 'Current password is incorrect.';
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
    <title>Account Settings - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <div class="glass-card" style="max-width: 500px; margin: 50px auto;">
            <h1>Change Password</h1>
            <?php if ($error): ?><div class="alert error"><?php echo $error; ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert success"><?php echo $success; ?></div><?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required placeholder="Enter current password">
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required placeholder="Enter new password">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required placeholder="Confirm new password">
                </div>
                <button type="submit" class="btn">Update Password</button>
            </form>
            <p style="margin-top: 20px; text-align: center;">
                <a href="dashboard.php">Back to Dashboard</a>
            </p>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
