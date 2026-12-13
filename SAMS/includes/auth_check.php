<?php
session_start();
require_once __DIR__ . '/functions.php';

if (!isset($_SESSION['user'])) {
    redirect('/SAMS/auth/login.php');
}

function requireRole(string $role): void {
    if (($_SESSION['user']['role'] ?? '') !== $role) {
        redirect('/SAMS/index.php');
    }
}
