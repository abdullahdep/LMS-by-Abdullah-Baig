<?php
session_start();
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user'])) {
    redirect('/SAMS/auth/login.php');
}

$userId = (int) $_SESSION['user']['id'];
$stmt = $conn->prepare('SELECT account_active, can_submit_assignments, access_reason FROM users WHERE id = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$access = $stmt->get_result()->fetch_assoc();

if (!$access || !(int) $access['account_active']) {
    $reason = trim((string) ($access['access_reason'] ?? ''));
    unset($_SESSION['user']);
    flash('error', 'Your account access is blocked.' . ($reason !== '' ? ' Reason: ' . $reason : ''));
    redirect('/SAMS/auth/login.php');
}

$_SESSION['user']['can_submit_assignments'] = (int) $access['can_submit_assignments'];

function requireRole(string $role): void {
    if (($_SESSION['user']['role'] ?? '') !== $role) {
        redirect('/SAMS/index.php');
    }
}
