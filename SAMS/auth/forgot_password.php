<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = 'If an account exists for that email, password-reset instructions will be sent.';
}
$pageTitle = 'Forgot Password - SAMS';
include __DIR__ . '/../includes/header.php';
?>
<main class="auth-page">
    <form class="auth-card" method="post">
        <h1>Reset password</h1><p class="subtitle">Enter your account email</p>
        <?php if ($message): ?><div class="flash"><?= e($message) ?></div><?php endif; ?>
        <div class="form-grid"><div><label for="email">Email address</label><input id="email" name="email" type="email" required></div><button class="btn" type="submit">Continue</button></div>
        <div class="auth-links"><a href="login.php">Back to sign in</a></div>
    </form>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
