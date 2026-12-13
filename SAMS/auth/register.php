<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = 'student';

    if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter a valid name, email, and password of at least 8 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $name, $email, $hash, $role);
        try {
            $stmt->execute();
            flash('success', 'Account created. Please sign in.');
            redirect('login.php');
        } catch (mysqli_sql_exception $exception) {
            $error = 'An account with that email already exists.';
        }
    }
}
$pageTitle = 'Register - SAMS';
include __DIR__ . '/../includes/header.php';
?>
<main class="auth-page">
    <form class="auth-card" method="post">
        <h1>Create account</h1><p class="subtitle">Join the SAMS workspace</p>
        <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
        <div class="form-grid">
            <div><label for="name">Full name</label><input id="name" name="name" required></div>
            <div><label for="email">Email address</label><input id="email" name="email" type="email" required></div>
            <div><label for="password">Password</label><input id="password" name="password" type="password" minlength="8" required></div>
            <input type="hidden" name="role" value="student">
            <button class="btn" type="submit">Create account</button>
        </div>
        <div class="auth-links"><a href="login.php">Back to sign in</a></div>
    </form>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
