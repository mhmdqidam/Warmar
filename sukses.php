<?php
session_start();
include "koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0){ header("Location: index.php"); exit(); }

$result = mysqli_query($conn, "SELECT * FROM pesanan WHERE id='$id' LIMIT 1");
if(!$result || mysqli_num_rows($result) == 0){ header("Location: index.php"); exit(); }
$pesanan = mysqli_fetch_assoc($result);

$items = mysqli_query($conn, "SELECT * FROM pesanan_detail WHERE pesanan_id='$id'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran Berhasil</title>
    <link rel="stylesheet" href="proses.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background:#f5f5f5; font-family:'Poppins',sans-serif; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0; }
        .card { background:#fff; border-radius:16px; padding:32px 28px; max-width:380px; width:90%; box-shadow:0 4px 20px rgba(0,0,0,0.1); text-align:center; }
        .centang { font-size:64px; margin-bottom:8px; animation: pop .4s ease; }
        @keyframes pop { 0%{transform:scale(0);} 80%{transform:scale(1.2);} 100%{transform:scale(1);} }
        h2 { margin:0 0 4px; font-size:22px; color:#2e7d32; }
        .no-pesanan { color:#888; font-size:13px; margin-bottom:20px; }
        .items { text-align:left; background:#f9f9f9; border-radius:10px; padding:14px 16px; margin-bottom:20px; }
        .item-row { display:flex; justify-content:space-between; font-size:13px; padding:4px 0; }
        .total-row { display:flex; justify-content:space-between; font-weight:700; font-size:15px; border-top:1px solid #eee; padding-top:10px; margin-top:6px; }
        .metode { font-size:13px; color:#555; margin-bottom:20px; }
        .btn-kembali { display:inline-block; background:#4CAF50; color:#fff; padding:12px 32px; border-radius:50px; text-decoration:none; font-weight:600; font-size:14px; }
    </style>
</head>
<body>
<div class="card">
    <div class="centang">✅</div>
    <h2>Pembayaran Berhasil!</h2>
    <p class="no-pesanan">No. Pesanan #<?php echo $id; ?></p>

    <div class="items">
        <?php while($d = mysqli_fetch_assoc($items)): ?>
        <div class="item-row">
            <span><?php echo $d['nama_item']; ?> x<?php echo $d['jumlah']; ?></span>
            <span>Rp <?php echo number_format($d['subtotal'],0,',','.'); ?></span>
        </div>
        <?php endwhile; ?>
        <div class="total-row">
            <span>Total</span>
            <span>Rp <?php echo number_format($pesanan['total'],0,',','.'); ?></span>
        </div>
    </div>

    <p class="metode">Metode: <?php echo $pesanan['metode']; ?> &nbsp;·&nbsp; <strong style="color:#2e7d32;">Sudah Bayar ✔</strong></p>
    <a href="index.php" class="btn-kembali">← Kembali ke Beranda</a>
</div>
</body>
</html>