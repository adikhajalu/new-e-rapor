<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_nip              = (string) ($_POST['nip'] ?? '');
$v_kelas            = (string) ($_POST['kelas'] ?? '');
require_kelas_format($v_kelas);
$v_tahun_pelajaran  = (string) ($_POST['tahunAjaran'] ?? '');
$v_semester_ganjil  = (string) ($_POST['semesterGasal'] ?? '');
$v_semester_genap   = (string) ($_POST['semesterGenap'] ?? '');
$v_id_mapel         = (string) ($_POST['idMapel'] ?? '');

$rows = [];
if ($v_semester_ganjil == "Y") {
    $rows[] = $v_id_mapel . '.1';
}
if ($v_semester_genap == "Y") {
    $rows[] = $v_id_mapel . '.2';
}

if (count($rows) === 0) {
    echo json_encode(["isSuccessful" => false, "ret" => "-1", "msg" => "Pilih minimal satu semester."]);
    exit();
}

try
{
    // Satu statement multi-row agar tetap atomik.
    $placeholders = implode(', ', array_fill(0, count($rows), "(?, ?, ?, UPPER(?), UPPER(?), NOW(), ?)"));
    $params       = [];
    foreach ($rows as $v_id_mapel_semester) {
        array_push($params, $v_nip, $v_id_mapel, $v_id_mapel_semester, $v_kelas, $v_tahun_pelajaran, $session_user_id);
    }

    db_exec(
        $db_connect,
        "INSERT INTO tb_guru_mapel (NIP, ID_MAPEL, ID_MAPEL_SEMESTER, KELAS, TAHUN_PELAJARAN, TGL_REKAM, PETUGAS_REKAM) VALUES $placeholders",
        $params
    );

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Berhasil simpan data.";
    echo json_encode($jsondata);
}
catch (mysqli_sql_exception $e)
{
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal menyimpan data, silakan coba beberapa saat lagi.";
    if ($e->getCode() == 1062)
    {
        $jsondata["msg"] = "Data Guru dengan Kelas, Semester, Tahun Ajaran dan Mata Pelajaran tersebut sudah ada, silakan cek kembali data yang akan disimpan.";
    }
    echo json_encode($jsondata);
    exit();
}
