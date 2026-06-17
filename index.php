<?php
include 'config/koneksi.php';

function tableCount($koneksi, $table) {
    $result = mysqli_query($koneksi, "SELECT COUNT(*) FROM `$table`");
    return $result ? (int) mysqli_fetch_row($result)[0] : 0;
}

$totalTransaksi = tableCount($koneksi, 'transaksi');
$totalPelanggan = tableCount($koneksi, 'pelanggan');
$totalLayanan = tableCount($koneksi, 'layanan');

$todayTransaksi = 0;
$revenueToday = 0;
$totalRevenue = 0;
$latestActivities = [];

$todayQuery = mysqli_query($koneksi, "SELECT COUNT(*) AS total_today, COALESCE(SUM(total_harga), 0) AS revenue_today FROM transaksi WHERE DATE(tanggal_masuk) = CURDATE()");
if ($todayQuery) {
    $todayRow = mysqli_fetch_assoc($todayQuery);
    $todayTransaksi = (int) ($todayRow['total_today'] ?? 0);
    $revenueToday = (int) ($todayRow['revenue_today'] ?? 0);
}

$revenueWeek = 0;
$statusCounts = [
    'proses' => 0,
    'selesai' => 0,
    'diambil' => 0,
];

$revenueWeekQuery = mysqli_query($koneksi, "SELECT COALESCE(SUM(total_harga), 0) AS revenue_week FROM transaksi WHERE tanggal_masuk >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
if ($revenueWeekQuery) {
    $weekRow = mysqli_fetch_assoc($revenueWeekQuery);
    $revenueWeek = (int) ($weekRow['revenue_week'] ?? 0);
}

$statusQuery = mysqli_query($koneksi, "SELECT
    SUM(status = 'proses') AS proses,
    SUM(status = 'selesai') AS selesai,
    SUM(status = 'diambil') AS diambil
    FROM transaksi");
if ($statusQuery) {
    $statusRow = mysqli_fetch_assoc($statusQuery);
    $statusCounts['proses'] = (int) ($statusRow['proses'] ?? 0);
    $statusCounts['selesai'] = (int) ($statusRow['selesai'] ?? 0);
    $statusCounts['diambil'] = (int) ($statusRow['diambil'] ?? 0);
}

$revenueQuery = mysqli_query($koneksi, "SELECT COALESCE(SUM(total_harga), 0) AS total_revenue FROM transaksi");
if ($revenueQuery) {
    $revenueRow = mysqli_fetch_assoc($revenueQuery);
    $totalRevenue = (int) ($revenueRow['total_revenue'] ?? 0);
}

$activityQuery = mysqli_query($koneksi, "SELECT t.status, t.tanggal_masuk, t.total_harga, COALESCE(p.nama, 'Pelanggan') AS pelanggan_nama, l.nama_layanan AS layanan FROM transaksi t LEFT JOIN pelanggan p ON t.pelanggan_id = p.id LEFT JOIN detail_transaksi d ON t.id = d.transaksi_id LEFT JOIN layanan l ON d.layanan_id = l.id ORDER BY t.id DESC LIMIT 3");
if ($activityQuery) {
    while ($row = mysqli_fetch_assoc($activityQuery)) {
        $latestActivities[] = $row;
    }
}

include 'includes/header.php';
?>

<div class="dashboard-hero card">
    <div class="hero-left">
        <p class="hero-label">Selamat datang kembali, Admin</p>
        <h1>Dashboard Utama</h1>
        <p class="hero-description">Kelola pelanggan, layanan, dan transaksi laundry dengan tampilan yang bersih dan elegan.</p>
        <div class="hero-actions">
            <a href="/londriyuk/pages/transaksi.php" class="btn">Catat Transaksi</a>
            <a href="/londriyuk/pages/layanan.php" class="btn btn-secondary">Atur Layanan</a>
        </div>
    </div>
    <div class="hero-cards">
        <div class="mini-card">
            <p>Total Transaksi</p>
            <strong><?php echo $totalTransaksi; ?></strong>
        </div>
        <div class="mini-card">
            <p>Pelanggan Aktif</p>
            <strong><?php echo $totalPelanggan; ?></strong>
        </div>
        <div class="mini-card">
            <p>Layanan Tersedia</p>
            <strong><?php echo $totalLayanan; ?></strong>
        </div>
    </div>
</div>

<div class="grid-dashboard">
    <div class="card activity-card">
        <div class="section-title">
            <div>
                <h2>Aktivitas Terbaru</h2>
                <p class="section-subtitle">Lihat catatan transaksi terbaru dan pelanggan aktif.</p>
            </div>
        </div>
        <div class="activity-list">
            <?php if (count($latestActivities) === 0): ?>
                <div class="activity-item">
                    <div class="activity-avatar">⌛</div>
                    <div>
                        <strong>Tidak ada aktivitas terbaru</strong>
                        <p>Belum ada transaksi baru untuk ditampilkan.</p>
                    </div>
                    <span class="activity-time">--</span>
                </div>
            <?php else: ?>
                <?php foreach ($latestActivities as $activity): ?>
                    <div class="activity-item">
                        <div class="activity-avatar">🧺</div>
                        <div>
                            <strong><?php echo htmlspecialchars($activity['pelanggan_nama'] ?: 'Pelanggan'); ?></strong>
                            <p><?php echo htmlspecialchars($activity['layanan'] . ' • ' . ucfirst($activity['status'])); ?></p>
                        </div>
                        <span class="activity-time"><?php echo htmlspecialchars(date('H:i', strtotime($activity['tanggal_masuk']))); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="card stats-panel">
        <div class="section-title">
            <div>
                <h2>Ringkasan Cepat</h2>
                <p class="section-subtitle">Statistik utama untuk operasional laundry Anda.</p>
            </div>
        </div>
        <div class="stats-panel-grid">
            <div class="panel-item">
                <p>Transaksi Hari Ini</p>
                <strong><?php echo $todayTransaksi; ?></strong>
            </div>
            <div class="panel-item">
                <p>Proses</p>
                <strong><?php echo $statusCounts['proses']; ?></strong>
            </div>
            <div class="panel-item">
                <p>Selesai</p>
                <strong><?php echo $statusCounts['selesai']; ?></strong>
            </div>
            <div class="panel-item">
                <p>Diambil</p>
                <strong><?php echo $statusCounts['diambil']; ?></strong>
            </div>
            <div class="panel-item">
                <p>Total Revenue</p>
                <strong><?php echo 'Rp ' . number_format($totalRevenue, 0, ',', '.'); ?></strong>
            </div>
            <div class="panel-item">
                <p>Pendapatan Mingguan</p>
                <strong><?php echo 'Rp ' . number_format($revenueWeek, 0, ',', '.'); ?></strong>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>