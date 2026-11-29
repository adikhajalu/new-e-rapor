<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_mitra_du_di          = ($_POST['mitraDuDi'] ?? '');
$v_nis                  = ($_POST['nis'] ?? '');
$v_kelas                = ($_POST['kelas'] ?? '');
$v_tahun_pelajaran      = ($_POST['tahunAjaran'] ?? '');
$v_semester             = ($_POST['semester'] ?? '');

$v_filter          = " AND MITRA_DU_DI = ? AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ?"; $v_filter_params = [$v_mitra_du_di, $v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester];

$query_detil       = "SELECT B.*,
                        (SELECT X.NAMA_SISWA FROM tb_siswa X WHERE X.NIS = B.NIS AND X.KELAS = B.KELAS AND X.TAHUN_PELAJARAN = B.TAHUN_PELAJARAN AND X.SEMESTER = B.SEMESTER) NAMA_SISWA
                    FROM tb_pkl B WHERE 1=1 $v_filter "; $query_detil_params = [...$v_filter_params]; 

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
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal memuat data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
}


?>


