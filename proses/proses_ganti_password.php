<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
include '../includes/fungsi.php';

// User hanya boleh mengganti password miliknya sendiri (NIP dari sesi, bukan dari POST).
$v_nip      = $session_user_id;
$v_pwd_lama = (string) ($_POST['pwdLama'] ?? '');
$v_pwd_baru = (string) ($_POST['pwdBaru'] ?? '');

function ganti_password_gagal(string $msg): void
{
    echo json_encode(["isSuccessful" => false, "ret" => "-1", "msg" => $msg]);
    exit();
}

if (strlen($v_pwd_baru) < 6 || strlen($v_pwd_baru) > 20
    || !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/', $v_pwd_baru)) {
    ganti_password_gagal("Password baru harus 6-20 karakter dan mengandung huruf besar, huruf kecil, angka, dan simbol.");
}

if (hash_equals(AUTH_DEFAULT_RESET_PASSWORD, $v_pwd_baru)) {
    ganti_password_gagal("Password baru tidak boleh sama dengan password default.");
}

$data = db_fetch_one($db_connect, "SELECT PASSWORD FROM tb_user WHERE NIP = ?", [$v_nip]);
if ($data === null) {
    ganti_password_gagal("Data pengguna tidak ditemukan.");
}

$stored = (string) $data['PASSWORD'];
if (password_get_info($stored)['algo'] !== null) {
    $lama_ok = password_verify($v_pwd_lama, $stored);
} else {
    // Password format lama (belum termigrasi).
    $legacy  = hybridEncrypt(mysqli_real_escape_string($db_connect, $v_pwd_lama), 'WlhKaGNHOXlVMjFoYTNCaFEyOXdlWEpwWjJoMFFubEdaV3hzYVc1aFMzVnRZV3ho');
    $lama_ok = $stored !== '' && hash_equals($stored, $legacy);
}

if (!$lama_ok) {
    ganti_password_gagal("Password lama tidak sesuai, silakan coba kembali.");
}

try {
    db_exec(
        $db_connect,
        "UPDATE tb_user SET PASSWORD = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ? WHERE NIP = ?",
        [password_hash($v_pwd_baru, PASSWORD_DEFAULT), $session_user_id, $v_nip]
    );
    $_SESSION['wajib_ganti_password'] = false;
    session_regenerate_id(true);

    echo json_encode(["isSuccessful" => true, "ret" => "1", "msg" => "Berhasil ubah password."]);
} catch (mysqli_sql_exception $e) {
    ganti_password_gagal("Gagal ubah password, silakan coba beberapa saat lagi.");
}
