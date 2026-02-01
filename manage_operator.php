<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

// Ambil data operator
$stmt = $pdo->query("SELECT * FROM users WHERE role = 'operator'");
$operators = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Operator</title>
</head>
<body>
    <h1>Manage Operator</h1>
    <a href="add_operator.php">Tambah Operator</a>
    <table border="1">
        <tr>
            <th>Nama</th>
            <th>NIP</th>
            <th>Jabatan</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($operators as $operator): ?>
        <tr>
            <td><?php echo $operator['nama']; ?></td>
            <td><?php echo $operator['nip']; ?></td>
            <td><?php echo $operator['jabatan']; ?></td>
            <td><?php echo $operator['alamat']; ?></td>
            <td><?php echo $operator['email']; ?></td>
            <td><?php echo $operator['telepon']; ?></td>
            <td><?php echo $operator['status']; ?></td>
            <td>
                <a href="toggle_status.php?id=<?php echo $operator['id']; ?>"><?php echo $operator['status'] == 'active' ? 'Nonaktifkan' : 'Aktifkan'; ?></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>