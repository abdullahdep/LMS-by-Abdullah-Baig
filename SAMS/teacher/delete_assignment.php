<?php
require_once __DIR__.'/../includes/auth_check.php';requireRole('teacher');require_once __DIR__.'/../config/db.php';$id=(int)($_GET['id']??0);$stmt=$conn->prepare('DELETE FROM assignments WHERE id=? AND teacher_id=?');$stmt->bind_param('ii',$id,$_SESSION['user']['id']);$stmt->execute();redirect('manage_assignments.php');
