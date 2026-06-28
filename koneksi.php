<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "order_makan10";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Koneksi gagal");
}

?>