<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nama             = trim((string) ($_POST['nama'] ?? ''));
$v_posisi_jabatan   = trim((string) ($_POST['posisiJabatan'] ?? ''));
$v_status_aktif     = ($_POST['statusAktif'] ?? 'T') === 'Y' ? 'Y' : 'T';
$v_status_kepsek    = ($_POST['statusKepsek'] ?? 'T') === 'Y' ? 'Y' : 'T';
$v_status_admin     = ($_POST['statusAdmin'] ?? 'T') === 'Y' ? 'Y' : 'T';
$v_nip_old          = trim((string) ($_POST['nipOld'] ?? ''));
$v_status_karyawan  = (string) ($_POST['statusKaryawan'] ?? '');
$v_status_guru      = $v_status_karyawan === "STATUS_GURU"      ? "Y" : "T";
$v_status_kesiswaan = $v_status_karyawan === "STATUS_KESISWAAN" ? "Y" : "T";
$v_status_kurikulum = $v_status_karyawan === "STATUS_KURIKULUM" ? "Y" : "T";

$target = db_fetch_one($db_connect, "SELECT STATUS_ADMIN FROM tb_user WHERE NIP = ?", [$v_nip_old]);
if ($target === null) {
    echo json_encode(["isSuccessful" => false, "ret" => "-1", "msg" => "Data pengguna tidak ditemukan."]);
    exit();
}

// Non-admin tidak boleh mengubah akun Admin maupun memberi/mencabut status Admin.
if (!is_admin() && ($target['STATUS_ADMIN'] === 'Y' || $v_status_admin === 'Y')) {
    auth_deny_forbidden();
}

try {
    db_exec(
        $db_connect,
        "UPDATE tb_user SET NAMA = ?, POSISI_JABATAN = ?, STATUS_AKTIF = ?, STATUS_KEPALA_SEKOLAH = ?, STATUS_ADMIN = ?,
                STATUS_GURU = ?, STATUS_KESISWAAN = ?, STATUS_KURIKULUM = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ?
          WHERE NIP = ?",
        [$v_nama, $v_posisi_jabatan, $v_status_aktif, $v_status_kepsek, $v_status_admin,
         $v_status_guru, $v_status_kesiswaan, $v_status_kurikulum, $session_user_id, $v_nip_old]
    );

    echo json_encode(["isSuccessful" => true, "ret" => "1", "msg" => "Berhasil ubah data."]);
} catch (mysqli_sql_exception $e) {
    echo json_encode(["isSuccessful" => false, "ret" => "-1", "msg" => "Gagal ubah data, silakan coba beberapa saat lagi."]);
    exit();
}
