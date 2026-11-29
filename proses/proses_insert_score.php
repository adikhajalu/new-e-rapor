<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');

$v_nis              = (string) ($_POST['nis'] ?? '');
$v_kelas            = (string) ($_POST['kelas'] ?? '');
$v_tahun_pelajaran  = (string) ($_POST['tahunAjaran'] ?? '');
$v_semester         = (string) ($_POST['semester'] ?? '');
$v_id_semester      = strtoupper($v_semester) == 'GENAP' ? '.2' : '.1';
$v_id_mapel         = (string) ($_POST['idMapel'] ?? '');
$v_id_mapel_semester= $v_id_mapel.$v_id_semester;
$v_nip              = (string) ($_POST['nip'] ?? '');
$v_nilai_akhir      = (string) ($_POST['nilaiAkhir'] ?? '');
$v_cp_plus          = (string) ($_POST['cpPlus'] ?? '');
$v_cp_min           = (string) ($_POST['cpMin'] ?? '');

// Guru hanya boleh merekam nilai atas namanya sendiri; NIP harus pengampu mapel tsb di kelas itu (admin boleh memilih guru).
if (!is_admin() && $v_nip !== $session_user_id) {
    auth_deny_forbidden();
}
if (db_count($db_connect, "SELECT COUNT(1) FROM tb_guru_mapel WHERE NIP = ? AND ID_MAPEL_SEMESTER = ? AND KELAS = ? AND TAHUN_PELAJARAN = ?",
              [$v_nip, $v_id_mapel_semester, $v_kelas, $v_tahun_pelajaran]) < 1) {
    json_fail("Guru tersebut bukan pengampu mata pelajaran ini di kelas $v_kelas Tahun Ajaran $v_tahun_pelajaran.");
}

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

try 
{
    $query_insert     = "INSERT INTO tb_penilaian (NIS, KELAS, TAHUN_PELAJARAN, SEMESTER, ID_MAPEL, ID_MAPEL_SEMESTER, NIP_GURU, NILAI_AKHIR, CP_PLUS, CP_MIN, TGL_REKAM, PETUGAS_REKAM) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)"; $query_insert_params = [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester, $v_id_mapel, $v_id_mapel_semester, $v_nip, $v_nilai_akhir, $v_cp_plus, $v_cp_min, $session_user_id];
    $db_insert        = db_query($db_connect, $query_insert, $query_insert_params);
 
    if($db_insert) {
        $jsondata["isSuccessful"]   = true;
        $jsondata["ret"]            = "1";
        $jsondata["msg"]            = "Data penilaian berhasil disimpan.";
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
        $jsondata["msg"] = "Data penilaian siswa dengan NIS, Kelas, Mata Pelajaran dan Tahun Ajaran tersebut sudah ada, silakan cek kembali data yang akan disimpan.";
    }
    echo json_encode($jsondata);
    exit();
}