<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/settings.php';
require_once __DIR__ . '/../includes/header.php';

$message = '';
$error = '';
$settings = loadSettings();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $store_name = trim($_POST['store_name'] ?? '');
    $store_address = trim($_POST['store_address'] ?? '');
    $store_phone = trim($_POST['store_phone'] ?? '');
    $admin_password = trim($_POST['admin_password'] ?? '');

    if ($store_name === '' || $store_address === '' || $store_phone === '') {
        $error = 'Nama laundry, alamat, dan nomor telepon wajib diisi.';
    } else {
        $settings['store_name'] = $store_name;
        $settings['store_address'] = $store_address;
        $settings['store_phone'] = $store_phone;

        if ($admin_password !== '') {
            $settings['admin_password'] = password_hash($admin_password, PASSWORD_DEFAULT);
        }

        if (saveSettings($settings)) {
            $message = 'Pengaturan berhasil disimpan.';
        } else {
            $error = 'Gagal menyimpan pengaturan.';
        }
    }
}
?>
<div class="card">
    <div class="section-title">
        <div>
            <h1>Pengaturan</h1>
            <p class="section-subtitle">Atur nama laundry, alamat toko, nomor telepon, dan password admin.</p>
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
        <h2 style="margin-top: 0;">Informasi Laundry</h2>
        <form method="post" action="pengaturan.php" style="display: grid; gap: 18px;">
            <label style="display: grid; gap: 8px;">
                Nama Laundry
                <input type="text" name="store_name" value="<?php echo htmlspecialchars($settings['store_name'] ?? ''); ?>" required style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
            </label>
            <label style="display: grid; gap: 8px;">
                Alamat Toko
                <textarea name="store_address" rows="3" required style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;"><?php echo htmlspecialchars($settings['store_address'] ?? ''); ?></textarea>
            </label>
            <label style="display: grid; gap: 8px;">
                Nomor Telepon
                <input type="text" name="store_phone" value="<?php echo htmlspecialchars($settings['store_phone'] ?? ''); ?>" required style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
            </label>
            <label style="display: grid; gap: 8px;">
                Ganti Password Admin
                <input type="password" name="admin_password" placeholder="Kosongkan jika tidak ingin mengganti" style="width: 100%; padding: 14px; border: 1px solid rgba(148,163,184,.35); border-radius: 16px; background: #f8fafc;">
            </label>
            <button type="submit" class="btn">Simpan Pengaturan</button>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>