<?php
require_once 'config.php';
session_start();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: menu.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) { setFlash('error', 'Menu tidak ditemukan.'); header('Location: menu.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = $_POST['category'] ?? 'Lainnya';
    $price = (float)($_POST['price'] ?? 0);
    $desc = trim($_POST['description'] ?? '');
    $available = isset($_POST['is_available']) ? 1 : 0;

    if ($name && $price > 0) {
        $stmt = $pdo->prepare("UPDATE menu_items SET name=?, category=?, price=?, description=?, is_available=? WHERE id=?");
        $stmt->execute([$name, $category, $price, $desc, $available, $id]);
        setFlash('success', 'Menu "' . $name . '" berhasil diperbarui!');
        header('Location: menu.php');
        exit;
    } else {
        $error = 'Nama dan harga wajib diisi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - SipOrder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <button class="mobile-toggle" onclick="document.querySelector('.sidebar').classList.toggle('open')">☰</button>
    <aside class="sidebar">
        <div class="sidebar-brand"><div class="logo">🥤</div><h2>SipOrder</h2></div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu</div>
            <a href="index.php" class="nav-link"><span class="icon">📊</span> Dashboard</a>
            <a href="orders.php" class="nav-link"><span class="icon">📋</span> Pesanan</a>
            <a href="menu.php" class="nav-link active"><span class="icon">🍹</span> Menu Minuman</a>
            <div class="nav-label">Aksi Cepat</div>
            <a href="create_order.php" class="nav-link"><span class="icon">➕</span> Buat Pesanan</a>
            <a href="create_menu.php" class="nav-link"><span class="icon">✏️</span> Tambah Menu</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <div><h1>Edit Menu</h1><p>Perbarui detail menu minuman</p></div>
            <a href="menu.php" class="btn btn-ghost">← Kembali</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="flash flash-error">❌ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="name">Nama Minuman *</label>
                    <input type="text" id="name" name="name" class="form-control" required value="<?= htmlspecialchars($item['name']) ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Kategori *</label>
                        <select id="category" name="category" class="form-control" required>
                            <?php foreach (['Kopi','Teh','Jus','Smoothie','Milkshake','Lainnya'] as $c): ?>
                            <option value="<?= $c ?>" <?= $item['category'] === $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="price">Harga (Rp) *</label>
                        <input type="number" id="price" name="price" class="form-control" min="1000" step="500" required value="<?= $item['price'] ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" class="form-control"><?= htmlspecialchars($item['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
                        <input type="checkbox" name="is_available" value="1" <?= $item['is_available'] ? 'checked' : '' ?> style="width:18px;height:18px;accent-color:var(--accent)">
                        <span>Tersedia untuk dipesan</span>
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                    <a href="menu.php" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
