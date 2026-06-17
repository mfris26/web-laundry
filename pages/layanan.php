<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/header.php';

$message = '';
$error = '';
$nama_layanan = '';
$harga_per_kg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_layanan = trim($_POST['nama_layanan'] ?? '');
    $harga_per_kg = trim($_POST['harga_per_kg'] ?? '');

    if ($nama_layanan === '' || $harga_per_kg === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!is_numeric($harga_per_kg) || $harga_per_kg < 0) {
        $error = 'Harga per kg harus berupa angka positif.';
    } else {
        $check = mysqli_prepare($koneksi, "SELECT id FROM layanan WHERE nama_layanan = ? AND harga_per_kg = ? LIMIT 1");
        if ($check) {
            mysqli_stmt_bind_param($check, 'si', $nama_layanan, $harga_per_kg);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);
            if (mysqli_stmt_num_rows($check) > 0) {
                $error = 'Layanan yang sama sudah terdaftar.';
            }
            mysqli_stmt_close($check);
        }

        if (!$error) {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO layanan (nama_layanan, harga_per_kg) VALUES (?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'si', $nama_layanan, $harga_per_kg);
                if (mysqli_stmt_execute($stmt)) {
                    $message = 'Layanan berhasil ditambahkan.';
                    $nama_layanan = '';
                    $harga_per_kg = '';
                } else {
                    $error = 'Gagal menambahkan layanan: ' . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = 'Error persiapan query: ' . mysqli_error($koneksi);
            }
        }
    }
}

$query = mysqli_query($koneksi, "SELECT DISTINCT nama_layanan, harga_per_kg FROM layanan ORDER BY nama_layanan ASC");
?>

<div class="card">
    <div class="section-title">
        <div>
            <h1>Daftar Layanan</h1>
            <p class="section-subtitle">Lihat layanan yang tersedia di laundry Anda.</p>
        </div>
        <a href="#tambah-layanan" class="btn">+ Tambah Layanan</a>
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

    <div class="card" id="tambah-layanan" style="margin-bottom: 28px;">
        <h2 style="margin-top: 0;">Tambah Layanan Baru</h2>
        <form method="post" action="layanan.php" style="display: grid; gap: 18px;">
            <label style="display: grid; gap: 8px;">
                Nama Layanan
                <input type="text" name="nama_layanan" value="<?php echo htmlspecialchars($nama_layanan); ?>" required style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
            </label>
            <label style="display: grid; gap: 8px;">
                Harga per Kg
                <input type="number" name="harga_per_kg" value="<?php echo htmlspecialchars($harga_per_kg); ?>" min="0" required style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
            </label>
            <button type="submit" class="btn">Simpan Layanan</button>
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Harga per Kg</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!$query) {
                    echo "<tr><td colspan='3' style='padding: 18px; color: red;'>Query error: " . mysqli_error($koneksi) . "</td></tr>";
                } elseif (mysqli_num_rows($query) === 0) {
                    echo "<tr><td colspan='3' style='padding: 18px;'>Belum ada layanan terdaftar.</td></tr>";
                } else {
                    while ($row = mysqli_fetch_assoc($query)) {
                        echo "<tr>" .
                             "<td>" . htmlspecialchars($row['nama_layanan'] ?? '-') . "</td>" .
                             "<td>Rp " . number_format($row['harga_per_kg'] ?? 0, 0, ',', '.') . "/kg</td>" .
                             "<td><span class='status-badge success'>Aktif</span></td>" .
                             "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
