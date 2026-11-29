<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nis              = ($_POST['nis'] ?? '');
$v_kelas            = ($_POST['kelas'] ?? '');
$v_tahun_pelajaran  = ($_POST['tahunAjaran'] ?? '');

$v_filter          = " AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? "; $v_filter_params = [$v_nis, $v_kelas, $v_tahun_pelajaran]; // AND SEMESTER = '$v_semester'

$query_detil       = "SELECT DISTINCT B.NIS, B.NAMA_SISWA, B.ALAMAT, B.KELAS, B.TAHUN_PELAJARAN, B.KETERANGAN FROM tb_siswa B WHERE 1=1 $v_filter"; $query_detil_params = [...$v_filter_params]; 

try {
    $db_ext            = db_query($db_connect, $query_detil, $query_detil_params);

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
        $jsondata["msg"]            = "Data siswa tidak ditemukan.";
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


