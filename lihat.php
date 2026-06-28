<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pesanan</title>
    <link rel="stylesheet" href="lihat.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jersey+25&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Whisper&display=swap" rel="stylesheet">
</head>
<body>

<a href="index.php" class="back-btn">← Kembali</a>

<h1>Daftar Pesanan</h1>

<div class="pesanan-wrap">

<?php
$pesanan = mysqli_query($conn,"SELECT * FROM pesanan ORDER BY id DESC");

if(mysqli_num_rows($pesanan) == 0){
    echo "<p class='kosong'>Belum ada pesanan masuk.</p>";
}

while($p = mysqli_fetch_array($pesanan)){
    $pid = $p['id'];
?>

<div class="pesanan-card">
    <div class="pesanan-head">
        <span class="pesanan-id">#<?php echo $pid; ?></span>
        <span class="pesanan-metode"><?php echo $p['metode']; ?></span>
        <span class="pesanan-status status-<?php echo ($p['status_bayar']=='Sudah Bayar') ? 'lunas' : (($p['status_bayar']=='-') ? 'dash' : 'belum'); ?>">
            <?php echo $p['status_bayar']; ?>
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
</div>

<?php } ?>

</div>

</body>
</html>
