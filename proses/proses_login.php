<?php
include '../koneksi/koneksi.php';
include '../includes/fungsi.php';
require_once '../includes/auth.php';

/*
 * Key lama yang dipakai hybridEncrypt untuk menyimpan password.
 * Hanya dipakai untuk memverifikasi password format lama; begitu user berhasil
 * login, password langsung di-hash ulang dengan password_hash().
 */
const LEGACY_PASSWORD_KEY = 'WlhKaGNHOXlVMjFoYTNCaFEyOXdlWEpwWjJoMFFubEdaV3hzYVc1aFMzVnRZV3ho';

$v_nip      = trim((string) ($_POST['nip'] ?? ''));
$v_password = (string) ($_POST['password'] ?? '');

function login_gagal(): void
{
    echo json_encode([
        "isSuccessful" => false,
        "ret"          => "-1",
        "msg"          => "Kombinasi NIP dan password tidak ditemukan, pastikan data yang diinput sudah sesuai.",
    ]);
    exit();
}

if ($v_nip === '' || $v_password === '') {
    login_gagal();
}

$data = db_fetch_one($db_connect, "SELECT * FROM tb_user WHERE NIP = ? AND STATUS_AKTIF = 'Y'", [$v_nip]);
if ($data === null) {
    login_gagal();
}

$stored        = (string) $data['PASSWORD'];
$is_hashed     = password_get_info($stored)['algo'] !== null;
$password_ok   = false;

if ($is_hashed) {
    $password_ok = password_verify($v_password, $stored);
} else {
    // Format lama: hybridEncrypt(mysqli_real_escape_string(password), key)
    $legacy      = hybridEncrypt(mysqli_real_escape_string($db_connect, $v_password), LEGACY_PASSWORD_KEY);
    $password_ok = $stored !== '' && hash_equals($stored, $legacy);
}

if (!$password_ok) {
    login_gagal();
}

// Migrasi ke password_hash / rehash bila algoritma default berubah.
if (!$is_hashed || password_needs_rehash($stored, PASSWORD_DEFAULT)) {
    db_exec($db_connect, "UPDATE tb_user SET PASSWORD = ? WHERE NIP = ?", [password_hash($v_password, PASSWORD_DEFAULT), $data['NIP']]);
}

// Wajib ganti password bila masih memakai password default hasil reset.
$wajib_ganti = hash_equals(AUTH_DEFAULT_RESET_PASSWORD, $v_password);

session_start();
session_regenerate_id(true);
$_SESSION['user_id']               = $data['NIP'];
$_SESSION['nama']                  = $data['NAMA'];
$_SESSION['POSISI_JABATAN']        = $data['POSISI_JABATAN'];
$_SESSION['STATUS_KEPALA_SEKOLAH'] = $data['STATUS_KEPALA_SEKOLAH'];
$_SESSION['STATUS_ADMIN']          = $data['STATUS_ADMIN'];
$_SESSION['STATUS_GURU']           = $data['STATUS_GURU'];
$_SESSION['STATUS_KESISWAAN']      = $data['STATUS_KESISWAAN'];
$_SESSION['STATUS_KURIKULUM']      = $data['STATUS_KURIKULUM'];
// Key acak per sesi untuk menyamarkan parameter URL (?datasent=) di browser.
$_SESSION['key_value']             = bin2hex(random_bytes(24));
$_SESSION['wajib_ganti_password']  = $wajib_ganti;
// Token CSRF baru untuk setiap login.
$_SESSION['csrf_token']            = bin2hex(random_bytes(32));

echo json_encode([
    "isSuccessful" => true,
    "ret"          => "1",
    "data"         => [
        "userId"            => $data['NIP'],
        "nama"              => $data['NAMA'],
        "posisiJabatan"     => $data['POSISI_JABATAN'],
        "wajibGantiPassword"=> $wajib_ganti,
    ],
    "msg"          => "Sukses login.",
]);
