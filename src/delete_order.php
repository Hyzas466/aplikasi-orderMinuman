<?php
require_once 'config.php';
session_start();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$id]);
    setFlash('success', 'Pesanan #' . $id . ' berhasil dihapus.');
} else {
    setFlash('error', 'ID pesanan tidak valid.');
}
header('Location: orders.php');
exit;
