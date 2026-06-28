<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// =============================================
// Foto default fallback (kalau belum diupload)
// =============================================
$foto_default_makanan = 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=300&q=80';
$foto_default_minuman = 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=300&q=80';

// =============================================
// Data Promo — diambil dari database
// =============================================
$promos = [];
$qp = mysqli_query($conn,"SELECT * FROM promo WHERE status='aktif' ORDER BY id ASC");
while($row = mysqli_fetch_array($qp)){
    $promos[] = [
        'label' => $row['label'],
        'judul' => $row['judul'],
        'desc'  => $row['deskripsi'],
        'warna' => $row['warna'],
    ];
}

// =============================================
// Data Bundling — diambil dari database
// =============================================
$bundlings = [];
$qb = mysqli_query($conn,"SELECT * FROM bundling WHERE status='aktif' ORDER BY id ASC");
while($row = mysqli_fetch_array($qb)){
    $bundlings[] = [
        'id'             => $row['id'],
        'nama'           => $row['nama'],
        'icon'           => $row['icon'],
        'isi'            => [$row['item_makanan'], $row['item_minuman']],
        'harga_normal'   => $row['harga_normal'],
        'harga_bundling' => $row['harga_bundling'],
    ];
}

// =============================================
// Tambah item satuan ke keranjang
// =============================================
if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['aksi']) && $_POST['aksi'] == "tambah"){
    $nama  = $_POST['nama_item'];
    $jenis = $_POST['jenis'];
    $jumlah = (int)$_POST['jumlah'];

    $q = mysqli_query($conn,"SELECT * FROM menu WHERE nama='$nama' AND jenis='$jenis'");
    $item = mysqli_fetch_array($q);

    if($item && $item['status'] == 'tersedia' && $jumlah > 0){
        $sudahAda = false;
        foreach($_SESSION['cart'] as &$c){
            if($c['nama'] == $nama && $c['jenis'] == $jenis){
                $c['jumlah'] += $jumlah;
                $sudahAda = true;
                break;
            }
        }
        unset($c);
        if(!$sudahAda){
            $_SESSION['cart'][] = [
                'nama'  => $nama,
                'jenis' => $jenis,
                'harga' => $item['harga'],
                'jumlah'=> $jumlah
            ];
        }
    }
    header("Location: order.php");
    exit();
}

// =============================================
// Tambah bundling ke keranjang (1 entri, harga bundling)
// =============================================
if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['aksi']) && $_POST['aksi'] == "bundling"){
    $bundle_idx = (int)$_POST['bundle_idx'];
    if(isset($bundlings[$bundle_idx])){
        $bundle     = $bundlings[$bundle_idx];
        $nama_paket = $bundle['nama'];                  // misal "Paket Hemat A"
        $harga_fix  = $bundle['harga_bundling'];        // harga diskon
        $label_isi  = implode(' + ', $bundle['isi']);   // "Nasi Goreng + Es Teh"

        // Cek apakah paket yang sama sudah ada di keranjang
        $sudahAda = false;
        foreach($_SESSION['cart'] as &$c){
            if($c['nama'] == $nama_paket && $c['jenis'] == 'bundling'){
                $c['jumlah'] += 1;
                $sudahAda = true;
                break;
            }
        }
        unset($c);

        if(!$sudahAda){
            $_SESSION['cart'][] = [
                'nama'   => $nama_paket,
                'jenis'  => 'bundling',
                'detail' => $label_isi,   // untuk ditampilkan di keranjang
                'harga'  => $harga_fix,
                'jumlah' => 1
            ];
        }
    }
    header("Location: order.php");
    exit();
}

