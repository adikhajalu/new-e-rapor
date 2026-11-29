<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KESISWAAN');

$v_nis                  = (string) ($_POST['nis'] ?? '');
$v_nama_siswa           = mysqli_real_escape_string($db_connect, ($_POST['namaSiswa'] ?? ''));
$v_kelas                = (string) ($_POST['kelas'] ?? '');
$v_tahun_pelajaran      = (string) ($_POST['tahunAjaran'] ?? '');
$v_semester             = (string) ($_POST['semester'] ?? '');
$v_id_ekstrakurikuler   = (string) ($_POST['idEkstrakurikuler'] ?? '');
$v_nilai_akhir          = (string) ($_POST['nilaiAkhir'] ?? '');

$query_count_jadwal = "SELECT COUNT(1) CNT_ROW FROM tb_jadwal_penilaian WHERE CURDATE() BETWEEN TGL_AWAL AND TGL_AKHIR AND TAHUN_PELAJARAN = ? AND SEMESTER = ?"; $query_count_jadwal_params = [$v_tahun_pelajaran, $v_semester];
$db_ext             = db_query($db_connect, $query_count_jadwal, $query_count_jadwal_params);
$data_count         = mysqli_fetch_array($db_ext);
$v_total_cek_jadwal = $data_count['CNT_ROW'];

if($v_total_cek_jadwal < 1){
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Jadwal Penilaian dengan Tahun Ajaran $v_tahun_pelajaran dan Semester $v_semester belum dimulai atau sudah ditutup.";
    echo json_encode($jsondata);
    exit();
}

try {
    $query_insert     = "INSERT INTO tb_penilaian_exr (NIS, KELAS, TAHUN_PELAJARAN, SEMESTER, ID_EKSTRAKURIKULER, NILAI_AKHIR, TGL_REKAM, PETUGAS_REKAM) 
                            VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)"; $query_insert_params = [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester, $v_id_ekstrakurikuler, $v_nilai_akhir, $session_user_id];
                            
    $db_insert        = db_query($db_connect, $query_insert, $query_insert_params);

    if($db_insert) {
        $jsondata["isSuccessful"]   = true;
        $jsondata["ret"]            = "1";
        $jsondata["msg"]            = "Data penilaian berhasil disimpan.";
        echo json_encode($jsondata);
    } 
} catch (mysqli_sql_exception $e) {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal menyimpan data penilaian, silakan coba beberapa saat lagi.";
    if ($e->getCode() == 1062) {
        $jsondata["msg"] = "Data sudah ada, silakan cek kembali data yang akan direkam.";
    }
    echo json_encode($jsondata);
    exit();
}