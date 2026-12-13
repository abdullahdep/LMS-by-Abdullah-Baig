<?php
require_once __DIR__.'/../includes/auth_check.php';requireRole('student');require_once __DIR__.'/../config/db.php';$studentId=$_SESSION['user']['id'];$stmt=$conn->prepare('SELECT s.*,a.title,a.max_marks FROM submissions s JOIN assignments a ON a.id=s.assignment_id WHERE s.student_id=? AND s.marks IS NOT NULL ORDER BY s.graded_at DESC');$stmt->bind_param('i',$studentId);$stmt->execute();$result=$stmt->get_result();
$pageTitle='Results - SAMS';include __DIR__.'/../includes/header.php';include __DIR__.'/../includes/navbar.php';include __DIR__.'/../includes/sidebar.php';
?>
<main class="main"><div class="page-head"><h1>My Results</h1></div><?php while($row=$result->fetch_assoc()){?><div class="panel"><h2><?=e($row['title'])?></h2><p><strong>Marks:</strong> <?=$row['marks']?> / <?=$row['max_marks']?></p><p><strong>Feedback:</strong> <?=nl2br(e((string)$row['feedback']))?></p></div><?php }?></main>
<?php include __DIR__.'/../includes/footer.php'; ?>
