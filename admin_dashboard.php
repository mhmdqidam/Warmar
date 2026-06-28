<?php
session_start();
if(!isset($_SESSION['admin_login'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jersey+25&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Whisper&display=swap" rel="stylesheet">
</head>

<body>

<div class="topbar">
    <a href="index.php" class="back-btn">← Beranda</a>
    <span class="welcome">Halo, <?php echo htmlspecialchars($_SESSION['admin_username']); ?> 👋</span>
    <a href="admin_logout.php" class="logout-btn">Logout</a>
</div>

<div class="card">

<h1>Admin Panel</h1>
<p class="subtitle">Warung Ammar — WarMar</p>

<div class="menu-grid">

<a href="admin_pesanan.php" class="menu-box">
    <span class="icon">🧾</span>
    <span class="label">Cek Pesanan</span>
</a>

<a href="admin_stok.php" class="menu-box">
    <span class="icon">📦</span>
    <span class="label">Update Stok</span>
</a>

</div>

</div>

</body>
</html>
