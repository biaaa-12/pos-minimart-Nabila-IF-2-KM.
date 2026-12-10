<?php
require_once 'config/config.php';
requireLogin();

// Include models
require_once 'models/User.php';
require_once 'models/Barang.php';
require_once 'models/Penjualan.php';
require_once 'models/Pembelian.php';

$database = new Database();
$db = $database->getConnection();

// Get dashboard data based on user role
$role = $_SESSION['user_role'];
$stats = [];

if ($role === 'admin' || $role === 'kasir') {
    // Get penjualan stats
    $penjualan = new Penjualan($db);
    $total_penjualan_hari = $penjualan->getTotalPenjualanHari();
    $total_penjualan_bulan = $penjualan->getTotalPenjualanBulan();
    $total_transaksi_hari = $penjualan->getTotalTransaksiHari();
}

if ($role === 'admin' || $role === 'gudang') {
    // Get barang stats
    $barang = new Barang($db);
    $total_barang = $barang->getTotalbarang();
    $barang_expired = $barang->getbarangExpired();
    $stok_minimum = $barang->getStokMinimum();
    
    // Get pembelian stats
    $pembelian = new Pembelian($db);
    $total_pembelian_bulan = $pembelian->getTotalPembelianBulan();
}

// Get recent activities
$recent_penjualan = [];
$recent_pembelian = [];

if ($role === 'admin' || $role === 'kasir') {
    $stmt = $penjualan->readRecent(5);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $recent_penjualan[] = $row;
    }
}