// Hapus item
if(isset($_GET['hapus_index'])){
    $idx = (int)$_GET['hapus_index'];
    if(isset($_SESSION['cart'][$idx])){
        unset($_SESSION['cart'][$idx]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: order.php");
    exit();
}

// Kosongkan keranjang
if(isset($_GET['kosongkan'])){
    $_SESSION['cart'] = [];
    header("Location: order.php");
    exit();
}

// Hitung total
$totalKeranjang = 0;
foreach($_SESSION['cart'] as $c){
    $totalKeranjang += $c['harga'] * $c['jumlah'];
}

// Ambil semua menu dari DB
$all_makanan = [];
$q = mysqli_query($conn,"SELECT * FROM menu WHERE jenis='makanan' ORDER BY id ASC");
while($m = mysqli_fetch_array($q)) $all_makanan[] = $m;

$all_minuman = [];
$q = mysqli_query($conn,"SELECT * FROM menu WHERE jenis='minuman' ORDER BY id ASC");
while($m = mysqli_fetch_array($q)) $all_minuman[] = $m;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order — WarMar</title>
<link rel="stylesheet" href="order2.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jersey+25&family=Poppins:wght@300;400;600;700;900&family=Whisper&display=swap" rel="stylesheet">
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <a href="index.php" class="back-btn">← Beranda</a>
    <h1><span>WAR</span>MAR</h1>
    <div class="cart-badge-wrap">
        <span class="cart-badge"><?php echo array_sum(array_column($_SESSION['cart'],'jumlah')); ?> item</span>
    </div>
</div>

<!-- MAIN LAYOUT: SIDEBAR | MENU | KERANJANG -->
<div class="main-layout">

    <!-- ===================== SIDEBAR KIRI ===================== -->
    <aside class="sidebar">

        <!-- PROMO -->
        <div class="sidebar-section">
            <div class="sidebar-title">📣 Promo</div>
            <?php foreach($promos as $p): ?>
            <div class="promo-card promo-<?php echo $p['warna']; ?>">
                <span class="promo-label"><?php echo $p['label']; ?></span>
                <div class="promo-judul"><?php echo $p['judul']; ?></div>
                <div class="promo-desc"><?php echo $p['desc']; ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- BUNDLING -->
        <div class="sidebar-section">
            <div class="sidebar-title">🎁 Paket Bundling</div>
            <?php foreach($bundlings as $bi => $b): ?>
            <div class="bundle-card">
                <div class="bundle-icon"><?php echo $b['icon']; ?></div>
                <div class="bundle-info">
                    <div class="bundle-nama"><?php echo $b['nama']; ?></div>
                    <div class="bundle-isi"><?php echo implode(' + ', $b['isi']); ?></div>
                    <div class="bundle-harga">
                        <span class="harga-coret">Rp <?php echo number_format($b['harga_normal'],0,',','.'); ?></span>
                        <span class="harga-bundle">Rp <?php echo number_format($b['harga_bundling'],0,',','.'); ?></span>
                    </div>
                </div>
                <form action="order.php" method="POST" style="margin:0">
                    <input type="hidden" name="aksi" value="bundling">
                    <input type="hidden" name="bundle_idx" value="<?php echo $bi; ?>">
                    <button type="submit" class="btn-bundle">+</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>

    </aside>

    <!-- ===================== MENU UTAMA ===================== -->
    <main class="menu-utama">

        <!-- TAB NAVIGASI -->
        <div class="tab-nav">
            <button class="tab-btn active" onclick="switchTab('makanan', this)">🍛 Makanan</button>
            <button class="tab-btn" onclick="switchTab('minuman', this)">🥤 Minuman</button>
        </div>

        <!-- GRID MAKANAN -->
        <div id="tab-makanan" class="menu-grid">
            <?php foreach($all_makanan as $m):
                $habis = ($m['status'] == 'habis');
                $foto  = (!empty($m['foto']) && file_exists($m['foto'])) ? $m['foto'] : $foto_default_makanan;
            ?>
            <div class="menu-card <?php if($habis) echo 'habis'; ?>">
                <div class="menu-card-img">
                    <img src="<?php echo $foto; ?>" alt="<?php echo $m['nama']; ?>" loading="lazy">
                    <?php if($habis): ?>
                    <div class="habis-overlay">HABIS</div>
                    <?php endif; ?>
                </div>
                <div class="menu-card-body">
                    <div class="menu-card-nama"><?php echo $m['nama']; ?></div>
                    <div class="menu-card-harga">Rp <?php echo number_format($m['harga'],0,',','.'); ?></div>
                    <?php if(!$habis): ?>
                    <form action="order.php" method="POST" class="menu-card-form">
                        <input type="hidden" name="aksi" value="tambah">
                        <input type="hidden" name="jenis" value="makanan">
                        <input type="hidden" name="nama_item" value="<?php echo $m['nama']; ?>">
                        <div class="qty-row">
                            <input type="number" name="jumlah" min="1" value="1" class="qty-input">
                            <button type="submit" class="btn-tambah">+ Tambah</button>
                        </div>
                    </form>
                    <?php else: ?>
                    <button class="btn-habis" disabled>Tidak Tersedia</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- GRID MINUMAN -->
        <div id="tab-minuman" class="menu-grid" style="display:none">
            <?php foreach($all_minuman as $m):
                $habis = ($m['status'] == 'habis');
                $foto  = (!empty($m['foto']) && file_exists($m['foto'])) ? $m['foto'] : $foto_default_minuman;
            ?>
            <div class="menu-card <?php if($habis) echo 'habis'; ?>">
                <div class="menu-card-img">
                    <img src="<?php echo $foto; ?>" alt="<?php echo $m['nama']; ?>" loading="lazy">
                    <?php if($habis): ?>
                    <div class="habis-overlay">HABIS</div>
                    <?php endif; ?>
                </div>
                <div class="menu-card-body">
                    <div class="menu-card-nama"><?php echo $m['nama']; ?></div>
                    <div class="menu-card-harga">Rp <?php echo number_format($m['harga'],0,',','.'); ?></div>
                    <?php if(!$habis): ?>
                    <form action="order.php" method="POST" class="menu-card-form">
                        <input type="hidden" name="aksi" value="tambah">
                        <input type="hidden" name="jenis" value="minuman">
                        <input type="hidden" name="nama_item" value="<?php echo $m['nama']; ?>">
                        <div class="qty-row">
                            <input type="number" name="jumlah" min="1" value="1" class="qty-input">
                            <button type="submit" class="btn-tambah">+ Tambah</button>
                        </div>
                    </form>
                    <?php else: ?>
                    <button class="btn-habis" disabled>Tidak Tersedia</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </main>

    <!-- ===================== KERANJANG KANAN ===================== -->
    <aside class="keranjang-sidebar">
        <div class="keranjang-inner">
            <div class="keranjang-head">🛒 Keranjang</div>

            <?php if(empty($_SESSION['cart'])): ?>
            <p class="keranjang-kosong">Keranjang masih kosong.</p>
            <?php else: ?>

            <div class="keranjang-list">
                <?php foreach($_SESSION['cart'] as $i => $c): ?>
                <div class="keranjang-item <?php if($c['jenis']=='bundling') echo 'item-bundling'; ?>">
                    <div class="item-info">
                        <span class="item-nama">
                            <?php if($c['jenis']=='bundling') echo '🎁 '; ?>
                            <?php echo $c['nama']; ?>
                        </span>
                        <?php if($c['jenis']=='bundling' && isset($c['detail'])): ?>
                        <span class="item-bundle-isi"><?php echo $c['detail']; ?></span>
                        <?php endif; ?>
                        <span class="item-detail"><?php echo $c['jumlah']; ?> × Rp <?php echo number_format($c['harga'],0,',','.'); ?></span>
                    </div>
                    <span class="item-subtotal">Rp <?php echo number_format($c['harga'] * $c['jumlah'],0,',','.'); ?></span>
                    <a href="order.php?hapus_index=<?php echo $i; ?>" class="hapus-item">✕</a>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="keranjang-total">
                <span>Total</span>
                <span>Rp <?php echo number_format($totalKeranjang,0,',','.'); ?></span>
            </div>

            <div class="keranjang-aksi">
                <a href="order.php?kosongkan=1" class="btn-kosongkan" onclick="return confirm('Kosongkan keranjang?')">Kosongkan</a>
                <a href="bayar.php" class="btn-checkout">Checkout →</a>
            </div>

            <?php endif; ?>
        </div>
    </aside>

</div><!-- end .main-layout -->

<script>
function switchTab(tab, el){
    document.getElementById('tab-makanan').style.display = 'none';
    document.getElementById('tab-minuman').style.display = 'none';
    document.getElementById('tab-' + tab).style.display = 'grid';
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
}
</script>

</body>
</html>