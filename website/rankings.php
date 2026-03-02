<?php
require_once 'db.php';
session_start();

$stmt = $gs_conn->query("SELECT name, level, player_class, race, exp FROM players ORDER BY exp DESC LIMIT 50");
$rankings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rankings - Beyond Aion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content">
            <?php include 'includes/topbar.php'; ?>

            <h1>Top 50 Rankings</h1>

            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Name</th>
                            <th>Level</th>
                            <th>Class</th>
                            <th>Race</th>
                            <th>EXP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rankings as $index => $row): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['level']); ?></td>
                                <td><?php echo htmlspecialchars($row['player_class']); ?></td>
                                <td><?php echo htmlspecialchars($row['race']); ?></td>
                                <td><?php echo number_format($row['exp']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
