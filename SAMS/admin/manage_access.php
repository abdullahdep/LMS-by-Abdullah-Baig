<?php
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('admin');
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'Your session expired. Refresh the page and try again.';
    } else {
        $userId = (int) ($_POST['user_id'] ?? 0);
        $stmt = $conn->prepare("SELECT role FROM users WHERE id = ? AND role IN ('student', 'teacher')");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $target = $stmt->get_result()->fetch_assoc();

        if (!$target) {
            $error = 'That user cannot be updated.';
        } else {
            $accountActive = isset($_POST['account_active']) ? 1 : 0;
            $reason = trim((string) ($_POST['access_reason'] ?? ''));
            if (!$accountActive && $reason === '') {
                $error = 'Enter a reason before blocking account access.';
            } elseif (strlen($reason) > 1000) {
                $error = 'The access reason must be 1000 characters or fewer.';
            } else {
                $storedReason = $accountActive ? null : $reason;
                if ($target['role'] === 'student') {
                    $canSubmit = isset($_POST['can_submit_assignments']) ? 1 : 0;
                    $stmt = $conn->prepare('UPDATE users SET account_active = ?, can_submit_assignments = ?, access_reason = ? WHERE id = ?');
                    $stmt->bind_param('iisi', $accountActive, $canSubmit, $storedReason, $userId);
                } else {
                    $stmt = $conn->prepare('UPDATE users SET account_active = ?, access_reason = ? WHERE id = ?');
                    $stmt->bind_param('isi', $accountActive, $storedReason, $userId);
                }
                $stmt->execute();
                flash('success', 'Access settings saved.');
                redirect('manage_access.php');
            }
        }
    }
}

$users = $conn->query("SELECT id, name, email, role, account_active, can_submit_assignments, access_reason FROM users WHERE role IN ('student', 'teacher') ORDER BY role, name");
$pageTitle = 'Access Control - SAMS';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main">
    <div class="page-head"><h1>Access Control</h1></div>
    <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($message = flash('success')): ?><div class="flash"><?= e($message) ?></div><?php endif; ?>
    <div class="panel table-wrap">
        <table>
            <thead>
                <tr><th>User</th><th>Role</th><th>Account Access</th><th>Assignment Uploads</th><th>Block Reason</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): $formId = 'access-form-' . (int) $user['id']; ?>
                    <tr>
                        <td>
                            <form id="<?= e($formId) ?>" method="post">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                            </form>
                            <strong><?= e($user['name']) ?></strong><br><?= e($user['email']) ?>
                        </td>
                        <td><?= e(ucfirst($user['role'])) ?></td>
                        <td><label><input form="<?= e($formId) ?>" type="checkbox" name="account_active" <?= (int) $user['account_active'] ? 'checked' : '' ?>> Allow access</label></td>
                        <td>
                            <?php if ($user['role'] === 'student'): ?>
                                <label><input form="<?= e($formId) ?>" type="checkbox" name="can_submit_assignments" <?= (int) $user['can_submit_assignments'] ? 'checked' : '' ?>> Allow uploads</label>
                            <?php else: ?>
                                Not applicable
                            <?php endif; ?>
                        </td>
                        <td><input form="<?= e($formId) ?>" type="text" name="access_reason" maxlength="1000" value="<?= e((string) ($user['access_reason'] ?? '')) ?>" placeholder="e.g. Unpaid dues"></td>
                        <td><button form="<?= e($formId) ?>" class="btn btn-small" type="submit">Save</button></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>