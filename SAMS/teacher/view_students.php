<?php
require_once __DIR__.'/../includes/auth_check.php';requireRole('teacher');require_once __DIR__.'/../config/db.php';$result=$conn->query("SELECT id,name,email,created_at FROM users WHERE role='student' ORDER BY name");
$pageTitle='Students - SAMS';include __DIR__.'/../includes/header.php';include __DIR__.'/../includes/navbar.php';include __DIR__.'/../includes/sidebar.php';
?>
<main class="main"><div class="page-head"><h1>Students</h1></div><div class="panel table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Joined</th></tr></thead><tbody><?php while($row=$result->fetch_assoc()){?><tr><td><?=e($row['name'])?></td><td><?=e($row['email'])?></td><td><?=formatDate($row['created_at'])?></td></tr><?php }?></tbody></table></div></main>
<?php include __DIR__.'/../includes/footer.php'; ?>
