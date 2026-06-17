<?php
use Dompdf\Dompdf;
use Dompdf\Options;

require_once __DIR__ . '/../config/koneksi.php';

// Read optional date filters from GET
$startDate = isset($_GET['start_date']) ? trim($_GET['start_date']) : '';
$endDate = isset($_GET['end_date']) ? trim($_GET['end_date']) : '';

// Validate dates (YYYY-MM-DD format)
$startValid = preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) ? $startDate : '';
$endValid = preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) ? $endDate : '';

// Build WHERE clause with simple >= and <= operators
$where = '';
if ($startValid && $endValid) {
    $where = " WHERE t.tanggal_masuk >= '" . $startValid . " 00:00:00' AND t.tanggal_masuk <= '" . $endValid . " 23:59:59'";
} elseif ($startValid) {
    $where = " WHERE t.tanggal_masuk >= '" . $startValid . " 00:00:00'";
} elseif ($endValid) {
    $where = " WHERE t.tanggal_masuk <= '" . $endValid . " 23:59:59'";
}

// Fetch summary data
$totalTransaksi = 0;
$totalPendapatan = 0;
$rows = [];

$sqlTotal = "SELECT COUNT(*) AS total, SUM(t.total_harga) AS pendapatan FROM transaksi t" . $where;
$tq = mysqli_query($koneksi, $sqlTotal);
if ($tq) {
    $rt = mysqli_fetch_assoc($tq);
    $totalTransaksi = (int) ($rt['total'] ?? 0);
    $totalPendapatan = (float) ($rt['pendapatan'] ?? 0);
} else {
    if (isset($_GET['debug']) && $_GET['debug']) {
        echo "<pre>SQL Error: " . htmlspecialchars(mysqli_error($koneksi)) . "\n\nSQL: " . htmlspecialchars($sqlTotal) . "</pre>";
    }
}

// Fetch transaction data
$sqlMain = "SELECT t.*, p.nama AS pelanggan_nama FROM transaksi t LEFT JOIN pelanggan p ON t.pelanggan_id = p.id" . $where . " ORDER BY t.id DESC LIMIT 100";
$q = mysqli_query($koneksi, $sqlMain);
if ($q) {
    while ($r = mysqli_fetch_assoc($q)) {
        $rows[] = $r;
    }
} else {
    if (isset($_GET['debug']) && $_GET['debug']) {
        echo "<pre>SQL Error: " . htmlspecialchars(mysqli_error($koneksi)) . "\n\nSQL: " . htmlspecialchars($sqlMain) . "</pre>";
    }
}


// Build styles inline
$style = '';
$styleFile1 = __DIR__ . '/../assets/css/style.css';
$styleFile2 = __DIR__ . '/../assets/css/print.css';
if (file_exists($styleFile1)) $style .= file_get_contents($styleFile1);
if (file_exists($styleFile2)) $style .= file_get_contents($styleFile2);

// Build HTML report
$html = '<!doctype html><html><head><meta charset="utf-8"><title>Laporan Transaksi</title>';
$html .= '<style>' . $style . ' body { background: #fff; }</style>';
$html .= '</head><body>';
$html .= '<div id="report">';
$html .= '<h1 style="margin:0 0 6px;">Laporan Transaksi</h1>';
if ($startValid || $endValid) {
    $label = 'Rentang: ' . ($startValid ?: '—') . ' s/d ' . ($endValid ?: '—');
    $html .= '<p style="margin:0 0 6px; font-weight:600;">' . $label . '</p>';
}
$html .= '<p style="margin:0 0 18px;">Total Transaksi: <strong>' . $totalTransaksi . '</strong> — Total Pendapatan: <strong>Rp ' . number_format($totalPendapatan,0,',','.') . '</strong></p>';
$html .= '<table><thead><tr><th>Pelanggan</th><th>Layanan</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>';
if (empty($rows)) {
    $html .= '<tr><td colspan="5">Tidak ada data transaksi.</td></tr>';
} else {
    foreach ($rows as $row) {
        $status = ucfirst(strtolower($row['status'] ?? 'proses'));
        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars($row['pelanggan_nama'] ?? '-') . '</td>';
        $html .= '<td>' . htmlspecialchars($row['layanan'] ?? '-') . '</td>';
        $html .= '<td>Rp ' . number_format($row['total_harga'] ?? 0,0,',','.') . '</td>';
        $html .= '<td>' . $status . '</td>';
        $html .= '<td>' . htmlspecialchars($row['tanggal_masuk'] ?? '-') . '</td>';
        $html .= '</tr>';
    }
}
$html .= '</tbody></table>';
$html .= '</div></body></html>';

// If ?preview=1, show HTML preview (include header/footer for context)
if (isset($_GET['preview']) && $_GET['preview']) {
    include __DIR__ . '/../includes/header.php';
    echo $html;
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// Otherwise attempt to generate PDF using Dompdf
$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
    include __DIR__ . '/../includes/header.php';
    ?>
    <div class="card">
        <h2>Export PDF - Dompdf tidak ditemukan</h2>
        <p class="section-subtitle">Untuk menggunakan fitur export PDF server-side, install <strong>dompdf/dompdf</strong> via Composer.</p>
        <pre>composer require dompdf/dompdf</pre>
        <p>Jika Anda tidak menggunakan Composer, Anda dapat menggunakan opsi <em>Print</em> di halaman laporan atau memasang Composer terlebih dahulu.</p>
        <p><a href="/londriyuk/pages/laporan.php" class="btn">Kembali ke Laporan</a></p>
    </div>
    <?php
    include __DIR__ . '/../includes/footer.php';
    exit;
}

require_once $autoload;

// Setup Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Stream PDF to browser
$dompdf->stream('laporan-transaksi.pdf', ['Attachment' => false]);
exit;
