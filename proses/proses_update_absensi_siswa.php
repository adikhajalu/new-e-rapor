<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KESISWAAN');

$v_nama_siswa           = mysqli_real_escape_string($db_connect, ($_POST['namaSiswa'] ?? ''));
$v_nis                  = (string) ($_POST['nis'] ?? '');
$v_kelas                = (string) ($_POST['kelas'] ?? '');
$v_tahun_pelajaran      = (string) ($_POST['tahunAjaran'] ?? '');
$v_semester             = (string) ($_POST['semester'] ?? '');
$v_kehadiran            = (int) ($_POST['kehadiran'] ?? 0);
$v_sakit                = (int) ($_POST['sakit'] ?? 0);
$v_izin                 = (int) ($_POST['izin'] ?? 0);
$v_tanpa_keterangan     = (int) ($_POST['tanpaKeterangan'] ?? 0);
$v_filter               = " AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? "; $v_filter_params = [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester];

$query              = "UPDATE tb_absensi_siswa SET KEHADIRAN = $v_kehadiran, SAKIT = $v_sakit, IZIN = $v_izin, TANPA_KETERANGAN = $v_tanpa_keterangan, TGL_UBAH = NOW(), PETUGAS_UBAH = ? 
                        WHERE 1=1 $v_filter "; $query_params = [$session_user_id, ...$v_filter_params];
$db_ext             = db_query($db_connect, $query, $query_params);

if($db_ext == true)
{
    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Berhasil ubah data.";
    echo json_encode($jsondata);

} else {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal ubah data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
    exit();
}


?>

