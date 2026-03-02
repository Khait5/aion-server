<?php
require_once 'db.php';
session_start();

$stmt = $gs_conn->query("SELECT name, level, player_class, race FROM players WHERE online = 1 ORDER BY level DESC");
$online_players = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Players - Beyond Aion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content">
            <?php include 'includes/topbar.php'; ?>

            <h1>Players Online (<?php echo count($online_players); ?>)</h1>

            <div class="card">
                <?php if (empty($online_players)): ?>
                    <p>No players are currently online.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Level</th>
                                <th>Class</th>
                                <th>Race</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($online_players as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo $row['level']; ?></td>
                                    <td><?php echo htmlspecialchars($row['player_class']); ?></td>
                                    <td><?php echo htmlspecialchars($row['race']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
