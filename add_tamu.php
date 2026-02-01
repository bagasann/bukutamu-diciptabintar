<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'operator') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $asal_instansi = $_POST['asal_instansi'];
    $keperluan = $_POST['keperluan'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $telepon = $_POST['telepon'];

    $stmt = $pdo->prepare("INSERT INTO tamu (nama, alamat, asal_instansi, keperluan, jenis_kelamin, telepon) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nama, $alamat, $asal_instansi, $keperluan, $jenis_kelamin, $telepon]);

    header('Location: dashboard_operator.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tamu</title>
</head>
<body>
    <h1>Tambah Tamu</h1>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="text" name="alamat" placeholder="Alamat" required>
        <input type="text" name="asal_instansi" placeholder="Asal Instansi" required>
        <input type="text" name="keperluan" placeholder="Keperluan" required>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
        <input type="text" name="telepon" placeholder="Telepon" required>
        <button type="submit">Tambah</button>
    </form>
</body>
</html>