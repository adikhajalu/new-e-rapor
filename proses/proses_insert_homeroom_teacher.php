<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nip              = (string) ($_POST['nip'] ?? '');
$v_kelas            = (string) ($_POST['kelas'] ?? '');
require_kelas_format($v_kelas);
$v_tahun_pelajaran  = (string) ($_POST['tahunAjaran'] ?? '');
$v_keterangan       = (string) ($_POST['keterangan'] ?? '');

try 
{
    $query          = "INSERT INTO tb_wali_kelas (NIP, KELAS, TAHUN_PELAJARAN, KETERANGAN, TGL_REKAM, PETUGAS_REKAM) 
                       VALUES (?, ?, ?, ?, NOW(), ?)"; $query_params = [$v_nip, $v_kelas, $v_tahun_pelajaran, $v_keterangan, $session_user_id];
    $db_ext         = db_query($db_connect, $query, $query_params);

    if($db_ext == true)
    {
        $jsondata["isSuccessful"]   = true;
        $jsondata["ret"]            = "1";
        $jsondata["msg"]            = "Berhasil simpan data.";
        echo json_encode($jsondata);
    } 
} 
catch (mysqli_sql_exception $e) 
{
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal menyimpan data, silakan coba beberapa saat lagi.";
    error_log($e->getMessage()); // detail error tidak dikirim ke browser
    if ($e->getCode() == 1062) 
    {
        $jsondata["msg"] = "Data Wali Kelas pada Kelas dan Tahun Ajaran tersebut sudah ada, silakan cek kembali data yang akan disimpan.";
    }
    echo json_encode($jsondata);
    exit();
}



?>

