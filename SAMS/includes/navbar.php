<header class="topbar">
    <div class="brand"><span class="brand-mark">S</span><span>SAMS</span></div>
    <div class="topbar-user">
        <span><?= e($_SESSION['user']['name'] ?? 'User') ?></span>
        <a class="logout-link" href="/SAMS/auth/logout.php">Logout</a>
    </div>
</header>