if ($role === 'admin' || $role === 'gudang') {
    $stmt = $pembelian->readRecent(5);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $recent_pembelian[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
        <?php 
        require_once 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <header class="top-nav">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo $_SESSION['nama_lengkap']; ?></div>
                        <div class="user-role"><?php echo ucfirst($_SESSION['user_role']); ?></div>
                    </div>
                </div>
            </header>

           
<!-- Content -->
<div class="content">

<!-- Tombol Dark Mode -->
<div style="display: flex; justify-content: flex-end; margin-bottom: 15px;">
    <button type="button" id="darkModeToggle" style="
        background: #6841a5;
        color: white;
        border: none;
        padding: 11px 18px;
        border-radius: 10px;
        cursor: pointer;
        font-weight: bold;
    ">
        🌙 Dark Mode
    </button>
</div>

    <!-- Welcome Message -->
    <div style="
        background: linear-gradient(135deg, #6841a5, #9670d4);
        color: white;
        padding: 22px 25px;
        border-radius: 16px;
        margin-bottom: 25px;
        box-shadow: 0 5px 18px rgba(104, 65, 165, 0.18);
    ">
        <h2 style="margin: 0 0 8px; font-size: 22px;">
            Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>! 👋
        </h2>
        <p style="margin: 0; opacity: 0.9;">
            Anda login sebagai
            <strong><?php echo ucfirst($_SESSION['user_role']); ?></strong>.
            Semoga aktivitas Anda berjalan lancar.
        </p>

<div style="
    margin-top: 15px;
    padding-top: 12px;
    border-top: 1px solid rgba(255,255,255,0.3);
    font-size: 14px;
">
    🕒 <span id="jamDashboard"></span>
</div>

<script>
function updateJamDashboard() {

// Fungsi Dark Mode
const tombolDarkMode = document.getElementById('darkModeToggle');

tombolDarkMode.addEventListener('click', function() {
    document.body.classList.toggle('dark-mode');

    if (document.body.classList.contains('dark-mode')) {
        tombolDarkMode.innerHTML = '☀️ Light Mode';
    } else {
        tombolDarkMode.innerHTML = '🌙 Dark Mode';
    }
});

    const sekarang = new Date();

    document.getElementById('jamDashboard').textContent =
        sekarang.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }) + ' • ' +
        sekarang.toLocaleTimeString('id-ID');
}

updateJamDashboard();
setInterval(updateJamDashboard, 1000);
</script>

    </div>


                <?php if (($role === 'admin' || $role === 'gudang') && ($stok_minimum ?? 0) > 0): ?>
<div style="
    background: #fff4e5;
    border-left: 5px solid #f59e0b;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    color: #92400e;
">
    <strong>⚠️ Peringatan Stok Barang!</strong>
    <p style="margin: 5px 0 0;">
        Terdapat <?php echo $stok_minimum; ?>
        barang yang sudah mencapai batas stok minimum.
        Segera lakukan pengecekan stok.
    </p>
</div>
<?php endif; ?>
                <!-- Dashboard Cards -->
                <div class="dashboard-grid">
                    <?php if ($role === 'admin' || $role === 'kasir'): ?>
                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon primary">
                                <i>💰</i>
                            </div>
                            <div class="card-title">Penjualan Hari Ini</div>
                        </div>
                        <div class="card-value"><?php echo formatCurrency($total_penjualan_hari ?? 0); ?></div>
                        <div class="card-subtitle">Total pendapatan hari ini</div>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon success">
                                <i>📊</i>
                            </div>
                            <div class="card-title">Transaksi Hari Ini</div>
                        </div>
                        <div class="card-value"><?php echo $total_transaksi_hari ?? 0; ?></div>
                        <div class="card-subtitle">Jumlah transaksi hari ini</div>
                    </div>
                    <?php endif; ?>

                    <?php if ($role === 'admin' || $role === 'gudang'): ?>
                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon warning">
                                <i>💊</i>
                            </div>
                            <div class="card-title">Total barang</div>
                        </div>
                        <div class="card-value"><?php echo $total_barang ?? 0; ?></div>
                        <div class="card-subtitle">Jumlah jenis barang</div>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon danger">
                                <i>⚠️</i>
                            </div>
                            <div class="card-title">Stok Minimum</div>
                        </div>
                        <div class="card-value"><?php echo $stok_minimum ?? 0; ?></div>
                        <div class="card-subtitle">barang dengan stok minimum</div>
                    </div>
                    <?php endif; ?>

                    <?php if ($role === 'admin'): ?>
                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon info">
                                <i>📈</i>
                            </div>
                            <div class="card-title">Penjualan Bulan Ini</div>
                        </div>
                        <div class="card-value"><?php echo formatCurrency($total_penjualan_bulan ?? 0); ?></div>
                        <div class="card-subtitle">Total pendapatan bulan ini</div>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-icon primary">
                                <i>📦</i>
                            </div>
                            <div class="card-title">Pembelian Bulan Ini</div>
                        </div>
                        <div class="card-value"><?php echo formatCurrency($total_pembelian_bulan ?? 0); ?></div>
                        <div class="card-subtitle">Total pembelian bulan ini</div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Recent Activities -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
                    <?php if ($role === 'admin' || $role === 'kasir'): ?>
                    <div class="table-container">
                        <div class="table-header">
                            <h3 class="table-title">Penjualan Terbaru</h3>
                        </div>
                        <div style="padding: 0;">
                            <?php if (empty($recent_penjualan)): ?>
                                <p style="padding: 20px; text-align: center; color: #666;">Tidak ada data penjualan</p>
                            <?php else: ?>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No. Transaksi</th>
                                            <th>Total</th>
                                            <th>Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_penjualan as $row): ?>
                                        <tr>
                                            <td><?php echo $row['no_transaksi']; ?></td>
                                            <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_penjualan'])); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($role === 'admin' || $role === 'gudang'): ?>
                    <div class="table-container">
                        <div class="table-header">
                            <h3 class="table-title">Pembelian Terbaru</h3>
                        </div>
                        <div style="padding: 0;">
                            <?php if (empty($recent_pembelian)): ?>
                                <p style="padding: 20px; text-align: center; color: #666;">Tidak ada data pembelian</p>
                            <?php else: ?>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No. Faktur</th>
                                            <th>Total</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_pembelian as $row): ?>
                                        <tr>
                                            <td><?php echo $row['no_faktur']; ?></td>
                                            <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($row['tanggal_pembelian'])); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
