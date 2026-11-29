<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

// Function untuk kategorikan error message
function getErrorCategory($errorCode, $errorMsg) 
{
    switch($errorCode) 
    {
        case 1054:
            return "Database error: Field tidak ditemukan.";
        case 1305:
            return "Database error: Procedure tidak ditemukan.";
        default:
            error_log($errorMsg); // detail hanya di log server
            return "Gagal memproses data, silakan coba beberapa saat lagi.";
    }
}

$v_tahun_pelajaran  = ($_POST['tahunPelajaran'] ?? '');
$v_semester         = ($_POST['semester'] ?? '');
$v_no_urut          = ($_POST['noUrut'] ?? '');

$query      = "DELETE FROM tb_jadwal_penilaian WHERE TAHUN_PELAJARAN = ? AND SEMESTER = ? AND NO_URUT = ? "; $query_params = [$v_tahun_pelajaran, $v_semester, $v_no_urut];
$jsondata   = [];

try 
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db_ext = db_query($db_connect, $query, $query_params);

    $jsondata["isSuccessful"] = true;
    $jsondata["ret"] = "1";
    $jsondata["msg"] = "Berhasil hapus data.";
    echo json_encode($jsondata);

} 
catch (mysqli_sql_exception $e) 
{
    $jsondata["isSuccessful"] = false;
    $jsondata["ret"] = "-1";
    $jsondata["msg"] = getErrorCategory($e->getCode(), $e->getMessage());
    echo json_encode($jsondata);
}

exit();

?>


