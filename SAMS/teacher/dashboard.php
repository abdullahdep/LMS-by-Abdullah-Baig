<?php
require_once __DIR__.'/../includes/auth_check.php';requireRole('teacher');require_once __DIR__.'/../config/db.php';$teacherId=$_SESSION['user']['id'];
$stmt=$conn->prepare("SELECT COUNT(*) FROM assignments WHERE teacher_id=?");$stmt->bind_param('i',$teacherId);$stmt->execute();$assignmentCount=$stmt->get_result()->fetch_row()[0];
$stmt=$conn->prepare("SELECT COUNT(*) FROM submissions s JOIN assignments a ON a.id=s.assignment_id WHERE a.teacher_id=?");$stmt->bind_param('i',$teacherId);$stmt->execute();$submissionCount=$stmt->get_result()->fetch_row()[0];
$pageTitle='Teacher Dashboard - SAMS';include __DIR__.'/../includes/header.php';include __DIR__.'/../includes/navbar.php';include __DIR__.'/../includes/sidebar.php';
?>
<main class="main"><div class="page-head"><h1>Welcome, <?=e($_SESSION['user']['name'])?></h1><a class="btn" href="add_assignment.php">Create Assignment</a></div><div class="grid"><div class="card"><h3>Assignments</h3><strong><?=$assignmentCount?></strong></div><div class="card"><h3>Submissions</h3><strong><?=$submissionCount?></strong></div></div></main>
<?php include __DIR__.'/../includes/footer.php'; ?>
