<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/header.php';

$totalTransaksi = 0;
$totalPendapatan = 0;
$lastRows = [];

$queryTotal = mysqli_query($koneksi, "SELECT COUNT(*) AS total, SUM(total_harga) AS pendapatan FROM transaksi");
if ($queryTotal) {
    $rowTotal = mysqli_fetch_assoc($queryTotal);
    $totalTransaksi = (int) ($rowTotal['total'] ?? 0);
    $totalPendapatan = (float) ($rowTotal['pendapatan'] ?? 0);
}

$queryLast = mysqli_query($koneksi, "SELECT t.*, p.nama AS pelanggan_nama FROM transaksi t LEFT JOIN pelanggan p ON t.pelanggan_id = p.id ORDER BY t.id DESC LIMIT 5");
if ($queryLast) {
    while ($row = mysqli_fetch_assoc($queryLast)) {
        $lastRows[] = $row;
    }
}
?>

<div class="card" id="report">
    <div class="section-title">
        <div>
            <h1>Laporan Transaksi</h1>
            <p class="section-subtitle">Ringkasan transaksi terbaru dan total pendapatan.</p>
        </div>
        <a href="#" class="btn no-print" id="print-report">Cetak Laporan</a>
    </div>

    <!-- Laporan Tools Section -->
    <div class="laporan-tools no-print" style="display:grid;grid-template-columns:auto 1fr;gap:20px;align-items:center;margin-bottom:24px;">
        <!-- Preset Buttons -->
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="btn btn-secondary" id="preset-today" style="font-size:0.9rem;">Hari Ini</button>
            <button type="button" class="btn btn-secondary" id="preset-7days" style="font-size:0.9rem;">7 Hari</button>
            <button type="button" class="btn btn-secondary" id="preset-month" style="font-size:0.9rem;">Bulan Ini</button>
        </div>

        <!-- Export Form -->
        <form action="/londriyuk/pages/laporan_export.php" method="get" style="display:grid;grid-template-columns:auto 1fr auto 1fr auto auto;gap:12px;align-items:center;padding:14px 16px;background:rgba(59,130,246,0.04);border-radius:18px;">
            <label style="font-weight:600;color:#475569;font-size:0.95rem;">Dari:</label>
            <input type="date" name="start_date" id="export-start" style="padding:8px 10px;border:1px solid rgba(59,130,246,0.18);border-radius:12px;font-size:0.95rem;" />
            <label style="font-weight:600;color:#475569;font-size:0.95rem;">Sampai:</label>
            <input type="date" name="end_date" id="export-end" style="padding:8px 10px;border:1px solid rgba(59,130,246,0.18);border-radius:12px;font-size:0.95rem;" />
            <button type="submit" class="btn btn-secondary" style="font-size:0.9rem;">Export PDF</button>
            <button type="button" class="btn" id="btn-preview" style="font-size:0.9rem;">Preview</button>
        </form>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <p>Transaksi Total</p>
            <p class="stat"><?php echo $totalTransaksi; ?></p>
        </div>
        <div class="stat-card">
            <p>Total Pendapatan</p>
            <p class="stat">Rp <?php echo number_format($totalPendapatan, 0, ',', '.'); ?></p>
        </div>
        <div class="stat-card">
            <p>Data Terbaru</p>
            <p class="stat"><?php echo count($lastRows); ?></p>
        </div>
    </div>

    <div class="card" style="margin-top: 24px; padding: 24px;">
        <h2 style="margin-top: 0;">5 Transaksi Terakhir</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($lastRows)) {
                        echo "<tr><td colspan='4' style='padding: 18px;'>Belum ada transaksi terbaru.</td></tr>";
                    } else {
                        foreach ($lastRows as $row) {
                            $statusRaw = strtolower($row['status'] ?? 'proses');
                            $status = ucfirst($statusRaw);
                            $badgeClass = $statusRaw === 'selesai' ? 'success' : ($statusRaw === 'diambil' ? 'success' : 'pending');
                            echo "<tr>" .
                                 "<td>" . htmlspecialchars($row['pelanggan_nama'] ?? '-') . "</td>" .
                                 "<td>" . htmlspecialchars($row['layanan'] ?? '-') . "</td>" .
                                 "<td>Rp " . number_format($row['total_harga'] ?? 0, 0, ',', '.') . "</td>" .
                                 "<td><span class='status-badge $badgeClass'>" . $status . "</span></td>" .
                                 "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
