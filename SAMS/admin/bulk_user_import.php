<?php
require_once __DIR__.'/../includes/auth_check.php'; requireRole('admin'); require_once __DIR__.'/../config/db.php';

if (isset($_GET['template'])) {
    $role = $_GET['template'] === 'teacher' ? 'teacher' : 'student';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="'. $role .'_import_template.csv"');
    echo "name,email,password\r\n";
    echo "Example $role,example@school.test,Password123!\r\n";
    exit;
}

$error = '';
$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? 'student';
    if (!in_array($role, ['student', 'teacher'], true)) {
        $error = 'Choose a valid user role.';
    } elseif (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Choose a CSV file to upload.';
    } else {
        $file = $_FILES['csv_file'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($extension !== 'csv') {
            $error = 'Please upload an Excel-compatible CSV (.csv) file.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $error = 'The CSV file must be smaller than 5 MB.';
        } else {
            $handle = fopen($file['tmp_name'], 'r');
            if (!$handle) {
                $error = 'The uploaded file could not be read.';
            } else {
                $header = fgetcsv($handle, 0, ',', '"', '');
                if ($header) {
                    $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
                    $header = array_map(fn($value) => strtolower(trim((string)$value)), $header);
                }

                if (!$header || $header !== ['name', 'email', 'password']) {
                    $error = 'The CSV header must be: name,email,password';
                } else {
                    $created = 0;
                    $line = 1;
                    $insert = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?, ?, ?, ?) ");

                    while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
                        $line++;
                        if (count($row) === 1 && trim((string)$row[0]) === '') continue;
                        if (count($row) !== 3) {
                            $errors[] = "Line $line: expected 3 columns.";
                            continue;
                        }

                        [$name, $email, $password] = array_map(fn($value) => trim((string)$value), $row);
                        $email = strtolower($email);

                        if (strlen($name) < 2) {
                            $errors[] = "Line $line: name is required.";
                            continue;
                        }
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $errors[] = "Line $line: invalid email '$email'.";
                            continue;
                        }
                        if (strlen($password) < 8) {
                            $errors[] = "Line $line: password must contain at least 8 characters.";
                            continue;
                        }

                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $insert->bind_param('ssss', $name, $email, $hash, $role);
                        try {
                            $insert->execute();
                            $created++;
                        } catch (mysqli_sql_exception $exception) {
                            $errors[] = "Line $line: '$email' could not be created; the email may already exist.";
                        }
                    }

                    fclose($handle);
                    $success = "$created $role account(s) created successfully.";
                    if ($created === 0) $success = '';
                }
            }
        }
    }
}

$pageTitle='Bulk User Import - SAMS';
include __DIR__.'/../includes/header.php';
include __DIR__.'/../includes/navbar.php';
include __DIR__.'/../includes/sidebar.php';
?>
<main class="main">
    <div class="page-head"><h1>Bulk User Import</h1></div>
    <div class="panel">
        <?php if ($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
        <?php if ($success): ?><div class="flash"><?=e($success)?></div><?php endif; ?>
        <?php if ($errors): ?><div class="error"><strong>Some rows were not imported:</strong><br><?=nl2br(e(implode("\n", $errors)))?></div><?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="form-grid">
            <label>Account Type
                <select name="role">
                    <option value="student">Students</option>
                    <option value="teacher">Teachers</option>
                </select>
            </label>
            <label>Excel-compatible CSV File
                <input type="file" name="csv_file" accept=".csv,text/csv" required>
            </label>
            <div class="actions">
                <button class="btn" type="submit">Import Users</button>
                <a class="btn btn-secondary" href="?template=student">Student CSV Template</a>
                <a class="btn btn-secondary" href="?template=teacher">Teacher CSV Template</a>
            </div>
        </form>
    </div>
</main>
<?php include __DIR__.'/../includes/footer.php'; ?>
