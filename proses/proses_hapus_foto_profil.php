<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';

// Hapus foto profil milik akun yang sedang login (kembali ke avatar bawaan).
foto_profil_hapus((string) $session_user_id);

json_success(['url' => foto_profil_url((string) $session_user_id)], 'Foto profil dihapus.');
