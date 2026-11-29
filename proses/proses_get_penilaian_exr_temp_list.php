<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KESISWAAN');

$v_status_valid     = ($_POST['statusValid'] ?? '');
$v_filter_st_valid  = ""; $v_filter_st_valid_params = [];

if(ISSET($v_status_valid) && $v_status_valid == "T")
{
    $v_filter_st_valid = " AND A.STATUS_VALID = 'T' "; $v_filter_st_valid_params = [];
}

$query_list     = "SELECT A.*, (SELECT B.NAMA_EKSTRAKURIKULER FROM tb_ekstrakurikuler B WHERE B.ID_EKSTRAKURIKULER = A.ID_EKSTRAKURIKULER AND B.SEMESTER = A.SEMESTER) NAMA_EKSTRAKURIKULER,
                        (SELECT X.NAMA_SISWA FROM tb_siswa X WHERE X.NIS = A.NIS AND X.KELAS = A.KELAS AND X.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND X.SEMESTER = A.SEMESTER) NAMA_SISWA FROM tb_penilaian_exr_temp A 
                    WHERE 1=1 AND PETUGAS_REKAM = ? $v_filter_st_valid
                    ORDER BY A.NIS, A.TAHUN_PELAJARAN DESC, A.SEMESTER, A.TGL_REKAM DESC"; $query_list_params = [$session_user_id, ...$v_filter_st_valid_params]; 
$db_ext         = db_query($db_connect, $query_list, $query_list_params);

// Ringkasan seluruh data upload petugas ini (tidak terpengaruh filter tampilan).
$ringkasan     = ringkasan_upload_temp($db_connect, 'tb_penilaian_exr_temp', $session_user_id);

if(mysqli_num_rows($db_ext) > 0){
    while ($data = mysqli_fetch_array($db_ext)) 
    {
        $jdata[] = $data;
    }

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["data"]           = $jdata;
    $jsondata["msg"]            = "Sukses.";
    $jsondata["ringkasan"]  = $ringkasan;
    echo json_encode($jsondata);

} else {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal memuat data, silakan coba beberapa saat lagi.";
    $jsondata["ringkasan"]  = $ringkasan;
    echo json_encode($jsondata);
}


?>


