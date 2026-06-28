<?php
session_start();
if(!isset($_SESSION['admin_login'])){
    header("Location: login.php");
    exit();
}
include "koneksi.php";

$upload_dir = "foto_menu/";
if(!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

// Helper upload foto
function uploadFoto($file_key, $upload_dir){
    if(!isset($_FILES[$file_key]) || $_FILES[$file_key]['error'] != 0) return null;
    $ext   = strtolower(pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION));
    $allow = ['jpg','jpeg','png','webp'];
    if(!in_array($ext, $allow)) return null;
    $nama_file = "menu_" . time() . "_" . rand(100,999) . "." . $ext;
    move_uploaded_file($_FILES[$file_key]['tmp_name'], $upload_dir . $nama_file);
    return $upload_dir . $nama_file;
}

// =============================================
// MENU: Tambah baru
// =============================================
if($_SERVER['REQUEST_METHOD']=='POST' && ($_POST['aksi']??'')==='tambah'){
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = (int)$_POST['harga'];
    $foto_path = uploadFoto('foto', $upload_dir);
    if($foto_path)
        mysqli_query($conn,"INSERT INTO menu (jenis,nama,harga,foto,status) VALUES ('$jenis','$nama','$harga','$foto_path','tersedia')");
    else
        mysqli_query($conn,"INSERT INTO menu (jenis,nama,harga,status) VALUES ('$jenis','$nama','$harga','tersedia')");
    header("Location: admin_stok.php"); exit();
}

// MENU: Update status stok
if($_SERVER['REQUEST_METHOD']=='POST' && ($_POST['aksi']??'')==='update_status'){
    $id  = (int)$_POST['id_menu'];
    $st  = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn,"UPDATE menu SET status='$st' WHERE id='$id'");
    header("Location: admin_stok.php"); exit();
}

// MENU: Ganti foto
if($_SERVER['REQUEST_METHOD']=='POST' && ($_POST['aksi']??'')==='ganti_foto'){
    $id   = (int)$_POST['id_menu'];
    $path = uploadFoto('foto_baru', $upload_dir);
    if($path){
        $lama = mysqli_fetch_array(mysqli_query($conn,"SELECT foto FROM menu WHERE id='$id'"));
        if($lama && $lama['foto'] && file_exists($lama['foto'])) unlink($lama['foto']);
        mysqli_query($conn,"UPDATE menu SET foto='$path' WHERE id='$id'");
    }
    header("Location: admin_stok.php"); exit();
}

// MENU: Hapus foto saja
if(isset($_GET['hapus_foto'])){
    $id  = (int)$_GET['hapus_foto'];
    $row = mysqli_fetch_array(mysqli_query($conn,"SELECT foto FROM menu WHERE id='$id'"));
    if($row && $row['foto'] && file_exists($row['foto'])) unlink($row['foto']);
    mysqli_query($conn,"UPDATE menu SET foto=NULL WHERE id='$id'");
    header("Location: admin_stok.php"); exit();
}

// MENU: Hapus item
if(isset($_GET['hapus'])){
    $id  = (int)$_GET['hapus'];
    $row = mysqli_fetch_array(mysqli_query($conn,"SELECT foto FROM menu WHERE id='$id'"));
    if($row && $row['foto'] && file_exists($row['foto'])) unlink($row['foto']);
    mysqli_query($conn,"DELETE FROM menu WHERE id='$id'");
    header("Location: admin_stok.php"); exit();
}

