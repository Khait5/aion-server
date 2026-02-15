<div class="topbar">
    <div class="search-box">
        <input type="text" placeholder="Search for players, legions, items...">
    </div>
    <div class="user-info">
        <div class="notifications">
            <span class="icon">🔔</span>
        </div>
        <div class="messages">
            <span class="icon">✉️</span>
        </div>
        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="profile">
                <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['username']; ?>&background=random" alt="Avatar">
            </div>
        <?php else: ?>
            <div class="auth-links">
                <a href="login.php">Login</a>
                <a href="register.php" class="btn-accent">Register</a>
            </div>
        <?php endif; ?>
    </div>
</div>
