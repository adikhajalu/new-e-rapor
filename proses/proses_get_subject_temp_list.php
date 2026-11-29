<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_status_valid     = ($_POST['statusValid'] ?? '');
$v_filter_st_valid  = ""; $v_filter_st_valid_params = [];

if(ISSET($v_status_valid) && $v_status_valid == "T")
{
    $v_filter_st_valid = " AND A.STATUS_VALID = 'T' "; $v_filter_st_valid_params = [];
}

$query_list     = "SELECT A.*,
                        (SELECT B.NAMA_KATEGORI_MAPEL FROM tb_kategori_mapel B WHERE B.ID_KATEGORI_MAPEL = A.ID_KATEGORI_MAPEL) NAMA_KATEGORI,
                        NVL((SELECT B.NAMA_SUB_KATEGORI_MAPEL FROM tb_sub_kategori_mapel B WHERE B.ID_SUB_KATEGORI_MAPEL = A.ID_SUB_KATEGORI_MAPEL),'-') NAMA_SUB_KATEGORI 
                        FROM tb_mapel_temp A 
                    WHERE 1=1 AND PETUGAS_REKAM = ? $v_filter_st_valid
                    ORDER BY A.ID_KATEGORI_MAPEL, A.NAMA_MAPEL, A.TAHUN_PELAJARAN DESC, A.TGL_REKAM DESC"; $query_list_params = [$session_user_id, ...$v_filter_st_valid_params];   // A.SEMESTER,
$db_ext         = db_query($db_connect, $query_list, $query_list_params);

// Ringkasan seluruh data upload petugas ini (tidak terpengaruh filter tampilan).
$ringkasan     = ringkasan_upload_temp($db_connect, 'tb_mapel_temp', $session_user_id);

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


