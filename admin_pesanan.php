<?php
session_start();
if(!isset($_SESSION['admin_login'])){
    header("Location: login.php");
    exit();
}
include "koneksi.php";

if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['id_pesanan'])){
    $id_pesanan = (int)$_POST['id_pesanan'];
    $status_baru = $_POST['status_bayar'];
    mysqli_query($conn,"UPDATE pesanan SET status_bayar='$status_baru' WHERE id='$id_pesanan'");
    header("Location: admin_pesanan.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cek Pesanan - Admin</title>
    <link rel="stylesheet" href="admin_pesanan.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .btn-konfirmasi {
            background:#4CAF50; color:#fff; border:none;
            padding:8px 18px; border-radius:8px; font-size:13px;
            font-weight:600; cursor:pointer; font-family:'Poppins',sans-serif;
            transition:background .2s;
        }
        .btn-konfirmasi:hover { background:#388e3c; }
        .badge-menunggu {
            background:#fff3cd; color:#856404;
            padding:4px 12px; border-radius:20px;
            font-size:12px; font-weight:600;
            animation:blink 1.5s ease-in-out infinite;
        }
        @keyframes blink { 0%,100%{opacity:1;} 50%{opacity:.5;} }
        .badge-lunas {
            background:#d4edda; color:#155724;
            padding:4px 12px; border-radius:20px;
            font-size:12px; font-weight:600;
        }
        .konfirmasi-wrap { display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-top:8px; }
        .refresh-bar {
            position:fixed; top:0; left:0; right:0; height:3px;
            background:#4CAF50; animation:shrink 10s linear infinite; transform-origin:left;
        }
        @keyframes shrink { from{transform:scaleX(1);} to{transform:scaleX(0);} }
        .refresh-info { text-align:center; font-size:11px; color:#aaa; margin-top:-8px; margin-bottom:12px; }
        .metode-tag { font-size:11px; color:#888; margin-left:4px; }
    </style>
</head>
<body>

<div class="refresh-bar"></div>

<div class="topbar">
    <a href="admin_dashboard.php" class="back-btn">← Dashboard</a>
    <a href="admin_logout.php" class="logout-btn">Logout</a>
</div>

<h1>Daftar Pesanan</h1>
<p class="refresh-info">🔄 Otomatis refresh tiap 10 detik</p>

<div class="pesanan-wrap">

<?php
$pesanan = mysqli_query($conn,"SELECT * FROM pesanan ORDER BY id DESC");

if(mysqli_num_rows($pesanan) == 0){
    echo "<p class='kosong'>Belum ada pesanan masuk.</p>";
}

while($p = mysqli_fetch_array($pesanan)){
    $pid    = $p['id'];
    $status = $p['status_bayar'];
    $metode = $p['metode'];
    $isQRIS = ($metode == "QRIS");
?>

<div class="pesanan-card">
    <div class="pesanan-head">
        <span class="pesanan-id">#<?php echo $pid; ?></span>
        <span class="pesanan-metode">
            <?php echo $isQRIS ? '📱 QRIS' : '💵 Bayar di Tempat'; ?>
        </span>
    </div>

    <div class="pesanan-items">
    <?php
    $detail = mysqli_query($conn,"SELECT * FROM pesanan_detail WHERE pesanan_id='$pid'");
    while($d = mysqli_fetch_array($detail)){
    ?>
        <div class="item-row">
            <span><?php echo $d['nama_item']; ?> x<?php echo $d['jumlah']; ?></span>
            <span>Rp <?php echo number_format($d['subtotal'],0,',','.'); ?></span>
        </div>
    <?php } ?>
    </div>

    <div class="pesanan-total">
        <span>Total</span>
        <span>Rp <?php echo number_format($p['total'],0,',','.'); ?></span>
    </div>

    <div class="konfirmasi-wrap">
        <?php if($status == "Menunggu Konfirmasi"): ?>
            <span class="badge-menunggu">⏳ Menunggu Konfirmasi</span>
            <form action="admin_pesanan.php" method="POST" style="margin:0;">
                <input type="hidden" name="id_pesanan" value="<?php echo $pid; ?>">
                <input type="hidden" name="status_bayar" value="Sudah Bayar">
                <button type="submit" class="btn-konfirmasi">✅ Konfirmasi Bayar</button>
            </form>
        <?php elseif($status == "Sudah Bayar"): ?>
            <span class="badge-lunas">✅ Sudah Bayar</span>
        <?php else: ?>
            <span class="badge-menunggu">⏳ <?php echo $status; ?></span>
        <?php endif; ?>
    </div>
</div>

<?php } ?>
</div>

<script>
setTimeout(function(){ location.reload(); }, 10000);
</script>

</body>
</html>