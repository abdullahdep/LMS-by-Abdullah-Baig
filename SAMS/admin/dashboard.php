<?php
require_once __DIR__ . '/../includes/auth_check.php'; requireRole('admin'); require_once __DIR__ . '/../config/db.php';
$pageTitle='Admin Dashboard - SAMS'; include __DIR__.'/../includes/header.php'; include __DIR__.'/../includes/navbar.php'; include __DIR__.'/../includes/sidebar.php';
$userCount=$conn->query('SELECT COUNT(*) FROM users')->fetch_row()[0]; $teacherCount=$conn->query("SELECT COUNT(*) FROM users WHERE role='teacher'")->fetch_row()[0]; $studentCount=$conn->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetch_row()[0];
?>
<main class="main"><div class="page-head"><h1>Admin Dashboard</h1></div><div class="grid"><div class="card"><h3>Total Users</h3><strong><?= $userCount ?></strong></div><div class="card"><h3>Teachers</h3><strong><?= $teacherCount ?></strong></div><div class="card"><h3>Students</h3><strong><?= $studentCount ?></strong></div></div></main>
<?php include __DIR__.'/../includes/footer.php'; ?>
