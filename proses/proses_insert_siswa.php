<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nis              = (string) trim(($_POST['nis'] ?? ''));
$v_nama_siswa       = (string) trim(($_POST['namaSiswa'] ?? ''));
$v_alamat           = (string) trim(($_POST['alamat'] ?? ''));
$v_kelas            = (string) trim(($_POST['kelas'] ?? ''));
require_kelas_format($v_kelas);
$v_tahun_pelajaran  = (string) trim(($_POST['tahunAjaran'] ?? ''));
$v_keterangan       = (string) trim(($_POST['keterangan'] ?? ''));

$query_count    = "SELECT COUNT(1) CNT_ROW FROM tb_wali_kelas WHERE 1=1 AND KELAS = ? AND TAHUN_PELAJARAN = ?"; $query_count_params = [$v_kelas, $v_tahun_pelajaran];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_data   = $data_count['CNT_ROW'];

if($v_total_data <= 0){
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Data Wali Kelas untuk Kelas dan Tahun Ajaran tersebut belum ada, pastikan data wali kelas sudah direkam sebelum menambahkan data siswa.";
    echo json_encode($jsondata);
    exit();
}

try 
{
    $query          = "INSERT INTO tb_siswa (NIS, NAMA_SISWA, ALAMAT, KELAS, TAHUN_PELAJARAN, SEMESTER, KETERANGAN, TGL_REKAM, PETUGAS_REKAM) 
                       VALUES (?, ?, ?, UPPER(?), ?, 'Gasal', ?, NOW(), ?),
                       (?, ?, ?, UPPER(?), ?, 'Genap', ?, NOW(), ?) "; $query_params = [$v_nis, $v_nama_siswa, $v_alamat, $v_kelas, $v_tahun_pelajaran, $v_keterangan, $session_user_id, $v_nis, $v_nama_siswa, $v_alamat, $v_kelas, $v_tahun_pelajaran, $v_keterangan, $session_user_id];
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
        $jsondata["msg"] = "Data siswa dengan NIS, Kelas, dan Tahun Ajaran tersebut sudah ada, silakan cek kembali data yang akan disimpan.";
    }
    echo json_encode($jsondata);
    exit();
}



?>

