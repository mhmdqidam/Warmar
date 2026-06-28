<?php
session_start();

if(empty($_SESSION['cart'])){
    header("Location: order.php");
    exit();
}

$total = 0;
foreach($_SESSION['cart'] as $c){
    $total += $c['harga'] * $c['jumlah'];
}

// =============================================
// FUNGSI GENERATE QRIS DINAMIS (EMVCo Standard)
// =============================================
function crc16($data) {
    $crc = 0xFFFF;
    for ($i = 0; $i < strlen($data); $i++) {
        $crc ^= ord($data[$i]) << 8;
        for ($j = 0; $j < 8; $j++) {
            if ($crc & 0x8000) {
                $crc = ($crc << 1) ^ 0x1021;
            } else {
                $crc <<= 1;
            }
            $crc &= 0xFFFF;
        }
    }
    return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
}

function generateQRISDinamis($qrisStatis, $nominal) {
    // Ubah tag 01 dari "11" (statis) ke "12" (dinamis)
    $qris = str_replace("010211", "010212", $qrisStatis);

    // Hapus CRC lama (4 karakter terakhir setelah "6304")
    $qrisTanpaCRC = substr($qris, 0, strpos($qris, "6304") + 4);

    // Buat field nominal (tag 54)
    $nominalStr  = number_format($nominal, 2, '.', '');
    $nominalLen  = str_pad(strlen($nominalStr), 2, '0', STR_PAD_LEFT);
    $fieldNominal = "54" . $nominalLen . $nominalStr;

    // Sisipkan nominal sebelum tag 58 (negara)
    $qrisBaru = str_replace("5802ID", $fieldNominal . "5802ID", $qrisTanpaCRC);

    // Hitung ulang CRC
    $crc = crc16($qrisBaru);
    return $qrisBaru . $crc;
}

// String QRIS statis dari GoPay merchant
$qrisStatis = "00020101021126610014COM.GO-JEK.WWW01189360091435666344110210G5666344110303UMI51440014ID.CO.QRIS.WWW0215ID10264955537720303UMI5204899953033605802ID5925Azizle, Digital & Kreatif6005DEPOK61051641562070703A0163043423";

$qrisDinamis = generateQRISDinamis($qrisStatis, $total);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Metode Pembayaran</title>
    <link rel="stylesheet" href="bayar.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jersey+25&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Whisper&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>

<body>

<a href="order.php" class="back-btn">← Kembali</a>

<div class="card">

<h1>Pilih Pembayaran</h1>

<!-- Ringkasan pesanan -->
<div class="ringkasan">
<?php foreach($_SESSION['cart'] as $c): ?>
<div class="ringkasan-item">
    <span><?php echo $c['nama']; ?> x<?php echo $c['jumlah']; ?></span>
    <span>Rp <?php echo number_format($c['harga'] * $c['jumlah'],0,',','.'); ?></span>
</div>
<?php endforeach; ?>
<div class="ringkasan-total">
    <span>Total</span>
    <span>Rp <?php echo number_format($total,0,',','.'); ?></span>
</div>
</div>

<form action="proses.php" method="POST">

<div class="metode">

<label class="pilihan">
<input type="radio" name="metode" value="QRIS" onclick="pilihQRIS()" required>
<div class="box">📱 QRIS</div>
</label>

<label class="pilihan">
<input type="radio" name="metode" value="Bayar di meja" onclick="pilihTempat()">
<div class="box">💵 Bayar di Tempat</div>
</label>

</div>

<!-- QR QRIS Dinamis -->
<div id="qrisBox" style="display:none; text-align:center; margin-top:16px;">
    <p style="margin-bottom:8px; font-weight:600;">Scan QRIS untuk membayar:</p>
    <div id="qrcode" style="display:inline-block; padding:12px; background:#fff; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.12);"></div>
    <p style="margin-top:10px; font-size:13px; color:#888;">Nominal sudah terisi otomatis</p>
    <p style="font-size:18px; font-weight:700; color:#e53935;">Rp <?php echo number_format($total,0,',','.'); ?></p>
    <p style="font-size:12px; color:#aaa;">Setelah bayar, klik tombol di bawah</p>
</div>

<!-- Info bayar di tempat -->
<div id="tempatBox" style="display:none;">
    <p>Pesanan akan dibayar langsung ke pelayan saat makanan sampai.</p>
    <p>Total : Rp. <?php echo number_format($total,0,',','.'); ?></p>
</div>

<br>

<button type="submit" id="btnSubmit" style="display:none;">Konfirmasi</button>

</form>

</div>

<script>
// String QRIS dinamis dari PHP (sudah ada nominal)
var qrisString = <?php echo json_encode($qrisDinamis); ?>;

var qrGenerated = false;

function pilihQRIS(){
    document.getElementById("qrisBox").style.display = "block";
    document.getElementById("tempatBox").style.display = "none";
    var btn = document.getElementById("btnSubmit");
    btn.style.display = "block";
    btn.innerText = "Sudah Bayar, Konfirmasi";

    // Generate QR hanya sekali
    if(!qrGenerated){
        new QRCode(document.getElementById("qrcode"), {
            text: qrisString,
            width: 220,
            height: 220,
            correctLevel: QRCode.CorrectLevel.M
        });
        qrGenerated = true;
    }
}

function pilihTempat(){
    document.getElementById("qrisBox").style.display = "none";
    document.getElementById("tempatBox").style.display = "block";
    var btn = document.getElementById("btnSubmit");
    btn.style.display = "block";
    btn.innerText = "Konfirmasi Pesanan";
}
</script>

</body>
</html>