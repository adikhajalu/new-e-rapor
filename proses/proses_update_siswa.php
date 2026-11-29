<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nis                  = mysqli_real_escape_string($db_connect, ($_POST['nis'] ?? ''));
$v_nama_siswa           = (string) ($_POST['namaSiswa'] ?? '');
$v_alamat               = (string) ($_POST['alamat'] ?? '');
$v_kelas                = (string) ($_POST['kelas'] ?? '');
require_kelas_format($v_kelas);
$v_tahun_pelajaran      = (string) ($_POST['tahunAjaran'] ?? '');
$v_keterangan           = (string) ($_POST['keterangan'] ?? '');
$v_nis_old              = (string) ($_POST['nisOld'] ?? '');
$v_kelas_old            = (string) ($_POST['kelasOld'] ?? '');
$v_tahun_pelajaran_old  = (string) ($_POST['tahunAjaranOld'] ?? '');
$v_filter_old           = " AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? "; $v_filter_old_params = [$v_nis_old, $v_kelas_old, $v_tahun_pelajaran_old]; // AND SEMESTER = '$v_semester_old'

if($v_kelas_old <> $v_kelas || $v_tahun_pelajaran_old <> $v_tahun_pelajaran) {
    $query_cek  = "SELECT * FROM tb_penilaian WHERE 1=1 $v_filter_old "; $query_cek_params = [...$v_filter_old_params];
    $row        = mysqli_num_rows(db_query($db_connect, $query_cek, $query_cek_params));

    if($row > 0){
        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Sudah ada penilaian pada data siswa tersebut sehingga data kelas dan tahun ajaran tidak dapat diubah.";
        echo json_encode($jsondata);
        exit();
    }

    $query_count_wali   = "SELECT COUNT(1) CNT_ROW FROM tb_wali_kelas A WHERE 1=1 AND kelas = ? AND tahun_pelajaran = ?"; $query_count_wali_params = [$v_kelas, $v_tahun_pelajaran];
    $row                = mysqli_num_rows(db_query($db_connect, $query_count_wali, $query_count_wali_params));
    if($row > 0){
        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Tidak ada Wali Kelas pada kelas dan tahun pelajaran yang diisi.";
        echo json_encode($jsondata);
        exit();
    }
}

$query          = "UPDATE tb_siswa SET NAMA_SISWA = TRIM(?), KELAS = UPPER(?), TAHUN_PELAJARAN = ?, KETERANGAN = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ?, ALAMAT = TRIM(?) 
                    WHERE 1=1 $v_filter_old "; $query_params = [$v_nama_siswa, $v_kelas, $v_tahun_pelajaran, $v_keterangan, $session_user_id, $v_alamat, ...$v_filter_old_params];
try{
    $db_ext         = db_query($db_connect, $query, $query_params);

    if($db_ext == true)
    {
        $jsondata["isSuccessful"]   = true;
        $jsondata["ret"]            = "1";
        $jsondata["msg"]            = "Berhasil ubah data.";
        echo json_encode($jsondata);

    } else {
        $jsondata["isSuccessful"]   = false;
        $jsondata["ret"]            = "-1";
        $jsondata["msg"]            = "Gagal ubah data, silakan coba beberapa saat lagi.";
        echo json_encode($jsondata);
        exit();
    }
} catch (mysqli_sql_exception $e) {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    if ($e->getCode() == 1062) {
        $jsondata["msg"] = "Sudah terdapat data siswa dengan data yang sama, silakan cek kembali.";
    } else {
        $jsondata["msg"]        = "Gagal ubah data, silakan coba beberapa saat lagi.";
        error_log($e->getMessage()); // detail error tidak dikirim ke browser
    }
    echo json_encode($jsondata);
    exit();
}


?>

