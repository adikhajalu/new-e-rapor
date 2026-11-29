<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KESISWAAN');

$query_count    = "SELECT COUNT(1) CNT_ROW FROM tb_penilaian_exr_temp A 
                    WHERE 1=1 AND PETUGAS_REKAM = ? AND STATUS_VALID = 'T' "; $query_count_params = [$session_user_id];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_invalid= $data_count['CNT_ROW'];

if($v_total_invalid > 0){
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Pastikan semua Status Valid pada data siswa sudah tercentang.";
    echo json_encode($jsondata);
    exit();
}
else 
{

    
    $query_count    = "SELECT COUNT(1) CNT_ROW FROM `tb_penilaian_exr_temp` A WHERE 1=1 AND PETUGAS_REKAM = ?
                        AND EXISTS(SELECT NULL FROM `tb_penilaian_exr` B WHERE B.ID_EKSTRAKURIKULER = A.ID_EKSTRAKURIKULER AND B.NIS = A.NIS AND B.KELAS = A.KELAS AND B.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND B.SEMESTER = A.SEMESTER)"; $query_count_params = [$session_user_id];
    $db_ext         = db_query($db_connect, $query_count, $query_count_params);
    $data_count     = mysqli_fetch_array($db_ext);
    $v_total_invalid= $data_count['CNT_ROW'];

    if($v_total_invalid > 0){
        $query  = "SELECT * FROM `tb_penilaian_exr` A WHERE 1=1
                            AND EXISTS(SELECT NULL FROM `tb_penilaian_exr_temp` B WHERE B.PETUGAS_REKAM = ? AND B.ID_EKSTRAKURIKULER = A.ID_EKSTRAKURIKULER AND B.NIS = A.NIS AND B.KELAS = A.KELAS AND B.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND B.SEMESTER = A.SEMESTER)"; $query_params = [$session_user_id];
        $db_ext = db_query($db_connect, $query, $query_params);

        if(mysqli_num_rows($db_ext) > 0){
            while ($data = mysqli_fetch_array($db_ext)) 
            {
                $db_upd   = db_query($db_connect, "UPDATE tb_penilaian_exr_temp SET STATUS_VALID = 'T', KETERANGAN = 'Data siswa sudah pernah direkam sebelumnya.' 
                                                        WHERE 1=1 AND ID_EKSTRAKURIKULER = ? AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? AND PETUGAS_REKAM = ?", [$data['ID_EKSTRAKURIKULER'], $data['NIS'], $data['KELAS'], $data['TAHUN_PELAJARAN'], $data['SEMESTER'], $session_user_id]);
            }
        }

        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Terdapat Perekaman data oleh user lain yang membuat data upload menjadi tidak valid. Silakan lakukan review ulang.";
        echo json_encode($jsondata);
        exit();
    }

    $query          = "INSERT INTO tb_penilaian_exr (ID_EKSTRAKURIKULER, NIS, KELAS, TAHUN_PELAJARAN, SEMESTER, NILAI_AKHIR, TGL_REKAM, PETUGAS_REKAM) 
                       SELECT ID_EKSTRAKURIKULER, NIS, KELAS, TAHUN_PELAJARAN, SEMESTER, NILAI_AKHIR, NOW(), PETUGAS_REKAM FROM tb_penilaian_exr_temp A 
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

