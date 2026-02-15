<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
try {
    $db_ls = DB::getLogin();
    $stmt = $db_ls->prepare("SELECT * FROM account_data WHERE id = :id");
    $stmt->execute([':id' => $user_id]);
    $account = $stmt->fetch();

    $db_gs = DB::getGame();
    $stmt = $db_gs->prepare("SELECT * FROM players WHERE account_id = :id AND (deletion_date IS NULL OR deletion_date > CURRENT_TIMESTAMP)");
    $stmt->execute([':id' => $user_id]);
    $characters = $stmt->fetchAll();
} catch (Exception $e) {
    die("Error loading dashboard: " . $e->getMessage());
}

// Experience table for level calculation
$exp_table = [
    1 => 0, 2 => 400, 3 => 1433, 4 => 3820, 5 => 9054, 6 => 17655, 7 => 30978, 8 => 52010, 9 => 82982, 10 => 126069,
    11 => 182252, 12 => 260622, 13 => 360825, 14 => 490331, 15 => 649169, 16 => 844378, 17 => 1083018, 18 => 1401356, 19 => 1808613, 20 => 2314771,
    21 => 2941893, 22 => 3769257, 23 => 4811154, 24 => 6110198, 25 => 7632340, 26 => 9377726, 27 => 11395643, 28 => 13731725, 29 => 16339413, 30 => 19378549,
    31 => 23162749, 32 => 27585843, 33 => 32841197, 34 => 39127217, 35 => 47350762, 36 => 57829684, 37 => 70654362, 38 => 87571065, 39 => 107018757, 40 => 129815732,
    41 => 157211282, 42 => 189272188, 43 => 226933751, 44 => 267247400, 45 => 310053925, 46 => 355815203, 47 => 404823687, 48 => 456685353, 49 => 511683757, 50 => 570162075,
    51 => 632268545, 52 => 701585822, 53 => 776831823, 54 => 857090855, 55 => 947120930, 56 => 1051346275, 57 => 1175571620, 58 => 1318550121, 59 => 1484090156, 60 => 1674064804,
    61 => 1913274732, 62 => 2162140395, 63 => 2419819338, 64 => 2700930959, 65 => 3209499233
];

function getLevel($exp, $table) {
    $current_level = 1;
    foreach ($table as $level => $min_exp) {
        if ($exp >= $min_exp) {
            $current_level = $level;
        } else {
            break;
        }
    }
    return $current_level;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <div class="glass-card welcome-banner" style="margin-bottom: 20px;">
            <h1>Welcome back, <span class="accent-text"><?php echo htmlspecialchars($account['name'] ?? 'User'); ?></span></h1>
            <p>Manage your account settings and view your character list.</p>
        </div>

        <div class="grid">
            <div class="glass-card">
                <h2>Account Summary</h2>
                <div class="account-info" style="margin-top: 20px;">
                    <p><strong>Membership:</strong> <span class="badge"><?php echo ($account['membership'] ?? 0) > 0 ? 'Premium' : 'Regular'; ?></span></p>
                    <p><strong>Toll balance:</strong> <span class="ap-text"><?php echo number_format($account['toll'] ?? 0); ?></span></p>
                    <p><strong>Last Login IP:</strong> <?php echo htmlspecialchars($account['last_ip'] ?? 'Unknown'); ?></p>
                    <p><strong>Joined:</strong> <?php echo isset($account['creation_date']) ? date('M j, Y', strtotime($account['creation_date'])) : 'N/A'; ?></p>
                    <div style="margin-top: 25px;">
                        <a href="edit_profile.php" class="btn btn-secondary">Settings</a>
                    </div>
                </div>
            </div>

            <div class="glass-card" style="grid-column: span 2;">
                <h2>My Characters</h2>
                <div class="table-container" style="margin-top: 20px;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Level</th>
                                <th>Race</th>
                                <th>Class</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($characters)): ?>
                                <tr><td colspan="5" style="text-align: center;">You have no characters yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($characters as $char): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($char['name'] ?? ''); ?></strong></td>
                                        <td><?php echo getLevel($char['exp'] ?? 0, $exp_table); ?></td>
                                        <td><span class="race-<?php echo strtolower($char['race'] ?? ''); ?>"><?php echo $char['race'] ?? ''; ?></span></td>
                                        <td><?php echo str_replace('_', ' ', $char['player_class'] ?? ''); ?></td>
                                        <td>
                                            <span class="status-indicator <?php echo ($char['online'] ?? 0) ? 'online' : 'offline'; ?>"></span>
                                            <?php echo ($char['online'] ?? 0) ? 'Online' : 'Offline'; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
