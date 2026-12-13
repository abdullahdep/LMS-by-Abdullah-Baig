<?php
session_start();
if (isset($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    header('Location: /SAMS/' . $role . '/dashboard.php');
    exit;
}
header('Location: /SAMS/auth/login.php');
exit;
