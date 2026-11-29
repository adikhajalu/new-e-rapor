<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_id_extrakurikuler    = (string) trim(($_POST['idExtrakurikuler'] ?? ''));
$v_nama_extrakurikuler  = (string) trim(($_POST['namaExtrakurikuler'] ?? ''));
$v_tahun_pelajaran      = (string) trim(($_POST['tahunAjaran'] ?? ''));

$v_filter       = " AND NAMA_EKSTRAKURIKULER = ? AND TAHUN_PELAJARAN = ? "; $v_filter_params = [$v_id_extrakurikuler, $v_tahun_pelajaran]; // AND SEMESTER = '$v_semester'
$query_count    = "SELECT COUNT(1) CNT_ROW FROM tb_ekstrakurikuler A 
                    WHERE 1=1 $v_filter"; $query_count_params = [...$v_filter_params];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_exist  = $data_count['CNT_ROW'];

if($v_total_exist > 0){
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Data Extrakurikuler dengan Tahun Ajaran tersebut sudah ada, silakan cek kembali data yang akan disimpan.";
    echo json_encode($jsondata);
    exit();
}
else 
{
    try 
    {
        if($v_id_extrakurikuler != ""){
            $query  = "UPDATE tb_ekstrakurikuler SET NAMA_EKSTRAKURIKULER = ?, TAHUN_PELAJARAN = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ? 
                    WHERE ID_EKSTRAKURIKULER = ? "; $query_params = [$v_nama_extrakurikuler, $v_tahun_pelajaran, $session_user_id, $v_id_extrakurikuler];
            $db_ext = db_query($db_connect, $query, $query_params);
        } else {
            $query_max  = "SELECT MAX(ID_EKSTRAKURIKULER) AS MAX_ID FROM tb_ekstrakurikuler WHERE ID_EKSTRAKURIKULER LIKE 'EXR%'"; $query_max_params = [];
            $result_max = db_query($db_connect, $query_max, $query_max_params);
            $row_max    = mysqli_fetch_assoc($result_max);

            if ($row_max['MAX_ID']) {
                $last_num = intval(substr($row_max['MAX_ID'], 3));
                $next_num = $last_num + 1;
            } else {
                $next_num = 1;
            }
            $v_id_extrakurikuler        = 'EXR' . str_pad($next_num, 7, '0', STR_PAD_LEFT);
            $v_id_extrakurikuler_ganjil = $v_id_extrakurikuler . '.1';
            $v_id_extrakurikuler_genap  = $v_id_extrakurikuler . '.2';

            $query  = "INSERT INTO tb_ekstrakurikuler (ID_EKSTRAKURIKULER, ID_EKSTRAKURIKULER_SEMESTER, NAMA_EKSTRAKURIKULER, TAHUN_PELAJARAN, SEMESTER, TGL_REKAM, PETUGAS_REKAM) 
                            VALUES (?, ?, ?,?,'Gasal',NOW(),?),
                                    (?, ?, ?,?,'Genap',NOW(),?) "; $query_params = [$v_id_extrakurikuler, $v_id_extrakurikuler_ganjil, $v_nama_extrakurikuler, $v_tahun_pelajaran, $session_user_id, $v_id_extrakurikuler, $v_id_extrakurikuler_genap, $v_nama_extrakurikuler, $v_tahun_pelajaran, $session_user_id];
            $db_ext = db_query($db_connect, $query, $query_params);
        }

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
            $jsondata["msg"] = "Data Ekstrakurikuler dengan Tahun Ajaran tersebut sudah ada, silakan cek kembali data yang akan disimpan.";
        }
        echo json_encode($jsondata);
        exit();
    }

}


?>

