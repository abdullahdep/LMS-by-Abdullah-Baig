<?php
require_once __DIR__.'/../includes/auth_check.php';requireRole('student');require_once __DIR__.'/../config/db.php';$studentId=$_SESSION['user']['id'];$stmt=$conn->prepare('SELECT s.*,a.title,a.max_marks FROM submissions s JOIN assignments a ON a.id=s.assignment_id WHERE s.student_id=? ORDER BY s.submitted_at DESC');$stmt->bind_param('i',$studentId);$stmt->execute();$result=$stmt->get_result();
$pageTitle='My Submissions - SAMS';include __DIR__.'/../includes/header.php';include __DIR__.'/../includes/navbar.php';include __DIR__.'/../includes/sidebar.php';
?>
<main class="main"><div class="page-head"><h1>My Submissions</h1></div><?php if($message=flash('success')):?><div class="flash"><?=e($message)?></div><?php endif?><div class="panel table-wrap"><table><thead><tr><th>Assignment</th><th>File</th><th>Submitted</th><th>Status</th></tr></thead><tbody><?php while($row=$result->fetch_assoc()){?><tr><td><?=e($row['title'])?></td><td><?=e($row['original_name'])?></td><td><?=formatDate($row['submitted_at'])?></td><td><?=is_null($row['marks'])?'Waiting for grade':'Graded'?></td></tr><?php }?></tbody></table></div></main>
<?php include __DIR__.'/../includes/footer.php'; ?>
