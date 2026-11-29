<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$query_count    = "SELECT COUNT(1) CNT_ROW FROM tb_siswa_temp A 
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

    
    $query_count    = "SELECT COUNT(1) CNT_ROW FROM `tb_siswa_temp` A WHERE 1=1 AND PETUGAS_REKAM = ?
                        AND EXISTS(SELECT NULL FROM `tb_siswa` B WHERE B.NIS=A.NIS AND B.KELAS = A.KELAS AND B.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN)"; $query_count_params = [$session_user_id]; // AND B.SEMESTER = A.SEMESTER
    $db_ext         = db_query($db_connect, $query_count, $query_count_params);
    $data_count     = mysqli_fetch_array($db_ext);
    $v_total_invalid= $data_count['CNT_ROW'];
    
    if($v_total_invalid > 0){
        $query  = "SELECT * FROM `tb_siswa` A WHERE 1=1
                            AND EXISTS(SELECT NULL FROM `tb_siswa_temp` B WHERE B.PETUGAS_REKAM = ? AND B.NIS=A.NIS AND B.KELAS = A.KELAS AND B.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN)"; $query_params = [$session_user_id]; // AND B.SEMESTER = A.SEMESTER
        $db_ext = db_query($db_connect, $query, $query_params);

        if(mysqli_num_rows($db_ext) > 0){
            while ($data = mysqli_fetch_array($db_ext)) 
            {
                $db_upd         = db_query($db_connect, "UPDATE tb_siswa_temp SET STATUS_VALID = 'T', KETERANGAN = 'Data siswa sudah pernah direkam sebelumnya.'
                                                        WHERE 1=1 AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND PETUGAS_REKAM = ?",
                                                   [$data['NIS'], $data['KELAS'], $data['TAHUN_PELAJARAN'], $session_user_id]);
            }
        }

        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Terdapat Perekaman data oleh user lain yang membuat data upload menjadi tidak valid. Silakan lakukan review ulang.";
        echo json_encode($jsondata);
        exit();
    }
    
    try 
    {
        $query          = "INSERT INTO tb_siswa (NIS, NAMA_SISWA, ALAMAT, KELAS, TAHUN_PELAJARAN, SEMESTER, TGL_REKAM, PETUGAS_REKAM) 
                        SELECT NIS, NAMA_SISWA, ALAMAT, KELAS, TAHUN_PELAJARAN, 'Gasal' SEMESTER, TGL_REKAM, PETUGAS_REKAM FROM tb_siswa_temp A 
                        WHERE 1=1 AND PETUGAS_REKAM = ?
                        UNION ALL
                        SELECT NIS, NAMA_SISWA, ALAMAT, KELAS, TAHUN_PELAJARAN, 'Genap' SEMESTER, TGL_REKAM, PETUGAS_REKAM FROM tb_siswa_temp A 
                        WHERE 1=1 AND PETUGAS_REKAM = ? "; $query_params = [$session_user_id, $session_user_id];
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
        echo json_encode($jsondata);
        exit();
    }
}


?>

