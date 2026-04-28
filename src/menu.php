<?php
require_once 'config.php';
session_start();

$items = $pdo->query("SELECT * FROM menu_items ORDER BY category, name")->fetchAll();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Minuman - SipOrder</title>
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
            <div><h1>Menu Minuman</h1><p>Kelola daftar minuman yang tersedia</p></div>
            <a href="create_menu.php" class="btn btn-primary">➕ Tambah Menu</a>
        </div>

        <?php if ($flash): ?>
            <div class="flash flash-<?= $flash['type'] ?>"><?= $flash['type'] === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($flash['message']) ?></div>
        <?php endif; ?>

        <div class="table-container">
            <div class="table-header"><h3>Daftar Menu (<?= count($items) ?>)</h3></div>
            <?php if (count($items) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>#<?= $item['id'] ?></td>
                        <td style="color:var(--text-primary);font-weight:500"><?= htmlspecialchars($item['name']) ?></td>
                        <td><span class="category-tag cat-<?= strtolower($item['category']) ?>"><?= $item['category'] ?></span></td>
                        <td class="price"><?= formatRupiah($item['price']) ?></td>
                        <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($item['description'] ?? '-') ?></td>
                        <td>
                            <span class="badge <?= $item['is_available'] ? 'badge-available' : 'badge-unavailable' ?>">
                                <?= $item['is_available'] ? 'Tersedia' : 'Habis' ?>
                            </span>
                        </td>
                        <td style="display:flex;gap:6px">
                            <a href="edit_menu.php?id=<?= $item['id'] ?>" class="btn-icon" title="Edit">✏️</a>
                            <button class="btn-icon danger" onclick="confirmDelete(<?= $item['id'] ?>, '<?= htmlspecialchars($item['name']) ?>')" title="Hapus">🗑️</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">🍹</div>
                <h3>Belum ada menu</h3>
                <p>Tambahkan menu minuman pertamamu!</p>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <div class="modal-overlay" id="deleteModal">
        <div class="modal">
            <h3>🗑️ Hapus Menu</h3>
            <p>Apakah kamu yakin ingin menghapus <strong id="deleteName"></strong>? Semua pesanan terkait juga akan terhapus.</p>
            <div class="modal-actions">
                <button class="btn btn-ghost" onclick="closeModal()">Batal</button>
                <a href="#" id="deleteLink" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>

    <script>
    function confirmDelete(id, name) {
        document.getElementById('deleteName').textContent = name;
        document.getElementById('deleteLink').href = 'delete_menu.php?id=' + id;
        document.getElementById('deleteModal').classList.add('active');
    }
    function closeModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }
    </script>
</body>
</html>
