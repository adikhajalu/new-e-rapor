<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_id_ekstrakurikuler   = ($_POST['idEkstrakurikuler'] ?? '');
$v_tahun_pelajaran      = ($_POST['tahunAjaran'] ?? '');
$query                  = "DELETE FROM tb_ekstrakurikuler WHERE ID_EKSTRAKURIKULER = ? AND TAHUN_PELAJARAN = ? "; $query_params = [$v_id_ekstrakurikuler, $v_tahun_pelajaran];// AND SEMESTER = '$v_semester'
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
