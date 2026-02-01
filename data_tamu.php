<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

// Ambil data tamu
$stmt = $pdo->query("SELECT * FROM tamu");
$tamus = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Tamu</title>
</head>
<body>
    <h1>Data Tamu</h1>
    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Asal Instansi</th>
            <th>Keperluan</th>
            <th>Jenis Kelamin</th>
            <th>Telepon</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($tamus as $tamu): ?>
        <tr>
            <td><?php echo $tamu['nama']; ?></td>
            <td><?php echo $tamu['alamat']; ?></td>
            <td><?php echo $tamu['asal_instansi']; ?></td>
            <td><?php echo $tamu['keperluan']; ?></td>
            <td><?php echo $tamu['jenis_kelamin']; ?></td>
            <td><?php echo $tamu['telepon']; ?></td>
            <td><?php echo $tamu['tanggal']; ?></td>
            <td>
                <a href="edit_tamu.php?id=<?php echo $tamu['id']; ?>">Edit</a>
                <a href="delete_tamu.php?id=<?php echo $tamu['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>