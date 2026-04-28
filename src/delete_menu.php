<?php
require_once 'config.php';
session_start();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("SELECT name FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    $name = $stmt->fetchColumn();

    $del = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
    $del->execute([$id]);
    setFlash('success', 'Menu "' . $name . '" berhasil dihapus.');
} else {
    setFlash('error', 'ID menu tidak valid.');
}
header('Location: menu.php');
exit;
