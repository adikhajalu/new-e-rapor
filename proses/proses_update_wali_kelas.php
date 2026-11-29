<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

// Function untuk kategorikan error message
function getErrorCategory($errorCode, $errorMsg) {
    switch($errorCode) {
        case 1062:
            return "Data sudah ada (duplikat), silakan pastikan data yang dimasukkan belum pernah disimpan sebelumnya.";
        case 1054:
            return "Database error: Field tidak ditemukan.";
        case 1305:
            return "Database error: Procedure tidak ditemukan.";
        default:
            error_log($errorMsg); // detail hanya di log server
            return "Gagal memproses data, silakan coba beberapa saat lagi.";
    }
}

$v_nip                  = (string) ($_POST['nip'] ?? '');
$v_kelas                = (string) ($_POST['kelas'] ?? '');
require_kelas_format($v_kelas);
$v_tahun_ajaran         = (string) ($_POST['tahunAjaran'] ?? '');
$v_keterangan           = (string) ($_POST['keterangan'] ?? '');
$v_old_kelas            = (string) ($_POST['oldKelas'] ?? '');
$v_old_tahun_ajaran     = (string) ($_POST['oldTahunAjaran'] ?? '');
$v_filter_old           = " AND NIP = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? "; $v_filter_old_params = [$v_nip, $v_old_kelas, $v_old_tahun_ajaran];


$query          = "UPDATE tb_wali_kelas SET KELAS = TRIM(?), TAHUN_PELAJARAN = TRIM(?), KETERANGAN = TRIM(?), TGL_UBAH = NOW(), PETUGAS_UBAH = ?
                    WHERE 1=1 $v_filter_old "; $query_params = [$v_kelas, $v_tahun_ajaran, $v_keterangan, $session_user_id, ...$v_filter_old_params];

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db_ext = db_query($db_connect, $query, $query_params);

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Berhasil ubah data.";
    echo json_encode($jsondata);

} catch (mysqli_sql_exception $e) {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = getErrorCategory($e->getCode(), $e->getMessage());
    echo json_encode($jsondata);
    exit();
}




?>

