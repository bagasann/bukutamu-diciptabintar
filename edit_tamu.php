<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tamu WHERE id = ?");
$stmt->execute([$id]);
$tamu = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $asal_instansi = $_POST['asal_instansi'];
    $keperluan = $_POST['keperluan'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $telepon = $_POST['telepon'];

    $stmt = $pdo->prepare("UPDATE tamu SET nama = ?, alamat = ?, asal_instansi = ?, keperluan = ?, jenis_kelamin = ?, telepon = ? WHERE id = ?");
    $stmt->execute([$nama, $alamat, $asal_instansi, $keperluan, $jenis_kelamin, $telepon, $id]);

    header('Location: data_tamu.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Tamu</title>
</head>
<body>
    <h1>Edit Tamu</h1>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama" value="<?php echo $tamu['nama']; ?>" required>
        <input type="text" name="alamat" placeholder="Alamat" value="<?php echo $tamu['alamat']; ?>" required>
        <input type="text" name="asal_instansi" placeholder="Asal Instansi" value="<?php echo $tamu['asal_instansi']; ?>" required>
        <input type="text" name="keperluan" placeholder="Keperluan" value="<?php echo $tamu['keperluan']; ?>" required>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki" <?php echo $tamu['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
            <option value="Perempuan" <?php echo $tamu['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
        </select>
        <input type="text" name="telepon" placeholder="Telepon" value="<?php echo $tamu['telepon']; ?>" required>
        <button type="submit">Update</button>
    </form>
</body>
</html>