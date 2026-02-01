<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

// Hitung total pengunjung bulan ini
$stmt = $pdo->query("SELECT COUNT(*) as total FROM tamu WHERE MONTH(tanggal) = MONTH(CURRENT_DATE())");
$total_pengunjung = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>
    <h1>Dashboard Admin</h1>
    <p>Total Pengunjung Bulan Ini: <?php echo $total_pengunjung; ?></p>
    <a href="data_tamu.php">Data Tamu</a>
    <a href="manage_operator.php">Manage Operator</a>
    <a href="log_login.php">Log Login</a>
    <a href="backup_data.php">Backup Data</a>
    <a href="edit_profile.php">Edit Profile</a>
    <a href="logout.php">Logout</a>
</body>
</html>