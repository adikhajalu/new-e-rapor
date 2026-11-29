<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$query_count    = "SELECT COUNT(1) CNT_ROW FROM tb_guru_mapel_temp A 
                    WHERE 1=1 AND PETUGAS_REKAM = ? AND STATUS_VALID = 'T' "; $query_count_params = [$session_user_id];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_invalid= $data_count['CNT_ROW'];

if($v_total_invalid > 0){
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Pastikan semua Status Valid pada data Guru Mata Pelajaran sudah tercentang.";
    echo json_encode($jsondata);
    exit();
}
else 
{

    
    $query_count    = "SELECT COUNT(1) CNT_ROW FROM `tb_guru_mapel_temp` A WHERE 1=1 AND PETUGAS_REKAM = ?
                        AND EXISTS(SELECT NULL FROM `tb_guru_mapel` B WHERE B.ID_MAPEL_SEMESTER = A.ID_MAPEL_SEMESTER AND B.KELAS = A.KELAS)"; $query_count_params = [$session_user_id];
    $db_ext         = db_query($db_connect, $query_count, $query_count_params);
    $data_count     = mysqli_fetch_array($db_ext);
    $v_total_invalid= $data_count['CNT_ROW'];

    if($v_total_invalid > 0){
        $query  = "SELECT * FROM `tb_guru_mapel` A WHERE 1=1
                            AND EXISTS(SELECT NULL FROM `tb_guru_mapel_temp` B WHERE B.PETUGAS_REKAM = ? AND B.ID_MAPEL_SEMESTER = A.ID_MAPEL_SEMESTER AND B.KELAS = A.KELAS)"; $query_params = [$session_user_id];
        $db_ext = db_query($db_connect, $query, $query_params);

        if(mysqli_num_rows($db_ext) > 0){
            while ($data = mysqli_fetch_array($db_ext)) 
            {
                $db_upd   = db_query($db_connect, "UPDATE tb_guru_mapel_temp SET STATUS_VALID = 'T', KETERANGAN = 'Data guru mata pelajaran sudah pernah direkam sebelumnya.' 
                                                        WHERE 1=1 AND ID_MAPEL_SEMESTER = ? AND KELAS = ? AND PETUGAS_REKAM = ?", [$data['ID_MAPEL_SEMESTER'], $data['KELAS'], $session_user_id]);
            }
        }

        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Terdapat Perekaman data oleh user lain yang membuat data upload menjadi tidak valid. Silakan lakukan review ulang.";
        echo json_encode($jsondata);
        exit();
    }

    $query          = "INSERT INTO tb_guru_mapel (NIP, ID_MAPEL, ID_MAPEL_SEMESTER, KELAS, TAHUN_PELAJARAN, TGL_REKAM, PETUGAS_REKAM) 
                       SELECT NIP, ID_MAPEL, ID_MAPEL_SEMESTER, KELAS, TAHUN_PELAJARAN, NOW(), PETUGAS_REKAM FROM tb_guru_mapel_temp A 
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

