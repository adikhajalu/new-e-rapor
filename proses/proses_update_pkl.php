<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nis              = (string) ($_POST['nis'] ?? '');
$v_kelas            = (string) ($_POST['kelas'] ?? '');
$v_tahun_pelajaran  = (string) ($_POST['tahunAjaran'] ?? '');
$v_semester         = (string) ($_POST['semester'] ?? '');
$v_mitra_du_di_old  = (string) ($_POST['mitraDuDiOld'] ?? '');
$v_mitra_du_di_new  = (string) ($_POST['mitraDuDiNew'] ?? '');
$v_lokasi           = (string) ($_POST['lokasi'] ?? '');
$v_filter           = " AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? AND MITRA_DU_DI = ? "; $v_filter_params = [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester, $v_mitra_du_di_old];

try 
{
    $query              = "UPDATE tb_pkl SET MITRA_DU_DI = ?, LOKASI = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ? 
                            WHERE 1=1 $v_filter "; $query_params = [$v_mitra_du_di_new, $v_lokasi, $session_user_id, ...$v_filter_params];
    $db_ext             = db_query($db_connect, $query, $query_params);

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Berhasil ubah data.";
    echo json_encode($jsondata);

}
catch (mysqli_sql_exception $e) 
{
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal menyimpan data, silakan coba beberapa saat lagi.";
    error_log($e->getMessage()); // detail error tidak dikirim ke browser
    if ($e->getCode() == 1062) 
    {
        $jsondata["msg"] = "Data PKL dengan NIS, Kelas, Semester, Tahun Ajaran dan Mitra DU/DI tersebut sudah ada, silakan cek kembali data yang akan disimpan.";
    }
    echo json_encode($jsondata);
    exit();
}


?>

