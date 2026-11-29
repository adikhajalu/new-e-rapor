<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_tgl_awal         = (string) trim(($_POST['tglAwal'] ?? ''));
$v_tgl_akhir        = (string) trim(($_POST['tglAkhir'] ?? ''));
$v_tahun_ajaran     = (string) trim(($_POST['tahunAjaran'] ?? ''));
$v_semester         = (string) trim(($_POST['semester'] ?? ''));

$v_filter          = " AND TAHUN_PELAJARAN = ? AND SEMESTER = ? AND (? BETWEEN DATE_FORMAT(TGL_AWAL,'%Y-%m-%d') AND DATE_FORMAT(TGL_AKHIR,'%Y-%m-%d') OR ? BETWEEN DATE_FORMAT(TGL_AWAL,'%Y-%m-%d') AND DATE_FORMAT(TGL_AKHIR,'%Y-%m-%d'))"; $v_filter_params = [$v_tahun_ajaran, $v_semester, $v_tgl_awal, $v_tgl_akhir];

$query_count    = "SELECT COUNT(1) CNT_ROW FROM tb_jadwal_penilaian A 
                    WHERE 1=1 $v_filter"; $query_count_params = [...$v_filter_params];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_exist  = $data_count['CNT_ROW'];


if($v_total_exist > 0){
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Data Jadwal Penilaian pada periode tersebut sudah pernah direkam sebelumnya, silakan cek ulang kembali.";
    echo json_encode($jsondata);
    exit();
}
else 
{
    $query_max  = "SELECT IFNULL(MAX(NO_URUT),0) AS NO_URUT FROM tb_jadwal_penilaian WHERE TAHUN_PELAJARAN = ? AND SEMESTER = ?"; $query_max_params = [$v_tahun_ajaran, $v_semester];
    $result_max = db_query($db_connect, $query_max, $query_max_params);
    $row_max    = mysqli_fetch_assoc($result_max);
    $v_no_urut  = intval($row_max['NO_URUT']) + 1;

    $query  = "INSERT INTO tb_jadwal_penilaian (NO_URUT, TAHUN_PELAJARAN, SEMESTER, TGL_AWAL, TGL_AKHIR, TGL_REKAM, PETUGAS_REKAM) 
                       VALUES (?, ?, ?, DATE_FORMAT(?, '%Y/%m/%d'), DATE_FORMAT(?, '%Y/%m/%d'), NOW(),?) "; $query_params = [$v_no_urut, $v_tahun_ajaran, $v_semester, $v_tgl_awal, $v_tgl_akhir, $session_user_id];
    $db_ext = db_query($db_connect, $query, $query_params);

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

