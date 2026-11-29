<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');

$v_tahun_pelajaran  = ($_POST['tahunAjaran'] ?? '');
$v_semester         = ($_POST['semester'] ?? '');

if($session_st_admin == "Y")
{
    $v_filter           = " AND A.TAHUN_PELAJARAN = ? AND B.SEMESTER = ? "; $v_filter_params = [$v_tahun_pelajaran, $v_semester];
}
else
{
    $v_filter           = " AND A.NIP = ? AND A.TAHUN_PELAJARAN = ? AND B.SEMESTER = ? "; $v_filter_params = [$session_user_id, $v_tahun_pelajaran, $v_semester];
}

$query_detil        = "SELECT DISTINCT A.KELAS FROM tb_guru_mapel A, tb_mapel B WHERE A.ID_MAPEL_SEMESTER = B.ID_MAPEL_SEMESTER $v_filter ORDER BY A.KELAS ASC"; $query_detil_params = [...$v_filter_params]; 

try {
    $db_ext = db_query($db_connect, $query_detil, $query_detil_params);

    if (mysqli_num_rows($db_ext) > 0) {
        while ($data = mysqli_fetch_array($db_ext)) {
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
        $jsondata["msg"]            = "Anda tidak memiliki kelas yang diajar pada tahun ajaran $v_tahun_pelajaran semester $v_semester.";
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


