<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nip              = ($_POST['nip'] ?? '');

$v_filter          = " AND NIP = ? "; $v_filter_params = [$v_nip];

$query_detil       = "SELECT B.NIP, B.NAMA, B.POSISI_JABATAN, B.STATUS_KEPALA_SEKOLAH, B.STATUS_GURU, B.STATUS_KESISWAAN, B.STATUS_KURIKULUM, B.STATUS_AKTIF, B.STATUS_ADMIN, B.TGL_REKAM, B.PETUGAS_REKAM, B.TGL_UBAH, B.PETUGAS_UBAH, B.KETERANGAN FROM tb_user B WHERE 1=1 $v_filter"; $query_detil_params = [...$v_filter_params]; 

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
    $jsondata["msg"]            = "Gagal menyimpan data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
}


?>


