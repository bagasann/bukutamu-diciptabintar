<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
include 'includes/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
$stmt->execute([$id]);
$status = $stmt->fetch()['status'];

$new_status = $status == 'active' ? 'inactive' : 'active';
$stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
$stmt->execute([$new_status, $id]);

header('Location: manage_operator.php');
exit;
?>