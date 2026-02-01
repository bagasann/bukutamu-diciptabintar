<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

// Ambil log login
$stmt = $pdo->query("SELECT log_login.*, users.username FROM log_login JOIN users ON log_login.user_id = users.id");
$logs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Log Login</title>
</head>
<body>
    <h1>Log Login</h1>
    <table border="1">
        <tr>
            <th>Username</th>
            <th>Login Time</th>
        </tr>
        <?php foreach ($logs as $log): ?>
        <tr>
            <td><?php echo $log['username']; ?></td>
            <td><?php echo $log['login_time']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>