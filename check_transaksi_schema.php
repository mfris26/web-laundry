<?php
include 'config/koneksi.php';
$res = mysqli_query($koneksi, 'SHOW COLUMNS FROM transaksi');
if (!$res) {
    die('ERROR: ' . mysqli_error($koneksi));
}
while ($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . ' | ' . $row['Type'] . "\n";
}
