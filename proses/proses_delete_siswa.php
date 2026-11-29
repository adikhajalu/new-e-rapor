<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nis              = ($_POST['nis'] ?? '');
$v_kelas            = ($_POST['kelas'] ?? '');
$v_tahunAjaran   = ($_POST['tahunAjaran'] ?? '');
$query              = "DELETE FROM tb_siswa WHERE NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? "; $query_params = [$v_nis, $v_kelas, $v_tahunAjaran]; //AND SEMESTER = '$v_semester'
try{
    $db_ext             = db_query($db_connect, $query, $query_params);
    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Berhasil hapus data.";
    echo json_encode($jsondata);
    exit();
} catch (mysqli_sql_exception $e) {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    if ($e->getCode() == 1451) {
        $jsondata["msg"] = "Gagal hapus, data tidak dapat dihapus karena siswa ini sudah memiliki data penilaian.";
    } else {
        $jsondata["msg"]        = "Gagal hapus data, silakan coba beberapa saat lagi.";
        error_log($e->getMessage()); // detail error tidak dikirim ke browser
    }
    echo json_encode($jsondata);
    exit();
}

?>
