<?php
session_start();
if(isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true){
    header("Location: admin_dashboard.php");
    exit();
}
$daftar_admin = [
    'qidam'   => '0825',
    'ammar'   => '0802',
    'fahry'    => '0816',
    'adzriel'    => '0803',
];

$error = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = $_POST['username'];
    $nomor_karyawan = $_POST['nomor_karyawan'];

    if(isset($daftar_admin[$username]) && $daftar_admin[$username] === $nomor_karyawan){
        $_SESSION['admin_login'] = true;
        $_SESSION['admin_username'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Username atau Nomor Karyawan salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link rel="stylesheet" href="login1.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jersey+25&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Whisper&display=swap" rel="stylesheet">
</head>

<body>

<div class="card">

<h1>Admin Login</h1>

<?php if($error != ""): ?>
<div class="error-msg"><?php echo $error; ?></div>
<?php endif; ?>

<form action="login.php" method="POST">

<label>Username Admin</label>
<input type="text" name="username" placeholder="Masukkan username" required>

<label>Nomor Karyawan</label>
<input type="password" name="nomor_karyawan" placeholder="Masukkan nomor karyawan" required>

<button type="submit">Masuk</button>

</form>

<a href="index.php" class="back-link">← Kembali ke Halaman Utama</a>

</div>

</body>
</html>
