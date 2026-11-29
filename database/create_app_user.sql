-- Membuat user MySQL khusus aplikasi E-Rapor (pengganti root tanpa password).
-- Jalankan sebagai root, GANTI password di bawah, lalu isi koneksi/config.php
-- (salin dari koneksi/config.example.php) dengan user & password yang sama.
--
--   mysql -u root -p < database/create_app_user.sql

CREATE USER IF NOT EXISTS 'erapor_app'@'localhost' IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';

-- Hanya hak DML yang dibutuhkan aplikasi (tanpa DROP/ALTER/GRANT).
GRANT SELECT, INSERT, UPDATE, DELETE ON db_erapor.* TO 'erapor_app'@'localhost';

FLUSH PRIVILEGES;
