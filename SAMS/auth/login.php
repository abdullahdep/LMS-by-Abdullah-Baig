<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['user'])) redirect('/SAMS/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id, name, email, password, role, account_active, access_reason FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        if (!(int) $user['account_active']) {
            $reason = trim((string) ($user['access_reason'] ?? ''));
            $error = 'Your account access is blocked.' . ($reason !== '' ? ' Reason: ' . $reason : '');
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['id'], 'name' => $user['name'],
                'email' => $user['email'], 'role' => $user['role']
            ];
            redirect('/SAMS/index.php');
        }
    } else {
        $error = 'Invalid email or password.';
    }
}
$pageTitle = 'Login - SAMS';
include __DIR__ . '/../includes/header.php';
?>
<main class="auth-page">
    <form class="auth-card" method="post">
        <h1>SAMS</h1>
        <p class="subtitle">Student Assignment Management System</p>
        <?php $notice = flash('error'); if ($error || $notice): ?><div class="error"><?= e($error ?: $notice) ?></div><?php endif; ?>
        <div class="form-grid">
            <div><label for="email">Email address</label><input id="email" name="email" type="email" required></div>
            <div><label for="password">Password</label><input id="password" name="password" type="password" required></div>
            <button class="btn" type="submit">Sign in</button>
        </div>
        <div class="auth-links"><a href="register.php">Create account</a><a href="forgot_password.php">Forgot password?</a></div>
    </form>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
