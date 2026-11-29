<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nip              = trim((string) ($_POST['nip'] ?? ''));
$v_nama             = trim((string) ($_POST['nama'] ?? ''));
$v_posisi_jabatan   = trim((string) ($_POST['posisiJabatan'] ?? ''));
$v_status_kepsek    = ($_POST['statusKepSek'] ?? 'T') === 'Y' ? 'Y' : 'T';
$v_status_admin     = ($_POST['statusAdmin'] ?? 'T') === 'Y' ? 'Y' : 'T';
$v_status_karyawan  = (string) ($_POST['statusKaryawan'] ?? '');
$v_status_guru      = $v_status_karyawan === "STATUS_GURU"      ? "Y" : "T";
$v_status_kesiswaan = $v_status_karyawan === "STATUS_KESISWAAN" ? "Y" : "T";
$v_status_kurikulum = $v_status_karyawan === "STATUS_KURIKULUM" ? "Y" : "T";

// Hanya Admin yang boleh membuat akun Admin.
if ($v_status_admin === 'Y' && !is_admin()) {
    auth_deny_forbidden();
}

if ($v_nip === '' || $v_nama === '') {
    echo json_encode(["isSuccessful" => false, "ret" => "-1", "msg" => "NIP dan Nama harus diisi."]);
    exit();
}

try {
    db_exec(
        $db_connect,
        "INSERT INTO tb_user (NIP, NAMA, POSISI_JABATAN, STATUS_KEPALA_SEKOLAH, STATUS_AKTIF, STATUS_ADMIN, PASSWORD, TGL_REKAM, PETUGAS_REKAM, STATUS_GURU, STATUS_KESISWAAN, STATUS_KURIKULUM)
         VALUES (?, ?, ?, ?, 'Y', ?, ?, NOW(), ?, ?, ?, ?)",
        [$v_nip, $v_nama, $v_posisi_jabatan, $v_status_kepsek, $v_status_admin,
         password_hash(AUTH_DEFAULT_RESET_PASSWORD, PASSWORD_DEFAULT),
         $session_user_id, $v_status_guru, $v_status_kesiswaan, $v_status_kurikulum]
    );

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Data user berhasil ditambahkan dengan User/NIP: " . htmlspecialchars($v_nip) . " dan Password: " . AUTH_DEFAULT_RESET_PASSWORD . " . Harap segera infokan password tersebut kepada user bersangkutan. User akan diwajibkan mengganti password saat login pertama.";
    echo json_encode($jsondata);
} catch (mysqli_sql_exception $e) {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal menyimpan data, silakan coba beberapa saat lagi.";
    if ($e->getCode() == 1062) {
        $jsondata["msg"] = "Data NIP sudah ada, silakan cek kembali data yang akan direkam.";
    }
    echo json_encode($jsondata);
    exit();
}
