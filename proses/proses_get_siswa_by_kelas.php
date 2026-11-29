<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU', 'KESISWAAN', 'KURIKULUM');

$v_kelas            = ($_POST['kelas'] ?? '');
$v_tahun_pelajaran  = ($_POST['tahunAjaran'] ?? '');
$v_semester         = ($_POST['semester'] ?? '');

$v_filter          = " AND  KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? "; $v_filter_params = [$v_kelas, $v_tahun_pelajaran, $v_semester];

$query_detil       = "SELECT B.* FROM tb_siswa B WHERE 1=1 $v_filter"; $query_detil_params = [...$v_filter_params]; 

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
        $jsondata["msg"]            = "Tidak terdapat siswa untuk kelas $v_kelas pada semester $v_semester tahun ajaran $v_tahun_pelajaran.";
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


