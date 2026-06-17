<?php
include 'config/koneksi.php';
$tables = ['transaksi', 'detail_transaksi', 'layanan'];
foreach ($tables as $table) {
    echo "--- $table ---\n";
    $res = mysqli_query($koneksi, "SHOW COLUMNS FROM $table");
    if (!$res) {
        echo "ERROR: " . mysqli_error($koneksi) . "\n";
        continue;
    }
    while ($row = mysqli_fetch_assoc($res)) {
        echo $row['Field'] . ' | ' . $row['Type'] . "\n";
    }
}
