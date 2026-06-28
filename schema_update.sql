
CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis ENUM('makanan','minuman') NOT NULL,
    nama VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    status ENUM('tersedia','habis') NOT NULL DEFAULT 'tersedia'
);

-- Isi data menu awal (sesuai menu yang sudah ada di order.php sebelumnya)
INSERT INTO menu (jenis, nama, harga, status) VALUES
('makanan', 'Nasi Goreng', 15000, 'tersedia'),
('makanan', 'Mie Goreng', 12000, 'tersedia'),
('makanan', 'Ayam Geprek', 18000, 'tersedia'),
('minuman', 'Es Teh', 5000, 'tersedia'),
('minuman', 'Es Jeruk', 7000, 'tersedia'),
('minuman', 'Kopi', 8000, 'tersedia');

ALTER TABLE pesanan
ADD COLUMN status_bayar VARCHAR(20) NOT NULL DEFAULT 'Belum Bayar' AFTER metode;
