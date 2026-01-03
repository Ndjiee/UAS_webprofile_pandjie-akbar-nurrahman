<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <div class="navbar-left">
        <a class="navbar-brand" href="profile.php">MyProfile</a>
    </div>
    <div class="navbar-right">
        <a href="profile.php">Profil</a>
        <a href="bahasa.php">Bahasa / Skill</a>
        <a href="piagam.php">Piagam</a>

        <?php if (!empty($_SESSION['login']) && $_SESSION['login'] === true): ?>
            <a href="dashboard.php">Dashboard</a>
            <span class="navbar-user">
                <?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? ""); ?>
            </span>
            <a href="logout.php" class="btn-logout">Logout</a>
        <?php else: ?>
            <a href="index.php" class="btn-login">Login Admin</a>
        <?php endif; ?>
    </div>
</nav>
