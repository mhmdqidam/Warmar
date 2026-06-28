<?php
session_start();
include "koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0){ header("Location: index.php"); exit(); }

$result = mysqli_query($conn, "SELECT * FROM pesanan WHERE id='$id' LIMIT 1");
if(!$result || mysqli_num_rows($result) == 0){ header("Location: index.php"); exit(); }
$pesanan = mysqli_fetch_assoc($result);

if($pesanan['status_bayar'] == "Sudah Bayar"){
    header("Location: sukses.php?id=$id");
    exit();
}

$items = mysqli_query($conn, "SELECT * FROM pesanan_detail WHERE pesanan_id='$id'");
$isQRIS = ($pesanan['metode'] == "QRIS");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menunggu Konfirmasi</title>
    <link rel="stylesheet" href="proses.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background:#f5f5f5; font-family:'Poppins',sans-serif; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0; }
        .card { background:#fff; border-radius:16px; padding:32px 28px; max-width:380px; width:90%; box-shadow:0 4px 20px rgba(0,0,0,0.1); text-align:center; }
        h2 { margin:0 0 4px; font-size:20px; color:#1a1a1a; }
        .no-pesanan { color:#888; font-size:13px; margin-bottom:20px; }
        .items { text-align:left; background:#f9f9f9; border-radius:10px; padding:14px 16px; margin-bottom:16px; }
        .item-row { display:flex; justify-content:space-between; font-size:13px; padding:4px 0; }
        .total-row { display:flex; justify-content:space-between; font-weight:700; font-size:15px; border-top:1px solid #eee; padding-top:10px; margin-top:6px; }
        .metode-badge { display:inline-block; background:#e3f2fd; color:#1565c0; border-radius:20px; padding:4px 14px; font-size:12px; font-weight:600; margin-bottom:16px; }
        .metode-badge.tunai { background:#fff8e1; color:#e65100; }
        .spinner-wrap { margin:20px 0 10px; }
        .spinner { width:52px; height:52px; border:5px solid #eee; border-top-color:#4CAF50; border-radius:50%; animation:spin 1s linear infinite; margin:0 auto 14px; }
        @keyframes spin { to { transform:rotate(360deg); } }
        .status-text { font-size:15px; font-weight:600; color:#333; }
        .sub-text { font-size:12px; color:#aaa; margin-top:6px; }
        .dots::after { content:''; animation:dots 1.5s steps(4,end) infinite; }
        @keyframes dots { 0%,20%{content:'';} 40%{content:'.';} 60%{content:'..';} 80%,100%{content:'...';} }
    </style>
</head>
<body>
<div class="card">
    <h2>Pesanan #<?php echo $id; ?></h2>

    <span class="metode-badge <?php echo $isQRIS ? '' : 'tunai'; ?>">
        <?php echo $isQRIS ? '📱 QRIS' : '💵 Bayar di Tempat'; ?>
    </span>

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

    <div class="spinner-wrap">
        <div class="spinner"></div>
        <p class="status-text">
            <?php if($isQRIS): ?>
                Menunggu konfirmasi kasir<span class="dots"></span>
            <?php else: ?>
                Pesanan sedang diantarkan<span class="dots"></span>
            <?php endif; ?>
        </p>
        <p class="sub-text">
            <?php if($isQRIS): ?>
                Pastikan sudah scan & bayar QRIS, lalu tunggu konfirmasi kasir
            <?php else: ?>
                Pesanan kamu sedang disiapkan, bayar Rp <?php echo number_format($pesanan['total'],0,',','.'); ?> ke pelayan yang akan segera mengantarkan pesananmu
            <?php endif; ?>
        </p>
    </div>
</div>

<script>
var pesananId = <?php echo $id; ?>;
function cekStatus(){
    fetch("cek_status.php?id=" + pesananId)
        .then(function(r){ return r.json(); })
        .then(function(data){
            if(data.status === "Sudah Bayar"){
                window.location.href = "sukses.php?id=" + pesananId;
            }
        })
        .catch(function(){});
}
setInterval(cekStatus, 3000);
</script>
</body>
</html>