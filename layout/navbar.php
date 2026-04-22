<nav class="navbar">
    <a href="<?= $basePath ?? '' ?>dashboard.php" class="navbar-brand">
        <span class="paw">🐾</span> Pawseja
    </a>
    <ul class="navbar-nav">
        <?php if (isLoggedIn()): ?>
            <li><span style="color:var(--text-lt);font-weight:700;font-size:0.9rem;">
                👤 <?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?>
            </span></li>
            <li><a href="<?= $basePath ?? '' ?>logout.php" class="btn-logout">Keluar</a></li>
        <?php else: ?>
            <li><a href="<?= $basePath ?? '' ?>login.php">Masuk</a></li>
            <li><a href="<?= $basePath ?? '' ?>register.php">Daftar</a></li>
        <?php endif; ?>
    </ul>
</nav>
