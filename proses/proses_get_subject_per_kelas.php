<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');

$v_tahun_pelajaran  = ($_POST['tahunAjaran'] ?? '');
$v_semester         = ($_POST['semester'] ?? '');
$v_kelas            = ($_POST['kelas'] ?? '');

if($session_st_admin == "Y")
{
    $v_filter           = " AND A.TAHUN_PELAJARAN = ? AND B.SEMESTER = ? AND A.KELAS = ? "; $v_filter_params = [$v_tahun_pelajaran, $v_semester, $v_kelas];
}
else
{
    $v_filter           = " AND A.NIP = ? AND A.TAHUN_PELAJARAN = ? AND B.SEMESTER = ? AND A.KELAS = ? "; $v_filter_params = [$session_user_id, $v_tahun_pelajaran, $v_semester, $v_kelas];
}

$query_detil        = "SELECT B.ID_MAPEL, B.NAMA_MAPEL, A.NIP, (SELECT X.NAMA FROM tb_user X WHERE X.NIP = A.NIP) AS NAMA_GURU FROM tb_guru_mapel A, tb_mapel B WHERE A.ID_MAPEL_SEMESTER = B.ID_MAPEL_SEMESTER $v_filter"; $query_detil_params = [...$v_filter_params]; 

try {
    $db_ext             = db_query($db_connect, $query_detil, $query_detil_params);

    if(mysqli_num_rows($db_ext) > 0){
        while ($data = mysqli_fetch_array($db_ext)) 
        {
            $jdata[] = $data;
        }

        $jsondata["isSuccessful"]   = true;
        $jsondata["data"]           = $jdata;
        $jsondata["ret"]            = "1";
        $jsondata["msg"]            = "Sukses.";
        echo json_encode($jsondata);

    } else {
        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-2";
        $jsondata["msg"]            = "Mata pelajaran yang anda ajar tidak ditemukan untuk kelas $v_kelas semester $v_semester tahun ajaran $v_tahun_pelajaran.";
        echo json_encode($jsondata);
    }
} catch (mysqli_sql_exception $e) {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal memuat data, silakan coba beberapa saat lagi.";
    error_log($e->getMessage()); // detail error tidak dikirim ke browser
    echo json_encode($jsondata);
}

?>


