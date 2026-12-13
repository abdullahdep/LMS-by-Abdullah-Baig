<?php
require_once __DIR__.'/../includes/auth_check.php'; requireRole('admin'); require_once __DIR__.'/../config/db.php';
$result=$conn->query("SELECT id,name,email,created_at FROM users WHERE role='teacher' ORDER BY created_at DESC");
$pageTitle='Manage Teachers - SAMS'; include __DIR__.'/../includes/header.php'; include __DIR__.'/../includes/navbar.php'; include __DIR__.'/../includes/sidebar.php';
?>
<main class="main"><div class="page-head"><h1>Teachers</h1><div class="actions"><a class="btn btn-secondary" href="bulk_user_import.php">Bulk Import</a><a class="btn" href="add_teacher.php">Add Teacher</a></div></div><div class="panel table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Joined</th><th>Actions</th></tr></thead><tbody><?php while($row=$result->fetch_assoc()){ ?><tr><td><?=e($row['name'])?></td><td><?=e($row['email'])?></td><td><?=formatDate($row['created_at'])?></td><td class="actions"><a class="btn btn-secondary btn-small" href="edit_user.php?id=<?=$row['id']?>">Edit</a><a class="btn btn-danger btn-small" data-confirm="Delete this teacher?" href="delete_user.php?id=<?=$row['id']?>">Delete</a></td></tr><?php } ?></tbody></table></div></main>
<?php include __DIR__.'/../includes/footer.php'; ?>
