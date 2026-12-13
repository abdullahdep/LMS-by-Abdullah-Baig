<?php
require_once __DIR__.'/../includes/auth_check.php'; requireRole('admin'); require_once __DIR__.'/../config/db.php';
$error=''; if($_SERVER['REQUEST_METHOD']==='POST'){ $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??''; if(strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<8)$error='Enter valid details and an 8-character password.'; else{$hash=password_hash($password,PASSWORD_DEFAULT);$stmt=$conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?, ?, ?, 'teacher')");$stmt->bind_param('sss',$name,$email,$hash);$stmt->execute();flash('success','Teacher added.');redirect('manage_teachers.php');}}
$pageTitle='Add Teacher - SAMS'; include __DIR__.'/../includes/header.php'; include __DIR__.'/../includes/navbar.php'; include __DIR__.'/../includes/sidebar.php';
?>
<main class="main"><div class="page-head"><h1>Add Teacher</h1></div><div class="panel"><form method="post" class="form-grid"><?php if($error):?><div class="error"><?=e($error)?></div><?php endif?><label>Name<input name="name" required></label><label>Email<input name="email" type="email" required></label><label>Password<input name="password" type="password" minlength="8" required></label><button class="btn">Add Teacher</button></form></div></main>
<?php include __DIR__.'/../includes/footer.php'; ?>
