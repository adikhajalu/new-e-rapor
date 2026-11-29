<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';

// Setiap akun yang login boleh mengganti foto profilnya SENDIRI (NIP dari sesi, bukan dari request).
$pesan = foto_profil_simpan($_FILES['foto'] ?? [], (string) $session_user_id);
if ($pesan !== null) {
    json_fail($pesan);
}

json_success(['url' => foto_profil_url((string) $session_user_id)], 'Foto profil berhasil diperbarui.');
