<aside class="sidebar">
    <?php $role = $_SESSION['user']['role'] ?? 'student'; ?>
    <?php if ($role === 'admin'): ?>
        <a href="/SAMS/admin/dashboard.php">Dashboard</a>
        <a href="/SAMS/admin/manage_students.php">Students</a>
        <a href="/SAMS/admin/manage_teachers.php">Teachers</a>
        <a href="/SAMS/admin/manage_access.php">Access Control</a>
    <?php elseif ($role === 'teacher'): ?>
        <a href="/SAMS/teacher/dashboard.php">Dashboard</a>
        <a href="/SAMS/teacher/add_assignment.php">Create Assignment</a>
        <a href="/SAMS/teacher/manage_assignments.php">Manage Assignments</a>
        <a href="/SAMS/teacher/view_submissions.php">Submissions</a>
    <?php else: ?>
        <a href="/SAMS/student/dashboard.php">Dashboard</a>
        <a href="/SAMS/student/view_assignments.php">Assignments</a>
        <a href="/SAMS/student/my_submissions.php">My Submissions</a>
        <a href="/SAMS/student/view_results.php">Results</a>
    <?php endif; ?>
</aside>
