<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM tamu WHERE id = ?");
$stmt->execute([$id]);

header('Location: data_tamu.php');
exit;
?>