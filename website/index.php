<?php
require_once 'db.php';
session_start();

// Status checking helper
function is_online($host, $port) {
    if (MOCK_MODE) return true;
    $connection = @fsockopen($host, $port, $errno, $errstr, 2);
    if (is_resource($connection)) {
        fclose($connection);
        return true;
    }
    return false;
}

$ls_status = is_online(DB_HOST, 2106);
$gs_status = is_online(DB_HOST, 7777);

try {
    $db_gs = DB::getGame();
    $stmt = $db_gs->query("SELECT count(*) as count FROM players WHERE online = 1");
    $online_data = $stmt->fetch();
    $online_count = $online_data['count'] ?? 0;

    $stmt = $db_gs->query("SELECT count(*) as count FROM players");
    $total_data = $stmt->fetch();
    $total_chars = $total_data['count'] ?? 0;
} catch (Exception $e) {
    $online_count = 'N/A';
    $total_chars = 'N/A';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Aion Server</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="hero">
        <div class="container">
            <h1>Beyond Aion</h1>
            <p>Experience Aion as it was meant to be. Join our community and start your journey today.</p>
            <div style="margin-top: 30px;">
                <a href="register.php" class="btn btn-large">Start Playing Now</a>
            </div>
        </div>
    </section>

    <main class="container">
        <div class="grid">
            <div class="glass-card">
                <h2>Server Status</h2>
                <div style="margin-top: 20px;">
                    <div class="status-item">
                        <span class="status-indicator <?php echo $ls_status ? 'online' : 'offline'; ?>"></span>
                        Login Server: <strong><?php echo $ls_status ? 'Online' : 'Offline'; ?></strong>
                    </div>
                    <div class="status-item">
                        <span class="status-indicator <?php echo $gs_status ? 'online' : 'offline'; ?>"></span>
                        Game Server: <strong><?php echo $gs_status ? 'Online' : 'Offline'; ?></strong>
                    </div>
                    <hr class="divider">
                    <p>Players Online: <strong><?php echo $online_count; ?></strong></p>
                    <p>Total Characters: <strong><?php echo $total_chars; ?></strong></p>
                </div>
            </div>

            <div class="glass-card" style="grid-column: span 2;">
                <h2>Latest News</h2>
                <div class="news-item">
                    <h3>Welcome to Beyond Aion!</h3>
                    <p class="news-meta">Posted on <?php echo date('F j, Y'); ?></p>
                    <p>We are excited to launch our new website. Explore the rankings, check who is online, and manage your account with ease.</p>
                    <p>Our server features a stable Aion environment with various improvements to ensure the best gameplay experience.</p>
                </div>
            </div>
        </div>

        <div class="glass-card" style="margin-top: 20px;">
            <h2>Server Features</h2>
            <div class="grid" style="grid-template-columns: repeat(3, 1fr); margin-top: 20px;">
                <div class="feature-item">
                    <h3 class="accent-text">Stable Core</h3>
                    <p>High-performance emulator with months of uptime and low latency.</p>
                </div>
                <div class="feature-item">
                    <h3 class="accent-text">Active Community</h3>
                    <p>Join our Discord and participate in daily events and discussions.</p>
                </div>
                <div class="feature-item">
                    <h3 class="accent-text">Fair Play</h3>
                    <p>Advanced anti-cheat systems and active GM team to ensure balance.</p>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
