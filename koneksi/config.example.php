<?php
/*
 * Salin file ini menjadi koneksi/config.php lalu sesuaikan nilainya.
 * koneksi/config.php TIDAK ikut di-commit (lihat .gitignore).
 *
 * Disarankan memakai user MySQL khusus aplikasi (bukan root),
 * lihat database/create_app_user.sql.
 */
return [
    'db_host' => 'localhost',
    'db_user' => 'erapor_app',
    'db_pass' => 'GANTI_DENGAN_PASSWORD_KUAT',
    'db_name' => 'db_erapor',
];
