<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

// helper untuk mengkategorikan error berdasarkan kode
function getErrorCategory($errorCode, $errorMsg) {
    switch($errorCode) {
        case 1062: // duplicate entry
            return "Data sudah ada (duplikat).";
        case 1451:
            return "Data tidak bisa dihapus karena masih digunakan oleh data lain (foreign key).";
        case 1452:
            return "Referensi foreign key tidak valid.";
        case 1054:
            return "Kolom tidak ditemukan di database.";
        default:
            error_log($errorMsg); // detail hanya di log server
            return "Gagal memproses data, silakan coba beberapa saat lagi.";
    }
}

$v_id_mapel                 = (string) ($_POST['idMapel'] ?? '');
$v_nama_mapel               = (string) ($_POST['namaMapel'] ?? '');
$v_tahun_pelajaran          = (string) ($_POST['tahunAjaran'] ?? '');
$v_id_kategori_mapel        = (string) ($_POST['idKategoriMapel'] ?? '');
$v_id_sub_kategori_mapel    = (string) ($_POST['idSubKategoriMapel'] ?? '');
$v_id_sub_kategori_mapel    = empty($v_id_sub_kategori_mapel) ? null : $v_id_sub_kategori_mapel; // null -> NULL via prepared statement
$v_keterangan               = (string) ($_POST['keterangan'] ?? '');

$v_filter               = " AND ID_MAPEL = ? "; $v_filter_params = [$v_id_mapel];

$query          = "UPDATE tb_mapel SET  NAMA_MAPEL       = TRIM(?),
                                        TAHUN_PELAJARAN  = TRIM(?),
                                        ID_KATEGORI_MAPEL = TRIM(?),
                                        ID_SUB_KATEGORI_MAPEL = ?,
                                        KETERANGAN       = TRIM(?),
                                        TGL_UBAH        = NOW(),
                                        PETUGAS_UBAH    = ?
                    WHERE 1=1 $v_filter "; $query_params = [$v_nama_mapel, $v_tahun_pelajaran, $v_id_kategori_mapel, $v_id_sub_kategori_mapel, $v_keterangan, $session_user_id, ...$v_filter_params]; //SEMESTER         = TRIM('$v_semester'),

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db_ext = db_query($db_connect, $query, $query_params);

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Berhasil ubah data.";
    echo json_encode($jsondata);
} catch (mysqli_sql_exception $e) {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = getErrorCategory($e->getCode(), $e->getMessage());
    echo json_encode($jsondata);
    exit();
}


?>