// =============================================
// BUNDLING: Tambah
// =============================================
if($_SERVER['REQUEST_METHOD']=='POST' && ($_POST['aksi']??'')==='tambah_bundling'){
    $nama  = mysqli_real_escape_string($conn,$_POST['b_nama']);
    $icon  = mysqli_real_escape_string($conn,$_POST['b_icon']);
    $mk    = mysqli_real_escape_string($conn,$_POST['b_makanan']);
    $mn    = mysqli_real_escape_string($conn,$_POST['b_minuman']);
    $hn    = (int)$_POST['b_harga_normal'];
    $hb    = (int)$_POST['b_harga_bundling'];
    mysqli_query($conn,"INSERT INTO bundling (nama,icon,item_makanan,item_minuman,harga_normal,harga_bundling,status)
        VALUES ('$nama','$icon','$mk','$mn','$hn','$hb','aktif')");
    header("Location: admin_stok.php#sec-bundling"); exit();
}

// BUNDLING: Edit
if($_SERVER['REQUEST_METHOD']=='POST' && ($_POST['aksi']??'')==='edit_bundling'){
    $id = (int)$_POST['b_id'];
    $nama = mysqli_real_escape_string($conn,$_POST['b_nama']);
    $icon = mysqli_real_escape_string($conn,$_POST['b_icon']);
    $mk   = mysqli_real_escape_string($conn,$_POST['b_makanan']);
    $mn   = mysqli_real_escape_string($conn,$_POST['b_minuman']);
    $hn   = (int)$_POST['b_harga_normal'];
    $hb   = (int)$_POST['b_harga_bundling'];
    $st   = mysqli_real_escape_string($conn,$_POST['b_status']);
    mysqli_query($conn,"UPDATE bundling SET nama='$nama',icon='$icon',item_makanan='$mk',item_minuman='$mn',
        harga_normal='$hn',harga_bundling='$hb',status='$st' WHERE id='$id'");
    header("Location: admin_stok.php#sec-bundling"); exit();
}

// BUNDLING: Hapus
if(isset($_GET['hapus_bundling'])){
    mysqli_query($conn,"DELETE FROM bundling WHERE id='".(int)$_GET['hapus_bundling']."'");
    header("Location: admin_stok.php#sec-bundling"); exit();
}

// =============================================
// PROMO: Tambah
// =============================================
if($_SERVER['REQUEST_METHOD']=='POST' && ($_POST['aksi']??'')==='tambah_promo'){
    $label  = mysqli_real_escape_string($conn,$_POST['p_label']);
    $judul  = mysqli_real_escape_string($conn,$_POST['p_judul']);
    $desc   = mysqli_real_escape_string($conn,$_POST['p_desc']);
    $warna  = mysqli_real_escape_string($conn,$_POST['p_warna']);
    mysqli_query($conn,"INSERT INTO promo (label,judul,deskripsi,warna,status) VALUES ('$label','$judul','$desc','$warna','aktif')");
    header("Location: admin_stok.php#sec-promo"); exit();
}

// PROMO: Edit
if($_SERVER['REQUEST_METHOD']=='POST' && ($_POST['aksi']??'')==='edit_promo'){
    $id    = (int)$_POST['p_id'];
    $label = mysqli_real_escape_string($conn,$_POST['p_label']);
    $judul = mysqli_real_escape_string($conn,$_POST['p_judul']);
    $desc  = mysqli_real_escape_string($conn,$_POST['p_desc']);
    $warna = mysqli_real_escape_string($conn,$_POST['p_warna']);
    $st    = mysqli_real_escape_string($conn,$_POST['p_status']);
    mysqli_query($conn,"UPDATE promo SET label='$label',judul='$judul',deskripsi='$desc',warna='$warna',status='$st' WHERE id='$id'");
    header("Location: admin_stok.php#sec-promo"); exit();
}

// PROMO: Hapus
if(isset($_GET['hapus_promo'])){
    mysqli_query($conn,"DELETE FROM promo WHERE id='".(int)$_GET['hapus_promo']."'");
    header("Location: admin_stok.php#sec-promo"); exit();
}

// State edit
$edit_bundle = null;
if(isset($_GET['edit_bundling']))
    $edit_bundle = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM bundling WHERE id='".(int)$_GET['edit_bundling']."'"));

$edit_promo = null;
if(isset($_GET['edit_promo']))
    $edit_promo = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM promo WHERE id='".(int)$_GET['edit_promo']."'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Update Stok - Admin</title>
<link rel="stylesheet" href="admin_stok.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jersey+25&family=Poppins:wght@300;400;600;700;900&family=Whisper&display=swap" rel="stylesheet">
</head>
<body>

<div class="topbar">
    <a href="admin_dashboard.php" class="back-btn">← Dashboard</a>
    <a href="admin_logout.php" class="logout-btn">Logout</a>
</div>

<!-- NAV ANCHOR -->
<div class="page-nav">
    <a href="#sec-menu">📦 Menu</a>
    <a href="#sec-bundling">🎁 Bundling</a>
    <a href="#sec-promo">📣 Promo</a>
</div>

<h1 id="sec-menu">Update Stok Menu</h1>

<!-- ===================== MAKANAN & MINUMAN ===================== -->
<div class="section-wrap">

<!-- MAKANAN -->
<div class="menu-section">
<h2>🍛 Makanan</h2>
<div class="menu-list">
<?php
$makanan = mysqli_query($conn,"SELECT * FROM menu WHERE jenis='makanan' ORDER BY id ASC");
while($m = mysqli_fetch_array($makanan)):
?>
<div class="menu-item">
    <div class="menu-thumb">
        <?php if($m['foto'] && file_exists($m['foto'])): ?>
        <img src="<?php echo $m['foto']; ?>" alt="<?php echo $m['nama']; ?>">
        <?php else: ?><div class="thumb-placeholder">🍛</div><?php endif; ?>
    </div>
    <div class="menu-info">
        <span class="menu-nama"><?php echo $m['nama']; ?></span>
        <span class="menu-harga">Rp <?php echo number_format($m['harga'],0,',','.'); ?></span>
    </div>
    <form action="admin_stok.php" method="POST" class="status-form">
        <input type="hidden" name="aksi" value="update_status">
        <input type="hidden" name="id_menu" value="<?php echo $m['id']; ?>">
        <select name="status" class="status-select status-<?php echo $m['status']; ?>" onchange="this.form.submit()">
            <option value="tersedia" <?php if($m['status']=='tersedia') echo 'selected'; ?>>Tersedia</option>
            <option value="habis"    <?php if($m['status']=='habis')    echo 'selected'; ?>>Habis</option>
        </select>
    </form>
    <button class="foto-btn" onclick="toggleFotoForm(<?php echo $m['id']; ?>)" title="Ganti Foto">📷</button>
    <?php if($m['foto'] && file_exists($m['foto'])): ?>
    <a href="admin_stok.php?hapus_foto=<?php echo $m['id']; ?>" class="hapus-foto-btn" onclick="return confirm('Hapus foto ini?')" title="Hapus Foto">🗑</a>
    <?php endif; ?>
    <a href="admin_stok.php?hapus=<?php echo $m['id']; ?>" class="hapus-btn" onclick="return confirm('Hapus menu ini?')">✕</a>
</div>
<div id="foto-form-<?php echo $m['id']; ?>" class="foto-upload-form" style="display:none">
    <form action="admin_stok.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="aksi" value="ganti_foto">
        <input type="hidden" name="id_menu" value="<?php echo $m['id']; ?>">
        <input type="file" name="foto_baru" accept="image/*" required class="input-file">
        <button type="submit" class="btn-upload">Upload</button>
        <button type="button" class="btn-batal" onclick="toggleFotoForm(<?php echo $m['id']; ?>)">Batal</button>
    </form>
</div>
<?php endwhile; ?>
</div>
</div>

<!-- MINUMAN -->
<div class="menu-section">
<h2>🥤 Minuman</h2>
<div class="menu-list">
<?php
$minuman = mysqli_query($conn,"SELECT * FROM menu WHERE jenis='minuman' ORDER BY id ASC");
while($m = mysqli_fetch_array($minuman)):
?>
<div class="menu-item">
    <div class="menu-thumb">
        <?php if($m['foto'] && file_exists($m['foto'])): ?>
        <img src="<?php echo $m['foto']; ?>" alt="<?php echo $m['nama']; ?>">
        <?php else: ?><div class="thumb-placeholder">🥤</div><?php endif; ?>
    </div>
    <div class="menu-info">
        <span class="menu-nama"><?php echo $m['nama']; ?></span>
        <span class="menu-harga">Rp <?php echo number_format($m['harga'],0,',','.'); ?></span>
    </div>
    <form action="admin_stok.php" method="POST" class="status-form">
        <input type="hidden" name="aksi" value="update_status">
        <input type="hidden" name="id_menu" value="<?php echo $m['id']; ?>">
        <select name="status" class="status-select status-<?php echo $m['status']; ?>" onchange="this.form.submit()">
            <option value="tersedia" <?php if($m['status']=='tersedia') echo 'selected'; ?>>Tersedia</option>
            <option value="habis"    <?php if($m['status']=='habis')    echo 'selected'; ?>>Habis</option>
        </select>
    </form>
    <button class="foto-btn" onclick="toggleFotoForm(<?php echo $m['id']; ?>)" title="Ganti Foto">📷</button>
    <?php if($m['foto'] && file_exists($m['foto'])): ?>
    <a href="admin_stok.php?hapus_foto=<?php echo $m['id']; ?>" class="hapus-foto-btn" onclick="return confirm('Hapus foto ini?')" title="Hapus Foto">🗑</a>
    <?php endif; ?>
    <a href="admin_stok.php?hapus=<?php echo $m['id']; ?>" class="hapus-btn" onclick="return confirm('Hapus menu ini?')">✕</a>
</div>
<div id="foto-form-<?php echo $m['id']; ?>" class="foto-upload-form" style="display:none">
    <form action="admin_stok.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="aksi" value="ganti_foto">
        <input type="hidden" name="id_menu" value="<?php echo $m['id']; ?>">
        <input type="file" name="foto_baru" accept="image/*" required class="input-file">
        <button type="submit" class="btn-upload">Upload</button>
        <button type="button" class="btn-batal" onclick="toggleFotoForm(<?php echo $m['id']; ?>)">Batal</button>
    </form>
</div>
<?php endwhile; ?>
</div>
</div>
</div><!-- end section-wrap -->

<!-- TAMBAH MENU BARU -->
<div class="tambah-card">
<h2>+ Tambah Menu Baru</h2>
<form action="admin_stok.php" method="POST" enctype="multipart/form-data" class="tambah-form-baru">
    <input type="hidden" name="aksi" value="tambah">
    <select name="jenis" required>
        <option value="" disabled selected>Jenis</option>
        <option value="makanan">Makanan</option>
        <option value="minuman">Minuman</option>
    </select>
    <input type="text" name="nama" placeholder="Nama menu" required>
    <input type="number" name="harga" placeholder="Harga (Rp)" min="0" required>
    <div class="file-wrap">
        <label class="file-label">📷 Pilih Foto
            <input type="file" name="foto" accept="image/*" onchange="previewFoto(this,'preview-tambah')">
        </label>
        <img id="preview-tambah" src="" alt="" style="display:none;width:40px;height:40px;object-fit:cover;border-radius:2px;border:1.5px solid var(--neon-yellow);">
    </div>
    <button type="submit">+ Tambah</button>
</form>
</div>

<!-- ===================== BUNDLING ===================== -->
<div class="bundling-section" id="sec-bundling">
<h2 class="bundling-title">🎁 Kelola Paket Bundling</h2>

<div class="bundling-list">
<?php
$bundles = mysqli_query($conn,"SELECT * FROM bundling ORDER BY id ASC");
while($b = mysqli_fetch_array($bundles)):
?>
<div class="bundling-item <?php if($b['status']=='nonaktif') echo 'bundle-nonaktif'; ?>">
    <div class="bundle-icon-big"><?php echo $b['icon']; ?></div>
    <div class="bundle-info-col">
        <div class="bundle-nama-big"><?php echo $b['nama']; ?></div>
        <div class="bundle-isi-big"><?php echo $b['item_makanan']; ?> + <?php echo $b['item_minuman']; ?></div>
        <div class="bundle-harga-row">
            <span class="harga-normal-coret">Rp <?php echo number_format($b['harga_normal'],0,',','.'); ?></span>
            <span class="harga-bundling-big">Rp <?php echo number_format($b['harga_bundling'],0,',','.'); ?></span>
            <span class="bundle-hemat">Hemat Rp <?php echo number_format($b['harga_normal']-$b['harga_bundling'],0,',','.'); ?></span>
        </div>
    </div>
    <div class="bundle-status-badge <?php echo ($b['status']=='aktif')?'badge-aktif':'badge-nonaktif'; ?>">
        <?php echo strtoupper($b['status']); ?>
    </div>
    <div class="bundle-aksi">
        <a href="admin_stok.php?edit_bundling=<?php echo $b['id']; ?>#sec-bundling" class="btn-edit-bundle">✏️ Edit</a>
        <a href="admin_stok.php?hapus_bundling=<?php echo $b['id']; ?>" class="hapus-btn" onclick="return confirm('Hapus bundling ini?')">✕</a>
    </div>
</div>
<?php endwhile; ?>
</div>

<div class="bundling-form-card">
    <h3><?php echo $edit_bundle ? '✏️ Edit Bundling' : '+ Tambah Bundling Baru'; ?></h3>
    <form action="admin_stok.php" method="POST" class="bundling-form">
        <input type="hidden" name="aksi" value="<?php echo $edit_bundle ? 'edit_bundling' : 'tambah_bundling'; ?>">
        <?php if($edit_bundle): ?><input type="hidden" name="b_id" value="<?php echo $edit_bundle['id']; ?>"><?php endif; ?>
        <div class="bundling-form-grid">
            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" name="b_nama" placeholder="Paket Hemat A" required value="<?php echo $edit_bundle ? htmlspecialchars($edit_bundle['nama']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Icon (emoji)</label>
                <input type="text" name="b_icon" placeholder="🍛🥤" maxlength="10" value="<?php echo $edit_bundle ? $edit_bundle['icon'] : '🎁'; ?>">
            </div>
            <div class="form-group">
                <label>Item Makanan</label>
                <select name="b_makanan" required>
                    <option value="" disabled <?php if(!$edit_bundle) echo 'selected'; ?>>Pilih Makanan</option>
                    <?php $mk = mysqli_query($conn,"SELECT nama FROM menu WHERE jenis='makanan' ORDER BY nama ASC");
                    while($r = mysqli_fetch_array($mk)): $sel = ($edit_bundle && $edit_bundle['item_makanan']==$r['nama']) ? 'selected' : ''; ?>
                    <option value="<?php echo $r['nama']; ?>" <?php echo $sel; ?>><?php echo $r['nama']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Item Minuman</label>
                <select name="b_minuman" required>
                    <option value="" disabled <?php if(!$edit_bundle) echo 'selected'; ?>>Pilih Minuman</option>
                    <?php $mn = mysqli_query($conn,"SELECT nama FROM menu WHERE jenis='minuman' ORDER BY nama ASC");
                    while($r = mysqli_fetch_array($mn)): $sel = ($edit_bundle && $edit_bundle['item_minuman']==$r['nama']) ? 'selected' : ''; ?>
                    <option value="<?php echo $r['nama']; ?>" <?php echo $sel; ?>><?php echo $r['nama']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Harga Normal (Rp)</label>
                <input type="number" name="b_harga_normal" placeholder="25000" min="0" required value="<?php echo $edit_bundle ? $edit_bundle['harga_normal'] : ''; ?>">
            </div>
            <div class="form-group">
                <label>Harga Bundling (Rp)</label>
                <input type="number" name="b_harga_bundling" placeholder="21000" min="0" required value="<?php echo $edit_bundle ? $edit_bundle['harga_bundling'] : ''; ?>">
            </div>
            <?php if($edit_bundle): ?>
            <div class="form-group">
                <label>Status</label>
                <select name="b_status">
                    <option value="aktif"    <?php if($edit_bundle['status']=='aktif')    echo 'selected'; ?>>Aktif</option>
                    <option value="nonaktif" <?php if($edit_bundle['status']=='nonaktif') echo 'selected'; ?>>Nonaktif</option>
                </select>
            </div>
            <?php endif; ?>
        </div>
        <div class="bundling-form-aksi">
            <button type="submit" class="btn-simpan-bundle"><?php echo $edit_bundle ? '💾 Simpan' : '+ Tambah Bundling'; ?></button>
            <?php if($edit_bundle): ?><a href="admin_stok.php#sec-bundling" class="btn-batal-bundle">Batal</a><?php endif; ?>
        </div>
    </form>
</div>
</div><!-- end bundling-section -->

<!-- ===================== PROMO ===================== -->
<div class="promo-section" id="sec-promo">
<h2 class="promo-mgmt-title">📣 Kelola Promo</h2>

<div class="promo-mgmt-list">
<?php
$promos = mysqli_query($conn,"SELECT * FROM promo ORDER BY id ASC");
$ada_promo = false;
while($p = mysqli_fetch_array($promos)):
    $ada_promo = true;
?>
<div class="promo-mgmt-item promo-warna-<?php echo $p['warna']; ?> <?php if($p['status']=='nonaktif') echo 'promo-nonaktif'; ?>">
    <div class="promo-mgmt-label"><?php echo $p['label']; ?></div>
    <div class="promo-mgmt-info">
        <div class="promo-mgmt-judul"><?php echo $p['judul']; ?></div>
        <div class="promo-mgmt-desc"><?php echo $p['deskripsi']; ?></div>
    </div>
    <div class="promo-warna-dot dot-<?php echo $p['warna']; ?>"></div>
    <div class="bundle-status-badge <?php echo ($p['status']=='aktif')?'badge-aktif':'badge-nonaktif'; ?>">
        <?php echo strtoupper($p['status']); ?>
    </div>
    <div class="bundle-aksi">
        <a href="admin_stok.php?edit_promo=<?php echo $p['id']; ?>#sec-promo" class="btn-edit-bundle">✏️ Edit</a>
        <a href="admin_stok.php?hapus_promo=<?php echo $p['id']; ?>" class="hapus-btn" onclick="return confirm('Hapus promo ini?')">✕</a>
    </div>
</div>
<?php endwhile;
if(!$ada_promo) echo "<p class='kosong-info'>Belum ada promo. Tambah di bawah.</p>";
?>
</div>

<!-- Form tambah/edit promo -->
<div class="bundling-form-card">
    <h3><?php echo $edit_promo ? '✏️ Edit Promo' : '+ Tambah Promo Baru'; ?></h3>
    <form action="admin_stok.php" method="POST" class="bundling-form">
        <input type="hidden" name="aksi" value="<?php echo $edit_promo ? 'edit_promo' : 'tambah_promo'; ?>">
        <?php if($edit_promo): ?><input type="hidden" name="p_id" value="<?php echo $edit_promo['id']; ?>"><?php endif; ?>
        <div class="bundling-form-grid">
            <div class="form-group">
                <label>Label (misal: 🔥 HOT)</label>
                <input type="text" name="p_label" placeholder="🔥 HOT" required value="<?php echo $edit_promo ? htmlspecialchars($edit_promo['label']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Judul Promo</label>
                <input type="text" name="p_judul" placeholder="Nasi Goreng Spesial" required value="<?php echo $edit_promo ? htmlspecialchars($edit_promo['judul']) : ''; ?>">
            </div>
            <div class="form-group" style="grid-column: span 2">
                <label>Deskripsi</label>
                <input type="text" name="p_desc" placeholder="Diskon 10% setiap hari Jumat!" required value="<?php echo $edit_promo ? htmlspecialchars($edit_promo['deskripsi']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Warna Kartu</label>
                <select name="p_warna" required>
                    <?php
                    $warna_opts = ['pink'=>'🩷 Pink','cyan'=>'🩵 Cyan','yellow'=>'💛 Yellow'];
                    foreach($warna_opts as $val=>$label):
                        $sel = ($edit_promo && $edit_promo['warna']==$val) ? 'selected' : '';
                    ?>
                    <option value="<?php echo $val; ?>" <?php echo $sel; ?>><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if($edit_promo): ?>
            <div class="form-group">
                <label>Status</label>
                <select name="p_status">
                    <option value="aktif"    <?php if($edit_promo['status']=='aktif')    echo 'selected'; ?>>Aktif</option>
                    <option value="nonaktif" <?php if($edit_promo['status']=='nonaktif') echo 'selected'; ?>>Nonaktif</option>
                </select>
            </div>
            <?php endif; ?>
        </div>
        <div class="bundling-form-aksi">
            <button type="submit" class="btn-simpan-bundle"><?php echo $edit_promo ? '💾 Simpan' : '+ Tambah Promo'; ?></button>
            <?php if($edit_promo): ?><a href="admin_stok.php#sec-promo" class="btn-batal-bundle">Batal</a><?php endif; ?>
        </div>
    </form>
</div>
</div><!-- end promo-section -->

<script>
function toggleFotoForm(id){
    var el = document.getElementById('foto-form-' + id);
    el.style.display = (el.style.display==='none') ? 'block' : 'none';
}
function previewFoto(input, previewId){
    var img = document.getElementById(previewId);
    if(input.files && input.files[0]){
        var r = new FileReader();
        r.onload = function(e){ img.src = e.target.result; img.style.display = 'inline-block'; };
        r.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>