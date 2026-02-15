<?php
require_once 'db.php';
session_start();

try {
    $db_gs = DB::getGame();
    $stmt = $db_gs->query("
        SELECT p.name, p.exp, p.race, p.player_class, ar.ap, ar.gp, ar.rank
        FROM players p
        JOIN abyss_rank ar ON p.id = ar.player_id
        ORDER BY ar.ap DESC
        LIMIT 50
    ");
    $rankings = $stmt->fetchAll();
} catch (Exception $e) {
    $rankings = [];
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
    <title>Rankings - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <div class="glass-card">
            <h1>Abyss Rankings</h1>
            <p>The most powerful Daevas in Atreia.</p>

            <div class="table-container" style="margin-top: 20px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Level</th>
                            <th>Race</th>
                            <th>Class</th>
                            <th>AP</th>
                            <th>GP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rankings)): ?>
                            <tr><td colspan="7" style="text-align: center;">No rankings available.</td></tr>
                        <?php else: ?>
                            <?php foreach ($rankings as $i => $player): ?>
                                <tr>
                                    <td><?php echo $i + 1; ?></td>
                                    <td><strong><?php echo htmlspecialchars($player['name'] ?? ''); ?></strong></td>
                                    <td><?php echo getLevel($player['exp'] ?? 0, $exp_table); ?></td>
                                    <td><span class="race-<?php echo strtolower($player['race'] ?? ''); ?>"><?php echo $player['race'] ?? ''; ?></span></td>
                                    <td><?php echo str_replace('_', ' ', $player['player_class'] ?? ''); ?></td>
                                    <td class="ap-text"><?php echo number_format($player['ap'] ?? 0); ?></td>
                                    <td><?php echo number_format($player['gp'] ?? 0); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
