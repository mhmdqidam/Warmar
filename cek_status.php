<?php
// Endpoint polling — cek status bayar pesanan
include "koneksi.php";

header("Content-Type: application/json");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0){
    echo json_encode(["status" => "invalid"]);
    exit();
}

$result = mysqli_query($conn, "SELECT status_bayar FROM pesanan WHERE id='$id' LIMIT 1");
if(!$result || mysqli_num_rows($result) == 0){
    echo json_encode(["status" => "not_found"]);
    exit();
}

$row = mysqli_fetch_assoc($result);
echo json_encode(["status" => $row['status_bayar']]);
?>