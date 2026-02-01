<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $nip = $_POST['nip'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, nama, nip, jabatan, alamat, email, telepon, status) VALUES (?, ?, 'operator', ?, ?, ?, ?, ?, ?, 'active')");
    $stmt->execute([$username, $password, $nama, $nip, $jabatan, $alamat, $email, $telepon]);

    header('Location: manage_operator.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Operator</title>
</head>
<body>
    <h1>Tambah Operator</h1>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="text" name="nip" placeholder="NIP" required>
        <input type="text" name="jabatan" placeholder="Jabatan" required>
        <input type="text" name="alamat" placeholder="Alamat" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="telepon" placeholder="Telepon" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Tambah</button>
    </form>
</body>
</html>