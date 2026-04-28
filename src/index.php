<?php
require_once 'config.php';
session_start();

// Fetch stats
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalMenu = $pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM orders WHERE status='Completed'")->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='Pending'")->fetchColumn();

// Fetch recent orders
$orders = $pdo->query("
    SELECT o.*, m.name as menu_name, m.category 
    FROM orders o 
    JOIN menu_items m ON o.menu_item_id = m.id 
    ORDER BY o.created_at DESC 
    LIMIT 10
")->fetchAll();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SipOrder - Dashboard</title>
    <meta name="description" content="SipOrder - Aplikasi bisnis order minuman modern">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <button class="mobile-toggle" onclick="document.querySelector('.sidebar').classList.toggle('open')">☰</button>
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="logo">🥤</div>
            <h2>SipOrder</h2>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu</div>
            <a href="index.php" class="nav-link active">
                <span class="icon">📊</span> Dashboard
            </a>
            <a href="orders.php" class="nav-link">
                <span class="icon">📋</span> Pesanan
            </a>
            <a href="menu.php" class="nav-link">
                <span class="icon">🍹</span> Menu Minuman
            </a>
            <div class="nav-label">Aksi Cepat</div>
            <a href="create_order.php" class="nav-link">
                <span class="icon">➕</span> Buat Pesanan
            </a>
            <a href="create_menu.php" class="nav-link">
                <span class="icon">✏️</span> Tambah Menu
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di SipOrder — kelola pesanan minumanmu</p>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="flash flash-<?= $flash['type'] ?>">
                <?= $flash['type'] === 'success' ? '✅' : '❌' ?>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon purple">📦</div>
                <div class="stat-value"><?= $totalOrders ?></div>
                <div class="stat-label">Total Pesanan</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">💰</div>
                <div class="stat-value"><?= formatRupiah($totalRevenue) ?></div>
                <div class="stat-label">Pendapatan (Completed)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">🍹</div>
                <div class="stat-value"><?= $totalMenu ?></div>
                <div class="stat-label">Item Menu</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">⏳</div>
                <div class="stat-value"><?= $pendingOrders ?></div>
                <div class="stat-label">Menunggu Proses</div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="table-container">
            <div class="table-header">
                <h3>Pesanan Terbaru</h3>
                <a href="orders.php" class="btn btn-ghost btn-sm">Lihat Semua →</a>
            </div>
            <?php if (count($orders) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Minuman</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td style="color:var(--text-primary);font-weight:500"><?= htmlspecialchars($o['customer_name']) ?></td>
                        <td><?= htmlspecialchars($o['menu_name']) ?></td>
                        <td><?= $o['quantity'] ?></td>
                        <td class="price"><?= formatRupiah($o['total_price']) ?></td>
                        <td><span class="badge badge-<?= strtolower($o['status']) ?>"><?= $o['status'] ?></span></td>
                        <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h3>Belum ada pesanan</h3>
                <p>Buat pesanan pertamamu sekarang!</p>
            </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
