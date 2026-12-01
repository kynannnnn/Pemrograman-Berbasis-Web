-- Dijalankan otomatis saat container MySQL pertama kali dibuat
CREATE TABLE IF NOT EXISTS pesan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    isi TEXT NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO pesan (nama, isi) VALUES
    ('Admin', 'Halo! Koneksi PHP ke MySQL lewat Docker berhasil.');
