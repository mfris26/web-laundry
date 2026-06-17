<?php
include "config/koneksi.php";
$queries = [
    'layanan' => "SELECT * FROM layanan LIMIT 1",
    'laporan_last' => "SELECT t.*, p.nama AS pelanggan_nama FROM transaksi t LEFT JOIN pelanggan p ON t.pelanggan_id = p.id ORDER BY t.id DESC LIMIT 1",
    'users' => "SELECT * FROM users LIMIT 1"
];
foreach ($queries as $name => $sql) {
    echo "--- $name ---\n";
    $res = mysqli_query($koneksi, $sql);
    if (!$res) {
        echo "ERROR: " . mysqli_error($koneksi) . "\n";
    } else {
        var_dump(mysqli_fetch_assoc($res));
    }
    echo "\n";
}
?>