<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $stmt = $pdo->prepare("SELECT * FROM tamu WHERE tanggal BETWEEN ? AND ?");
    $stmt->execute([$start_date, $end_date]);
    $tamus = $stmt->fetchAll();

    // Generate Excel or PDF (gunakan library seperti PhpSpreadsheet atau TCPDF)
    // Contoh sederhana untuk Excel
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="backup_data.xls"');

    echo "<table border='1'>";
    echo "<tr><th>Nama</th><th>Alamat</th><th>Asal Instansi</th><th>Keperluan</th><th>Jenis Kelamin</th><th>Telepon</th><th>Tanggal</th></tr>";
    foreach ($tamus as $tamu) {
        echo "<tr>";
        echo "<td>{$tamu['nama']}</td>";
        echo "<td>{$tamu['alamat']}</td>";
        echo "<td>{$tamu['asal_instansi']}</td>";
        echo "<td>{$tamu['keperluan']}</td>";
        echo "<td>{$tamu['jenis_kelamin']}</td>";
        echo "<td>{$tamu['telepon']}</td>";
        echo "<td>{$tamu['tanggal']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Backup Data</title>
</head>
<body>
    <h1>Backup Data</h1>
    <form method="POST">
        <input type="date" name="start_date" required>
        <input type="date" name="end_date" required>
        <button type="submit">Backup Data</button>
    </form>
</body>
</html>