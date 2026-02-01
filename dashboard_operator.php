<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'operator') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

// Hitung total pengunjung hari ini
$stmt = $pdo->query("SELECT COUNT(*) as total FROM tamu WHERE DATE(tanggal) = CURDATE()");
$total_pengunjung = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Operator</title>
</head>
<body>
    <h1>Dashboard Operator</h1>
    <p>Total Pengunjung Hari Ini: <?php echo $total_pengunjung; ?></p>
    <a href="add_tamu.php">Tambah Tamu</a>
    <a href="edit_profile.php">Edit Profile</a>
    <a href="logout.php">Logout</a>
</body>
</html>