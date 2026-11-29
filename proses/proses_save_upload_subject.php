<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$query_count    = "SELECT COUNT(1) CNT_ROW FROM tb_mapel_temp A 
                    WHERE 1=1 AND PETUGAS_REKAM = ? AND STATUS_VALID = 'T' "; $query_count_params = [$session_user_id];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_invalid= $data_count['CNT_ROW'];

if($v_total_invalid > 0){
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Pastikan semua Status Valid pada data Mata Pelajaran sudah tercentang.";
    echo json_encode($jsondata);
    exit();
}
else 
{

    
    $query_count    = "SELECT COUNT(1) CNT_ROW FROM `tb_mapel_temp` A WHERE 1=1 AND PETUGAS_REKAM = ?
                        AND EXISTS(SELECT NULL FROM `tb_mapel` B WHERE B.NAMA_MAPEL=A.NAMA_MAPEL AND B.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN)"; $query_count_params = [$session_user_id]; // AND B.SEMESTER = A.SEMESTER
    $db_ext         = db_query($db_connect, $query_count, $query_count_params);
    $data_count     = mysqli_fetch_array($db_ext);
    $v_total_invalid= $data_count['CNT_ROW'];

    if($v_total_invalid > 0){
        $query  = "SELECT * FROM `tb_mapel` A WHERE 1=1
                            AND EXISTS(SELECT NULL FROM `tb_mapel_temp` B WHERE B.PETUGAS_REKAM = ? AND B.NAMA_MAPEL=A.NAMA_MAPEL AND B.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN)"; $query_params = [$session_user_id]; // AND B.SEMESTER = A.SEMESTER
        $db_ext = db_query($db_connect, $query, $query_params);

        if(mysqli_num_rows($db_ext) > 0){
            while ($data = mysqli_fetch_array($db_ext)) 
            {
                $db_upd   = db_query($db_connect, "UPDATE tb_mapel_temp A SET STATUS_VALID = 'T', KETERANGAN = 'Data Mata Pelajaran sudah pernah direkam sebelumnya.' 
                                                        WHERE 1=1 AND NAMA_MAPEL = ? AND TAHUN_PELAJARAN = ? AND PETUGAS_REKAM = ?", [$data['NAMA_MAPEL'], $data['TAHUN_PELAJARAN'], $session_user_id]);
            }
        }

        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Terdapat Perekaman data oleh user lain yang membuat data upload menjadi tidak valid. Silakan lakukan review ulang.";
        echo json_encode($jsondata);
        exit();
    }

    // Semua mapel disimpan dalam satu transaksi: gagal satu, batal semua.
    try {
        mysqli_begin_transaction($db_connect);

        $rows_temp = db_fetch_all(
            $db_connect,
            "SELECT NAMA_MAPEL, TAHUN_PELAJARAN, SEMESTER, TGL_REKAM, PETUGAS_REKAM, ID_KATEGORI_MAPEL, ID_SUB_KATEGORI_MAPEL
               FROM tb_mapel_temp
              WHERE PETUGAS_REKAM = ?",
            [$session_user_id],
            MYSQLI_ASSOC
        );

        // FOR UPDATE mengunci baris agar dua upload bersamaan tidak menghasilkan ID_MAPEL yang sama.
        $row_max  = db_fetch_one($db_connect, "SELECT MAX(ID_MAPEL) AS MAX_ID FROM tb_mapel WHERE ID_MAPEL LIKE 'MP%' FOR UPDATE", [], MYSQLI_ASSOC);
        $last_num = !empty($row_max['MAX_ID']) ? intval(substr($row_max['MAX_ID'], 2)) : 0;

        foreach ($rows_temp as $row) {
            $last_num++;
            $v_id_mapel             = 'MP' . str_pad($last_num, 7, '0', STR_PAD_LEFT);
            $v_id_mapel_smst_ganjil = $v_id_mapel . '.1';
            $v_id_mapel_smst_genap  = $v_id_mapel . '.2';

            $v_nama_mapel            = (string) $row['NAMA_MAPEL'];
            $v_tahun_pelajaran       = (string) $row['TAHUN_PELAJARAN'];
            $v_id_kategori_mapel     = (string) $row['ID_KATEGORI_MAPEL'];
            $v_id_sub_kategori_mapel = empty($row['ID_SUB_KATEGORI_MAPEL']) ? null : (string) $row['ID_SUB_KATEGORI_MAPEL'];

            db_exec(
                $db_connect,
                "INSERT INTO tb_mapel (ID_MAPEL, ID_MAPEL_SEMESTER , NAMA_MAPEL, TAHUN_PELAJARAN, SEMESTER, TGL_REKAM, PETUGAS_REKAM, ID_KATEGORI_MAPEL, ID_SUB_KATEGORI_MAPEL)
                 VALUES (?, ?, ?, ?, 'Gasal', NOW(), ?, ?, ?),
                        (?, ?, ?, ?, 'Genap', NOW(), ?, ?, ?)",
                [$v_id_mapel, $v_id_mapel_smst_ganjil, $v_nama_mapel, $v_tahun_pelajaran, $session_user_id, $v_id_kategori_mapel, $v_id_sub_kategori_mapel,
                 $v_id_mapel, $v_id_mapel_smst_genap, $v_nama_mapel, $v_tahun_pelajaran, $session_user_id, $v_id_kategori_mapel, $v_id_sub_kategori_mapel]
            );
        }

        mysqli_commit($db_connect);

        $jsondata["isSuccessful"]   = true;
        $jsondata["ret"]            = "1";
        $jsondata["msg"]            = "Berhasil simpan data.";
        echo json_encode($jsondata);
    } catch (Throwable $e) {
        mysqli_rollback($db_connect);
        error_log($e->getMessage());

        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Gagal simpan data, silakan coba beberapa saat lagi.";
        echo json_encode($jsondata);
        exit();
    }
}



?>

