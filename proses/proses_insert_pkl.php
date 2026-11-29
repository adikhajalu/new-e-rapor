<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nis              = (string) ($_POST['nis'] ?? '');
$v_nama_siswa       = mysqli_real_escape_string($db_connect, ($_POST['namaSiswa'] ?? ''));
$v_kelas            = (string) ($_POST['kelas'] ?? '');
$v_tahun_pelajaran  = (string) ($_POST['tahunAjaran'] ?? '');
$v_semester         = (string) ($_POST['semester'] ?? '');
$v_mitra_du_di      = (string) ($_POST['mitraDuDi'] ?? '');
$v_lokasi           = (string) ($_POST['lokasi'] ?? '');
$v_filter           = " AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? AND MITRA_DU_DI = ?"; $v_filter_params = [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester, $v_mitra_du_di];

$query_count    = "SELECT COUNT(1) CNT_ROW FROM tb_pkl A 
                    WHERE 1=1 $v_filter"; $query_count_params = [...$v_filter_params];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_exist  = $data_count['CNT_ROW'];

if($v_total_exist > 0){
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Data PKL dengan NIS, Kelas, Tahun Ajaran, Semester dan Mitra DU/DI tersebut sudah ada, silakan cek kembali data yang akan disimpan.";
    echo json_encode($jsondata);
    exit();
}
else 
{
    $query          = "INSERT INTO tb_pkl (NIS, KELAS, TAHUN_PELAJARAN, SEMESTER, MITRA_DU_DI, LOKASI, TGL_REKAM, PETUGAS_REKAM) 
                       VALUES (?, UPPER(?), ?, ?, ?, ?, NOW(), ?) "; $query_params = [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester, $v_mitra_du_di, $v_lokasi, $session_user_id];
    $db_ext         = db_query($db_connect, $query, $query_params);

    if($db_ext == true)
    {
        $jsondata["isSuccessful"]   = true;
        $jsondata["ret"]            = "1";
        $jsondata["msg"]            = "Berhasil simpan data.";
        echo json_encode($jsondata);

    } else {
        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Gagal simpan data, silakan coba beberapa saat lagi.";
        echo json_encode($jsondata);
        exit();
    }
}



?>

