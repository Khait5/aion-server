<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $ls_conn->prepare("SELECT name, email, access_level, last_ip, last_login FROM account_data WHERE id = ?");
$stmt->execute([$user_id]);
$account = $stmt->fetch();

// Get characters
$stmt = $gs_conn->prepare("SELECT name, race, gender, player_class, level, online FROM players WHERE account_id = ?");
$stmt->execute([$user_id]);
$characters = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Beyond Aion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content">
            <?php include 'includes/topbar.php'; ?>

            <h1>User Dashboard</h1>

            <div class="dashboard-grid">
                <div class="card hero-card">
                    <h2>Account Information</h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <p style="color: var(--text-muted);">Username</p>
                            <p><?php echo htmlspecialchars($account['name']); ?></p>
                        </div>
                        <div>
                            <p style="color: var(--text-muted);">Email</p>
                            <p><?php echo htmlspecialchars($account['email']); ?></p>
                        </div>
                        <div>
                            <p style="color: var(--text-muted);">Last Login</p>
                            <p><?php echo $account['last_login'] ?: 'Never'; ?></p>
                        </div>
                        <div>
                            <p style="color: var(--text-muted);">Access Level</p>
                            <p><?php echo $account['access_level']; ?></p>
                        </div>
                    </div>
                    <div style="margin-top: 1.5rem;">
                        <a href="edit_profile.php" class="btn-accent" style="padding: 0.5rem 1rem; font-size: 0.8rem;">Edit Details</a>
                    </div>
                </div>

                <div class="card" style="grid-column: span 3;">
                    <h2>Your Characters</h2>
                    <?php if (empty($characters)): ?>
                        <p>You haven't created any characters yet.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Level</th>
                                    <th>Class</th>
                                    <th>Race</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($characters as $char): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($char['name']); ?></td>
                                        <td><?php echo $char['level']; ?></td>
                                        <td><?php echo htmlspecialchars($char['player_class']); ?></td>
                                        <td><?php echo $char['race']; ?></td>
                                        <td>
                                            <span class="<?php echo $char['online'] ? 'status-online' : 'status-offline'; ?>">
                                                <?php echo $char['online'] ? 'Online' : 'Offline'; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
