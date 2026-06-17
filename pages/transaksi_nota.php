<?php
require_once __DIR__ . '/../config/koneksi.php';

$transaksi_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($transaksi_id <= 0) {
    die('ID transaksi tidak valid');
}

// Get transaction details
$query = "SELECT 
    t.id, 
    t.tanggal_masuk, 
    t.total_harga, 
    t.status,
    p.id as pelanggan_id,
    p.nama as pelanggan_nama,
    p.no_hp,
    l.nama_layanan,
    d.berat,
    d.subtotal
FROM transaksi t 
LEFT JOIN pelanggan p ON t.pelanggan_id = p.id 
LEFT JOIN detail_transaksi d ON t.id = d.transaksi_id 
LEFT JOIN layanan l ON d.layanan_id = l.id 
WHERE t.id = $transaksi_id 
LIMIT 1";

$result = mysqli_query($koneksi, $query);
if (!$result || mysqli_num_rows($result) === 0) {
    die('Transaksi tidak ditemukan');
}

$nota = mysqli_fetch_assoc($result);
$tanggal = new DateTime($nota['tanggal_masuk']);
$tanggal_format = $tanggal->format('d/m/Y H:i');

// Get all details for this transaction
$detail_query = "SELECT 
    l.nama_layanan, 
    d.berat, 
    d.subtotal
FROM detail_transaksi d
LEFT JOIN layanan l ON d.layanan_id = l.id
WHERE d.transaksi_id = $transaksi_id";

$detail_result = mysqli_query($koneksi, $detail_query);
$details = [];
while ($row = mysqli_fetch_assoc($detail_result)) {
    $details[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Bon #<?php echo $transaksi_id; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: #f8fafc;
            padding: 20px;
        }
        
        .nota-container {
            width: 400px;
            background: white;
            margin: 0 auto;
            padding: 24px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .nota-header {
            text-align: center;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 16px;
            margin-bottom: 16px;
        }
        
        .nota-header h1 {
            font-size: 24px;
            color: #1e293b;
            margin-bottom: 4px;
        }
        
        .nota-header p {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 8px;
        }
        
        .nota-number {
            font-size: 14px;
            font-weight: 700;
            color: #3b82f6;
            background: #f0f9ff;
            padding: 8px 12px;
            border-radius: 6px;
            display: inline-block;
        }
        
        .nota-info {
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
        }
        
        .info-label {
            color: #64748b;
            font-weight: 600;
        }
        
        .info-value {
            color: #1e293b;
            text-align: right;
            font-weight: 500;
        }
        
        .nota-items {
            margin-bottom: 16px;
        }
        
        .item {
            background: #f8fafc;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 8px;
            border-left: 3px solid #3b82f6;
        }
        
        .item-name {
            font-weight: 700;
            color: #1e293b;
            font-size: 13px;
            margin-bottom: 4px;
        }
        
        .item-detail {
            font-size: 12px;
            color: #64748b;
            display: flex;
            justify-content: space-between;
        }
        
        .item-price {
            font-weight: 600;
            color: #3b82f6;
        }
        
        .nota-total {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            text-align: center;
        }
        
        .total-label {
            font-size: 12px;
            opacity: 0.9;
            margin-bottom: 4px;
        }
        
        .total-amount {
            font-size: 28px;
            font-weight: 700;
            font-family: 'Courier New', monospace;
        }
        
        .nota-status {
            text-align: center;
            padding: 12px;
            background: #f0fdf4;
            border: 1px solid #86efac;
            border-radius: 8px;
            margin-bottom: 16px;
            color: #166534;
            font-weight: 600;
            font-size: 13px;
        }
        
        .nota-footer {
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 16px;
            font-size: 12px;
            color: #94a3b8;
        }
        
        .nota-footer p {
            margin-bottom: 8px;
        }
        
        .print-section {
            text-align: center;
            margin-top: 20px;
            display: flex;
            gap: 12px;
            justify-content: center;
        }
        
        .btn-print {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 240ms ease;
        }
        
        .btn-print:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }
        
        .btn-close {
            background: #e2e8f0;
            color: #1e293b;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 240ms ease;
        }
        
        .btn-close:hover {
            background: #cbd5e1;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .nota-container {
                width: 100%;
                box-shadow: none;
                border: none;
            }
            
            .print-section {
                display: none;
            }
            
            @page {
                margin: 10mm;
            }
        }
        
        @media (max-width: 480px) {
            .nota-container {
                width: 100%;
                padding: 16px;
            }
            
            .nota-total {
                padding: 12px;
            }
            
            .total-amount {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="nota-container">
        <div class="nota-header">
            <h1>🧺 LONDRIYUK</h1>
            <p>Jl. Rancamaya KM.1, Bojong Kerta</p>
            <p>Kota Bogor, Jawa Barat</p>
            <div style="margin-top: 12px;">
                <span class="nota-number">NOTA #<?php echo str_pad($transaksi_id, 5, '0', STR_PAD_LEFT); ?></span>
            </div>
        </div>
        
        <div class="nota-info">
            <div class="info-row">
                <span class="info-label">Pelanggan:</span>
                <span class="info-value"><?php echo htmlspecialchars($nota['pelanggan_nama']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">No. Telepon:</span>
                <span class="info-value"><?php echo htmlspecialchars($nota['no_hp'] ?? '-'); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal:</span>
                <span class="info-value"><?php echo $tanggal_format; ?></span>
            </div>
        </div>
        
        <div class="nota-items">
            <?php foreach ($details as $detail): ?>
                <div class="item">
                    <div class="item-name"><?php echo htmlspecialchars($detail['nama_layanan']); ?></div>
                    <div class="item-detail">
                        <span><?php echo number_format($detail['berat'], 1, ',', '.'); ?> kg</span>
                        <span class="item-price">Rp <?php echo number_format($detail['subtotal'], 0, ',', '.'); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="nota-total">
            <div class="total-label">TOTAL PEMBAYARAN</div>
            <div class="total-amount">Rp <?php echo number_format($nota['total_harga'], 0, ',', '.'); ?></div>
        </div>
        
        <div class="nota-status">
            📋 Status: <?php 
                $status_text = [
                    'proses' => 'Sedang Diproses',
                    'selesai' => 'Selesai',
                    'diambil' => 'Sudah Diambil'
                ];
                echo $status_text[$nota['status']] ?? 'Proses'; 
            ?>
        </div>
        
        <div class="nota-footer">
            <p>Terima kasih telah mempercayai layanan kami!</p>
            <p>Simpan bukti pembayaran ini untuk referensi Anda.</p>
            <p style="margin-top: 12px; font-size: 11px;">Dicetak: <?php echo date('d/m/Y H:i'); ?></p>
        </div>
    </div>
    
    <div class="print-section">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Nota</button>
        <button class="btn-close" onclick="window.close()">Tutup</button>
    </div>
</body>
</html>
