<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashed_password = base64_encode(sha1($password, true));
        $stmt = $ls_conn->prepare("UPDATE account_data SET email = ?, password = ? WHERE id = ?");
        $stmt->execute([$email, $hashed_password, $user_id]);
    } else {
        $stmt = $ls_conn->prepare("UPDATE account_data SET email = ? WHERE id = ?");
        $stmt->execute([$email, $user_id]);
    }
    $success = "Details updated successfully!";
}

$stmt = $ls_conn->prepare("SELECT name, email FROM account_data WHERE id = ?");
$stmt->execute([$user_id]);
$account = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Details - Beyond Aion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content">
            <?php include 'includes/topbar.php'; ?>

            <h1>Edit Account Details</h1>

            <div class="card auth-form" style="margin: 0;">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Username (cannot be changed)</label>
                        <input type="text" value="<?php echo htmlspecialchars($account['name']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($account['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>New Password (leave blank to keep current)</label>
                        <input type="password" name="password">
                    </div>
                    <button type="submit" class="btn-accent" style="width: 100%;">Update Details</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
