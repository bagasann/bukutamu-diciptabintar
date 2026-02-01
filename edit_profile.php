<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $foto = $_FILES['foto'];

    if ($foto['name']) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($foto['name']);
        move_uploaded_file($foto['tmp_name'], $target_file);
        $foto_path = $target_file;
    } else {
        $foto_path = $user['foto'];
    }

    $stmt = $pdo->prepare("UPDATE users SET nama = ?, alamat = ?, email = ?, telepon = ?, foto = ? WHERE id = ?");
    $stmt->execute([$nama, $alamat, $email, $telepon, $foto_path, $user_id]);

    header('Location: edit_profile.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
</head>
<body>
    <h1>Edit Profile</h1>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nama" placeholder="Nama" value="<?php echo $user['nama']; ?>" required>
        <input type="text" name="alamat" placeholder="Alamat" value="<?php echo $user['alamat']; ?>" required>
        <input type="email" name="email" placeholder="Email" value="<?php echo $user['email']; ?>" required>
        <input type="text" name="telepon" placeholder="Telepon" value="<?php echo $user['telepon']; ?>" required>
        <input type="file" name="foto">
        <button type="submit">Update</button>
    </form>
</body>
</html>