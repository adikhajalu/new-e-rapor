<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nip = trim((string) ($_POST['nip'] ?? ''));

// Hanya Admin yang boleh mereset password akun Admin.
$target = db_fetch_one($db_connect, "SELECT STATUS_ADMIN FROM tb_user WHERE NIP = ?", [$v_nip]);
if ($target === null) {
    echo json_encode(["isSuccessful" => false, "ret" => "-1", "msg" => "Data pengguna tidak ditemukan."]);
    exit();
}
if ($target['STATUS_ADMIN'] === 'Y' && !is_admin()) {
    auth_deny_forbidden();
}

try {
    db_exec(
        $db_connect,
        "UPDATE tb_user SET PASSWORD = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ? WHERE NIP = ?",
        [password_hash(AUTH_DEFAULT_RESET_PASSWORD, PASSWORD_DEFAULT), $session_user_id, $v_nip]
    );

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "<span style='color: black;'>Password berhasil direset menjadi <label style='color: red; font-weight: bold;'>" . AUTH_DEFAULT_RESET_PASSWORD . "</label> <br>Harap segera infokan password tersebut kepada user bersangkutan. User akan diwajibkan mengganti password saat login berikutnya.</span>";
    echo json_encode($jsondata);
} catch (mysqli_sql_exception $e) {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal reset password, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
}
