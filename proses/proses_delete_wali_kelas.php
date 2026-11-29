<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');
    
$v_nip                  = ($_POST['nip'] ?? '');
$v_kelas                = ($_POST['kelas'] ?? '');
$v_tahunAjaran          = ($_POST['tahunAjaran'] ?? '');
$query                  = "DELETE FROM tb_wali_kelas WHERE NIP = ? AND KELAS = ? AND TAHUN_PELAJARAN = ?"; $query_params = [$v_nip, $v_kelas, $v_tahunAjaran];
$db_ext                 = db_query($db_connect, $query, $query_params);

if($db_ext == true)
{
    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Berhasil hapus data.";
    echo json_encode($jsondata);

} else {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal hapus data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
}


?>
