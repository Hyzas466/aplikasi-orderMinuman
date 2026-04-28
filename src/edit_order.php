<?php
require_once 'config.php';
session_start();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: orders.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) { setFlash('error', 'Pesanan tidak ditemukan.'); header('Location: orders.php'); exit; }

$menuItems = $pdo->query("SELECT * FROM menu_items ORDER BY category, name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer = trim($_POST['customer_name'] ?? '');
    $menuId = (int)($_POST['menu_item_id'] ?? 0);
    $qty = (int)($_POST['quantity'] ?? 1);
    $size = $_POST['size'] ?? 'Medium';
    $ice = $_POST['ice_level'] ?? 'Normal';
    $sugar = $_POST['sugar_level'] ?? 'Normal';
    $notes = trim($_POST['notes'] ?? '');
    $status = $_POST['status'] ?? 'Pending';

    if ($customer && $menuId && $qty > 0) {
        $item = $pdo->prepare("SELECT price FROM menu_items WHERE id = ?");
        $item->execute([$menuId]);
        $price = $item->fetchColumn();
        $total = $price * $qty;

        $stmt = $pdo->prepare("UPDATE orders SET customer_name=?, menu_item_id=?, quantity=?, size=?, ice_level=?, sugar_level=?, notes=?, total_price=?, status=? WHERE id=?");
        $stmt->execute([$customer, $menuId, $qty, $size, $ice, $sugar, $notes, $total, $status, $id]);
        setFlash('success', 'Pesanan berhasil diperbarui!');
        header('Location: orders.php');
        exit;
    } else {
        $error = 'Mohon lengkapi semua field.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan #<?= $id ?> - SipOrder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <button class="mobile-toggle" onclick="document.querySelector('.sidebar').classList.toggle('open')">☰</button>
    <aside class="sidebar">
        <div class="sidebar-brand"><div class="logo">🥤</div><h2>SipOrder</h2></div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu</div>
            <a href="index.php" class="nav-link"><span class="icon">📊</span> Dashboard</a>
            <a href="orders.php" class="nav-link active"><span class="icon">📋</span> Pesanan</a>
            <a href="menu.php" class="nav-link"><span class="icon">🍹</span> Menu Minuman</a>
            <div class="nav-label">Aksi Cepat</div>
            <a href="create_order.php" class="nav-link"><span class="icon">➕</span> Buat Pesanan</a>
            <a href="create_menu.php" class="nav-link"><span class="icon">✏️</span> Tambah Menu</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <div><h1>Edit Pesanan #<?= $id ?></h1><p>Perbarui detail pesanan pelanggan</p></div>
            <a href="orders.php" class="btn btn-ghost">← Kembali</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="flash flash-error">❌ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="customer_name">Nama Pelanggan *</label>
                    <input type="text" id="customer_name" name="customer_name" class="form-control" required value="<?= htmlspecialchars($order['customer_name']) ?>">
                </div>

                <div class="form-group">
                    <label for="menu_item_id">Pilih Minuman *</label>
                    <select id="menu_item_id" name="menu_item_id" class="form-control" required>
                        <?php foreach ($menuItems as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= $order['menu_item_id'] == $m['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['name']) ?> (<?= $m['category'] ?>) — <?= formatRupiah($m['price']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="quantity">Jumlah *</label>
                        <input type="number" id="quantity" name="quantity" class="form-control" min="1" max="99" value="<?= $order['quantity'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="size">Ukuran</label>
                        <select id="size" name="size" class="form-control">
                            <?php foreach (['Small','Medium','Large'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['size'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="ice_level">Level Es</label>
                        <select id="ice_level" name="ice_level" class="form-control">
                            <?php foreach (['No Ice','Less Ice','Normal','Extra Ice'] as $i): ?>
                            <option value="<?= $i ?>" <?= $order['ice_level'] === $i ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="sugar_level">Level Gula</label>
                        <select id="sugar_level" name="sugar_level" class="form-control">
                            <?php foreach (['No Sugar','Less Sugar','Normal','Extra Sugar'] as $sg): ?>
                            <option value="<?= $sg ?>" <?= $order['sugar_level'] === $sg ? 'selected' : '' ?>><?= $sg ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="status">Status Pesanan</label>
                    <select id="status" name="status" class="form-control">
                        <?php foreach (['Pending','Processing','Completed','Cancelled'] as $st): ?>
                        <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="notes">Catatan</label>
                    <textarea id="notes" name="notes" class="form-control"><?= htmlspecialchars($order['notes']) ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                    <a href="orders.php" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
