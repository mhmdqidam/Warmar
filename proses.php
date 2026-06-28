<?php
session_start();
include "koneksi.php";

if(empty($_SESSION['cart']) || !isset($_POST['metode'])){
    header("Location: order.php");
    exit();
}

$metode = $_POST['metode'];

$total = 0;
foreach($_SESSION['cart'] as $c){
    $total += $c['harga'] * $c['jumlah'];
}

// Semua metode -> Menunggu Konfirmasi
$status_bayar = "Menunggu Konfirmasi";

// Insert pesanan header
mysqli_query($conn,"INSERT INTO pesanan (total, metode, status_bayar) VALUES ('$total','$metode','$status_bayar')");
$pesanan_id = mysqli_insert_id($conn);

// Insert detail item
foreach($_SESSION['cart'] as $c){
    $jenis        = $c['jenis'];
    $nama_item    = $c['nama'];
    $harga_satuan = $c['harga'];
    $jumlah       = $c['jumlah'];
    $subtotal     = $harga_satuan * $jumlah;
    mysqli_query($conn,"INSERT INTO pesanan_detail (pesanan_id, jenis, nama_item, harga_satuan, jumlah, subtotal)
    VALUES ('$pesanan_id','$jenis','$nama_item','$harga_satuan','$jumlah','$subtotal')");
}

$_SESSION['cart'] = [];

// Semua metode redirect ke halaman tunggu
header("Location: tunggu.php?id=$pesanan_id");
exit();
?>