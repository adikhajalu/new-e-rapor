<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$query_count    = "SELECT COUNT(1) CNT_ROW FROM tb_wali_kelas_temp A 
                    WHERE 1=1 AND PETUGAS_REKAM = ? AND STATUS_VALID = 'T' "; $query_count_params = [$session_user_id];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_invalid= $data_count['CNT_ROW'];

if($v_total_invalid > 0){
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Pastikan semua Status Valid pada data Guru Wali Kelas sudah tercentang.";
    echo json_encode($jsondata);
    exit();
}
else 
{

    
    $query_count    = "SELECT COUNT(1) CNT_ROW FROM `tb_wali_kelas_temp` A WHERE 1=1 AND PETUGAS_REKAM = ?
                        AND EXISTS(SELECT NULL FROM `tb_wali_kelas` B WHERE B.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND B.NIP = A.NIP AND B.KELAS = A.KELAS)"; $query_count_params = [$session_user_id];
    $db_ext         = db_query($db_connect, $query_count, $query_count_params);
    $data_count     = mysqli_fetch_array($db_ext);
    $v_total_invalid= $data_count['CNT_ROW'];

    if($v_total_invalid > 0){
        $query  = "SELECT * FROM `tb_wali_kelas` A WHERE 1=1
                            AND EXISTS(SELECT NULL FROM `tb_wali_kelas_temp` B WHERE B.PETUGAS_REKAM = ? AND B.NIP = A.NIP AND B.KELAS = A.KELAS AND B.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND B.PETUGAS_REKAM = ?)"; $query_params = [$session_user_id, $session_user_id];
        $db_ext = db_query($db_connect, $query, $query_params);

        if(mysqli_num_rows($db_ext) > 0){
            while ($data = mysqli_fetch_array($db_ext)) 
            {
                $db_upd   = db_query($db_connect, "UPDATE tb_wali_kelas_temp SET STATUS_VALID = 'T', KETERANGAN = 'Data Wali Kelas sudah pernah direkam sebelumnya.' 
                                                        WHERE 1=1 AND NIP = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND PETUGAS_REKAM = ?", [$data['NIP'], $data['KELAS'], $data['TAHUN_PELAJARAN'], $session_user_id]);
            }
        }

        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Terdapat Perekaman data oleh user lain yang membuat data upload menjadi tidak valid. Silakan lakukan review ulang.";
        echo json_encode($jsondata);
        exit();
    }

    $query          = "INSERT INTO tb_wali_kelas (NIP, KELAS, TAHUN_PELAJARAN, TGL_REKAM, PETUGAS_REKAM) 
                       SELECT NIP, KELAS, TAHUN_PELAJARAN, NOW(), PETUGAS_REKAM FROM tb_wali_kelas_temp A 
                       WHERE 1=1 AND PETUGAS_REKAM = ? "; $query_params = [$session_user_id];
    $db_ext         = db_query($db_connect, $query, $query_params);

    if($db_ext == true)
    {
        $jsondata["isSuccessful"]   = true;
        $jsondata["ret"]            = "1";
        $jsondata["msg"]            = "Berhasil simpan data.";
        echo json_encode($jsondata);

    } else {
        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Gagal simpan data, silakan coba beberapa saat lagi.";
        echo json_encode($jsondata);
        exit();
    }
}



?>

