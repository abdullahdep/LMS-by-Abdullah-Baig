<?php
require_once __DIR__.'/../includes/auth_check.php'; requireRole('admin'); require_once __DIR__.'/../config/db.php';
$id=(int)($_GET['id']??0); if($id>0&&$id!==$_SESSION['user']['id']){$stmt=$conn->prepare('DELETE FROM users WHERE id=?');$stmt->bind_param('i',$id);$stmt->execute();}
redirect($_SERVER['HTTP_REFERER']??'dashboard.php');
