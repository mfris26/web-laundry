<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/header.php';

$message = '';
$error = '';
$pelanggan_id = '';
$layanan_id = '';
$berat = '';
$total_harga = '';
$status = 'proses';

$pelangganOptions = [];
$layananOptions = [];

$pelangganQuery = mysqli_query($koneksi, "SELECT id, nama FROM pelanggan ORDER BY nama ASC");
if ($pelangganQuery) {
    while ($row = mysqli_fetch_assoc($pelangganQuery)) {
        $pelangganOptions[] = $row;
    }
}

$layananQuery = mysqli_query($koneksi, "SELECT id, nama_layanan, harga_per_kg FROM layanan ORDER BY nama_layanan ASC");
if ($layananQuery) {
    while ($row = mysqli_fetch_assoc($layananQuery)) {
        $layananOptions[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'], $_POST['transaksi_id'], $_POST['new_status'])) {
        $transaksi_id = (int) $_POST['transaksi_id'];
        $new_status = trim($_POST['new_status']);
        $allowedStatuses = ['proses', 'selesai', 'diambil'];

        if ($transaksi_id <= 0 || !in_array($new_status, $allowedStatuses, true)) {
            $error = 'Status transaksi tidak valid.';
        } else {
            $updateStmt = mysqli_prepare($koneksi, "UPDATE transaksi SET status = ? WHERE id = ?");
            if ($updateStmt) {
                mysqli_stmt_bind_param($updateStmt, 'si', $new_status, $transaksi_id);
                if (mysqli_stmt_execute($updateStmt)) {
                    $message = 'Status transaksi berhasil diperbarui.';
                } else {
                    $error = 'Gagal memperbarui status: ' . mysqli_stmt_error($updateStmt);
                }
                mysqli_stmt_close($updateStmt);
            } else {
                $error = 'Error persiapan update status: ' . mysqli_error($koneksi);
            }
        }
    } else {
        $pelanggan_id = trim($_POST['pelanggan_id'] ?? '');
        $layanan_id = trim($_POST['layanan_id'] ?? '');
        $berat = trim($_POST['berat'] ?? '');
        $status = $_POST['status'] ?? 'proses';

        if ($pelanggan_id === '' || $layanan_id === '' || $berat === '') {
            $error = 'Semua field wajib diisi.';
        } elseif (!is_numeric($berat) || $berat <= 0) {
            $error = 'Berat harus berupa angka positif.';
        } else {
            $layananDetail = mysqli_query($koneksi, "SELECT harga_per_kg FROM layanan WHERE id = " . (int)$layanan_id . " LIMIT 1");
            if (!$layananDetail || mysqli_num_rows($layananDetail) === 0) {
                $error = 'Layanan tidak ditemukan.';
            } else {
                $rowLayanan = mysqli_fetch_assoc($layananDetail);
                $harga_per_kg = (float) $rowLayanan['harga_per_kg'];
                $subtotal = round($berat * $harga_per_kg);
                $total_harga = $subtotal;
            }
        }

        if (!$error) {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi (pelanggan_id, total_harga, status) VALUES (?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'iis', $pelanggan_id, $total_harga, $status);
                if (mysqli_stmt_execute($stmt)) {
                    $transaksi_id = mysqli_insert_id($koneksi);
                    $detailStmt = mysqli_prepare($koneksi, "INSERT INTO detail_transaksi (transaksi_id, layanan_id, berat, subtotal) VALUES (?, ?, ?, ?)");
                    if ($detailStmt) {
                        mysqli_stmt_bind_param($detailStmt, 'iidi', $transaksi_id, $layanan_id, $berat, $total_harga);
                        mysqli_stmt_execute($detailStmt);
                        mysqli_stmt_close($detailStmt);
                    }
                    $message = 'Transaksi berhasil disimpan.';
                    $pelanggan_id = '';
                    $layanan_id = '';
                    $total_harga = '';
                    $status = 'proses';
                } else {
                    $error = 'Gagal menyimpan transaksi: ' . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = 'Error persiapan query: ' . mysqli_error($koneksi);
            }
        }
    }
}

$transaksiQuery = mysqli_query($koneksi, "SELECT t.id, t.status, t.tanggal_masuk, t.total_harga, p.nama AS nama_pelanggan, l.nama_layanan FROM transaksi t LEFT JOIN pelanggan p ON t.pelanggan_id = p.id LEFT JOIN detail_transaksi d ON t.id = d.transaksi_id LEFT JOIN layanan l ON d.layanan_id = l.id ORDER BY t.id DESC LIMIT 20");
?>

<div class="card">
    <div class="section-title">
        <div>
            <h1>Transaksi</h1>
            <p class="section-subtitle">Catat transaksi baru dan lihat riwayat transaksi.</p>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="card" style="border-left: 4px solid #22c55e; margin-bottom: 20px;">
            <p style="margin: 0; color: #166534;"><?php echo htmlspecialchars($message); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="card" style="border-left: 4px solid #ef4444; margin-bottom: 20px;">
            <p style="margin: 0; color: #991b1b;"><?php echo htmlspecialchars($error); ?></p>
        </div>
    <?php endif; ?>

    <div class="card" style="margin-bottom: 28px;">
        <h2 style="margin-top: 0;">Tambah Transaksi Baru</h2>
        <form method="post" action="transaksi.php" style="display: grid; gap: 18px;">
            <label style="display: grid; gap: 8px;">
                Pelanggan
                <select name="pelanggan_id" style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
                    <option value="">Pilih pelanggan</option>
                    <?php foreach ($pelangganOptions as $opt): ?>
                        <option value="<?php echo $opt['id']; ?>" <?php echo $pelanggan_id == $opt['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt['nama']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label style="display: grid; gap: 8px;">
                Layanan
                <select id="layanan-select" name="layanan_id" style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
                    <option value="" data-price="0">Pilih layanan</option>
                    <?php foreach ($layananOptions as $opt): ?>
                        <option value="<?php echo $opt['id']; ?>" data-price="<?php echo $opt['harga_per_kg']; ?>" <?php echo $layanan_id == $opt['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt['nama_layanan'] . ' - Rp ' . number_format($opt['harga_per_kg'], 0, ',', '.') . '/kg'); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label style="display: grid; gap: 8px;">
                Berat (kg)
                <input id="berat-input" type="number" name="berat" value="<?php echo htmlspecialchars($berat); ?>" step="0.1" min="0.1" required style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
            </label>
            <label style="display: grid; gap: 8px;">
                Total Harga
                <input id="total-harga" type="number" name="total_harga" value="<?php echo htmlspecialchars($total_harga); ?>" min="0" readonly style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #eef6ff;">
            </label>
            <label style="display: grid; gap: 8px;">
                Status
                <select name="status" style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
                    <option value="proses" <?php echo $status === 'proses' ? 'selected' : ''; ?>>Proses</option>
                    <option value="selesai" <?php echo $status === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                    <option value="diambil" <?php echo $status === 'diambil' ? 'selected' : ''; ?>>Diambil</option>
                </select>
            </label>
            <button type="submit" class="btn">Simpan Transaksi</button>
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!$transaksiQuery) {
                    echo "<tr><td colspan='7' style='padding: 18px; color: red;'>Query error: " . mysqli_error($koneksi) . "</td></tr>";
                } elseif (mysqli_num_rows($transaksiQuery) === 0) {
                    echo "<tr><td colspan='7' style='padding: 18px;'>Belum ada transaksi.</td></tr>";
                } else {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($transaksiQuery)) {
                        $statusRaw = strtolower($row['status'] ?? 'proses');
                        $statusLabel = ucfirst($statusRaw);
                        $badgeClass = $statusRaw === 'selesai' ? 'success' : ($statusRaw === 'diambil' ? 'success' : 'pending');
                        $actionHtml = '';

                        $notaLink = '<a href="transaksi_nota.php?id=' . (int)$row['id'] . '" target="_blank" class="btn btn-secondary" style="font-size: 0.9rem;">Nota</a>';
                        
                        if ($statusRaw === 'proses') {
                            $actionHtml = '<div style="display: flex; gap: 8px; flex-wrap: wrap;"><form method="post" style="margin:0; display:inline-block;"><input type="hidden" name="transaksi_id" value="' . (int)$row['id'] . '"><input type="hidden" name="new_status" value="selesai"><button type="submit" name="update_status" class="btn btn-secondary" style="font-size: 0.9rem;">Selesai</button></form>' . $notaLink . '</div>';
                        } elseif ($statusRaw === 'selesai') {
                            $actionHtml = '<div style="display: flex; gap: 8px; flex-wrap: wrap;"><form method="post" style="margin:0; display:inline-block;"><input type="hidden" name="transaksi_id" value="' . (int)$row['id'] . '"><input type="hidden" name="new_status" value="diambil"><button type="submit" name="update_status" class="btn btn-secondary" style="font-size: 0.9rem;">Diambil</button></form>' . $notaLink . '</div>';
                        } else {
                            $actionHtml = '<div style="display: flex; gap: 8px; align-items: center;"><span style="color: #2563eb; font-weight: 700;">Sudah diambil</span>' . $notaLink . '</div>';
                        }

                        echo "<tr>" .
                             "<td>" . $no++ . "</td>" .
                             "<td>" . htmlspecialchars($row['nama_pelanggan'] ?? '-') . "</td>" .
                             "<td>" . htmlspecialchars($row['nama_layanan'] ?? '-') . "</td>" .
                             "<td>Rp " . number_format($row['total_harga'] ?? 0, 0, ',', '.') . "</td>" .
                             "<td><span class='status-badge $badgeClass'>" . $statusLabel . "</span></td>" .
                             "<td>" . htmlspecialchars($row['tanggal_masuk'] ?? '-') . "</td>" .
                             "<td>" . $actionHtml . "</td>" .
                             "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
