<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/header.php';

$message = '';
$error = '';
$nama = '';
$no_hp = '';
$alamat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama === '' || $no_hp === '') {
        $error = 'Nama dan No. HP wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sss', $nama, $no_hp, $alamat);
            if (mysqli_stmt_execute($stmt)) {
                $message = 'Pelanggan berhasil ditambahkan.';
                $nama = '';
                $no_hp = '';
                $alamat = '';
            } else {
                $error = 'Gagal menyimpan pelanggan: ' . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = 'Error persiapan query: ' . mysqli_error($koneksi);
        }
    }
}

$query = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id DESC");
?>

<div class="card">
    <div class="section-title">
        <div>
            <h1>Data Pelanggan</h1>
            <p class="section-subtitle">Menambahkan dan melihat pelanggan yang terdaftar.</p>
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
        <h2 style="margin-top: 0;">Tambah Pelanggan Baru</h2>
        <form method="post" action="pelanggan.php" style="display: grid; gap: 18px;">
            <label style="display: grid; gap: 8px;">
                Nama
                <input type="text" name="nama" value="<?php echo htmlspecialchars($nama); ?>" required style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
            </label>
            <label style="display: grid; gap: 8px;">
                No. HP
                <input type="text" name="no_hp" value="<?php echo htmlspecialchars($no_hp); ?>" required style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
            </label>
            <label style="display: grid; gap: 8px;">
                Alamat
                <textarea name="alamat" rows="3" style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;"><?php echo htmlspecialchars($alamat); ?></textarea>
            </label>
            <button type="submit" class="btn">Simpan Pelanggan</button>
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!$query) {
                    echo "<tr><td colspan='4' style='padding: 18px; color: red;'>Query error: " . mysqli_error($koneksi) . "</td></tr>";
                } elseif (mysqli_num_rows($query) === 0) {
                    echo "<tr><td colspan='4' style='padding: 18px;'>Data pelanggan belum ada.</td></tr>";
                } else {
                    while ($data = mysqli_fetch_assoc($query)) {
                        echo "<tr>" .
                             "<td>" . htmlspecialchars($data['nama'] ?? '-') . "</td>" .
                             "<td>" . htmlspecialchars($data['no_hp'] ?? '-') . "</td>" .
                             "<td>" . htmlspecialchars($data['alamat'] ?? '-') . "</td>" .
                             "<td><a href='#'>Edit</a> | <a href='#'>Hapus</a></td>" .
                             "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>