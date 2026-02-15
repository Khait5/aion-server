<div class="sidebar">
    <div class="logo">
        <span class="logo-icon">⚔️</span>
        <span class="logo-text">Beyond Aion</span>
    </div>
    <nav>
        <ul>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <a href="index.php"><span>🏠</span> Home</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <a href="dashboard.php"><span>📊</span> Dashboard</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'rankings.php' ? 'active' : ''; ?>">
                <a href="rankings.php"><span>🏆</span> Rankings</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'online_players.php' ? 'active' : ''; ?>">
                <a href="online_players.php"><span>👥</span> Online</a>
            </li>
            <li>
                <a href="#"><span>🛡️</span> Legion</a>
            </li>
            <li>
                <a href="#"><span>🛒</span> Store</a>
            </li>
            <li>
                <a href="#"><span>⚙️</span> Settings</a>
            </li>
        </ul>
    </nav>
    <div class="sidebar-footer">
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php" class="logout-btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="login-btn">Login</a>
        <?php endif; ?>
    </div>
</div>
