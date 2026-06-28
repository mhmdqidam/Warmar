-- ===========================================
-- SCHEMA UPDATE 2 — Pesanan Multi-Item (Keranjang)
-- Jalankan di phpMyAdmin, database: order_makan
-- Jalankan SETELAH schema_update.sql yang pertama
-- ===========================================

-- CATATAN PENTING:
-- Struktur tabel pesanan yang lama (1 pesanan = 1 makanan + 1 minuman)
-- diganti total. Tabel pesanan lama akan di-backup dulu sebagai
-- pesanan_lama (kalau ada datanya), lalu dibuat ulang dari nol.
-- Kalau pesanan lama tidak penting untuk disimpan, boleh diabaikan
-- atau dihapus manual nanti.

-- 1. Backup tabel pesanan lama (kalau ada isinya, biar gak hilang begitu saja)
CREATE TABLE IF NOT EXISTS pesanan_lama LIKE pesanan;
INSERT INTO pesanan_lama SELECT * FROM pesanan;

-- 2. Hapus tabel pesanan lama, buat ulang dengan struktur baru
DROP TABLE pesanan;

CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    total INT NOT NULL,
    metode VARCHAR(20) NOT NULL,
    status_bayar VARCHAR(20) NOT NULL DEFAULT 'Belum Bayar',
    waktu DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel baru untuk detail item per pesanan (1 pesanan bisa banyak item)
CREATE TABLE IF NOT EXISTS pesanan_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    jenis ENUM('makanan','minuman') NOT NULL,
    nama_item VARCHAR(100) NOT NULL,
    harga_satuan INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
);
