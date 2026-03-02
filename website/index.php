<?php
require_once 'db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Beyond Aion - Home</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content">
            <?php include 'includes/topbar.php'; ?>

            <div class="hero-card card">
                <h1>Welcome to Beyond Aion</h1>
                <p>Experience Aion like never before on our custom high-rate server.</p>
                <div style="margin-top: 2rem;">
                    <a href="register.php" class="btn-accent">Join Now</a>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="card">
                    <h2>Server Status</h2>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <span>Login Server</span>
                        <span class="status-online">Online</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <span>Game Server</span>
                        <span class="status-online">Online</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Players Online</span>
                        <span><?php echo getOnlineCount($gs_conn); ?></span>
                    </div>
                </div>

                <div class="card">
                    <h2>Latest News</h2>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">2025-05-10: Major Update 4.7 is here!</p>
                    <hr style="margin: 1rem 0; border: 0; border-top: 1px solid var(--border-color);">
                    <p style="color: var(--text-muted); font-size: 0.9rem;">2025-05-05: Weekend Double XP Event starts Friday.</p>
                </div>

                <div class="card">
                    <h2>Top Player</h2>
                    <?php
                    $stmt = $gs_conn->query("SELECT name, exp FROM players ORDER BY exp DESC LIMIT 1");
                    $top_player = $stmt->fetch();
                    if($top_player):
                    ?>
                        <p style="font-weight: 600;"><?php echo htmlspecialchars($top_player['name']); ?></p>
                        <p style="color: var(--text-muted); font-size: 0.8rem;"><?php echo number_format($top_player['exp']); ?> EXP</p>
                    <?php else: ?>
                        <p>No players found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
<?php
function getOnlineCount($conn) {
    $stmt = $conn->query("SELECT COUNT(*) FROM players WHERE online = 1");
    return $stmt->fetchColumn();
}
?>
