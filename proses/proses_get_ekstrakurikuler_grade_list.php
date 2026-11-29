<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU', 'KESISWAAN');

$v_search_type              = ($_POST['searchType'] ?? '');
$v_search_val               = (string) ($_POST['searchVal'] ?? '');
$v_search_kelas             = (string) ($_POST['searchKelas'] ?? '');
$v_search_semester          = (string) ($_POST['searchSemester'] ?? '');
$v_search_tahun_pelajaran   = (string) ($_POST['searchTahunAjaran'] ?? '');
$v_page                     = max(1, (int) ($_POST['page'] ?? 1));
$v_jml_per_page             = max(1, (int) ($_POST['jmlPerPage'] ?? 10));
$v_filter                   = ""; $v_filter_params = [];
$v_filter_mapel             = ""; $v_filter_mapel_params = [];
$v_filter_kelas             = ""; $v_filter_kelas_params = [];
$v_filter_semester          = ""; $v_filter_semester_params = [];
$v_filter_tahun_pelajaran   = ""; $v_filter_tahun_pelajaran_params = [];
$v_filter_nama_siswa        = ""; $v_filter_nama_siswa_params = [];

if($v_search_type == "" || $v_search_val == ""){
    $v_filter       = ""; $v_filter_params = [];
    $v_filter_mapel = ""; $v_filter_mapel_params = [];
} else {
    if($v_search_type == "NIS"){
        $v_filter = " AND A.NIS = ? "; $v_filter_params = [$v_search_val];
    } else if($v_search_type == "NAMA_SISWA"){
        $v_filter_nama_siswa = " AND B.NAMA_SISWA like CONCAT('%', ?, '%') "; $v_filter_nama_siswa_params = [$v_search_val];
    } else if($v_search_type == "KELAS"){
        $v_filter = " AND A.KELAS = ? "; $v_filter_params = [$v_search_val];
    } else if($v_search_type == "TAHUN_PELAJARAN"){
        $v_filter = " AND A.TAHUN_PELAJARAN = ? "; $v_filter_params = [$v_search_val];
    } else {
        $v_filter = ""; $v_filter_params = [];
        if($v_search_type == "NAMA_EKSTRAKURIKULER"){
            $v_filter_mapel = " AND B.NAMA_EKSTRAKURIKULER like CONCAT('%', ?, '%') "; $v_filter_mapel_params = [$v_search_val];
        } else if($v_search_type == "NAMA_GURU"){
            $v_filter_mapel = " AND B.NAMA_GURU like CONCAT('%', ?, '%') "; $v_filter_mapel_params = [$v_search_val];
        } else {
            $v_filter_mapel = ""; $v_filter_mapel_params = [];
        }
    }
}

if($v_search_kelas != ""){
    $v_filter_kelas = " AND A.KELAS = ? "; $v_filter_kelas_params = [$v_search_kelas];
}

if($v_search_semester != ""){
    $v_filter_semester = " AND A.SEMESTER = ? "; $v_filter_semester_params = [$v_search_semester];
}

if($v_search_tahun_pelajaran != ""){
    $v_filter_tahun_pelajaran = " AND A.TAHUN_PELAJARAN = ? "; $v_filter_tahun_pelajaran_params = [$v_search_tahun_pelajaran];
}
    

$query_count    = "SELECT COUNT(*) AS CNT_ROW FROM (
                        SELECT A.*, (SELECT X.NAMA_EKSTRAKURIKULER FROM tb_ekstrakurikuler X WHERE X.ID_EKSTRAKURIKULER = A.ID_EKSTRAKURIKULER AND X.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND X.SEMESTER = A.SEMESTER) NAMA_EKSTRAKURIKULER,
                        (SELECT X.NAMA_SISWA FROM tb_siswa X WHERE X.NIS = A.NIS AND X.KELAS = A.KELAS AND X.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND X.SEMESTER = A.SEMESTER) NAMA_SISWA
                      FROM tb_penilaian_exr A 
                        WHERE   1=1 $v_filter $v_filter_kelas $v_filter_semester $v_filter_tahun_pelajaran
                            AND (EXISTS(SELECT NULL FROM tb_wali_kelas X WHERE X.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND X.KELAS = A.KELAS AND X.NIP = ?) OR ? = 'Y' OR ? = 'Y')) B
                    WHERE 1=1 $v_filter_mapel $v_filter_nama_siswa"; $query_count_params = [...$v_filter_params, ...$v_filter_kelas_params, ...$v_filter_semester_params, ...$v_filter_tahun_pelajaran_params, $session_user_id, $session_st_kesiswaan, $session_st_admin, ...$v_filter_mapel_params, ...$v_filter_nama_siswa_params];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_data   = $data_count['CNT_ROW'];
$v_data_perpage = $v_jml_per_page;   // jumlah data per halaman
$v_jml_page     = ceil($v_total_data / $v_data_perpage);
$v_first_num    = ($v_page - 1) * $v_data_perpage + 1;
$v_last_num     = $v_first_num + $v_data_perpage - 1;
$v_page_filter  = " AND c.NOMOR BETWEEN $v_first_num AND $v_last_num "; $v_page_filter_params = [];

// Paginasi tetap aktif saat mencari; khusus filter per NIS (dipakai modal per siswa,
// jumlah baris terbatas) semua baris dikembalikan.
if($v_search_type == "NIS" && $v_filter != ""){
    $v_page_filter = ""; $v_page_filter_params = [];
}

$query_list     = "SELECT C.*, CASE WHEN (SELECT COUNT(1) FROM tb_jadwal_penilaian XX WHERE CURDATE() BETWEEN TGL_AWAL AND TGL_AKHIR AND XX.TAHUN_PELAJARAN = C.TAHUN_PELAJARAN AND XX.SEMESTER = C.SEMESTER) > 0 THEN 'Y' ELSE 'T' END STATUS_BOLEH_UBAH FROM (
                        SELECT B.*, ROW_NUMBER() OVER (ORDER BY B.TAHUN_PELAJARAN DESC, B.SEMESTER DESC, B.KELAS, B.NAMA_EKSTRAKURIKULER, B.NIS, B.TGL_REKAM DESC) AS NOMOR FROM(
                            SELECT A.*, 
                                (SELECT X.NAMA_EKSTRAKURIKULER FROM tb_ekstrakurikuler X WHERE X.ID_EKSTRAKURIKULER = A.ID_EKSTRAKURIKULER AND X.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND X.SEMESTER = A.SEMESTER) NAMA_EKSTRAKURIKULER,
                                (SELECT X.NAMA_SISWA FROM tb_siswa X WHERE X.NIS = A.NIS AND X.KELAS = A.KELAS AND X.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND X.SEMESTER = A.SEMESTER) NAMA_SISWA
                            FROM tb_penilaian_exr A 
                                WHERE   1=1 $v_filter  $v_filter_kelas $v_filter_semester $v_filter_tahun_pelajaran 
                                    AND (EXISTS(SELECT NULL FROM tb_wali_kelas X WHERE X.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND X.KELAS = A.KELAS AND X.NIP = ?) OR ? = 'Y' OR ? = 'Y')
                        ) B 
                        WHERE 1=1 $v_filter_mapel $v_filter_nama_siswa
                        ORDER BY B.TAHUN_PELAJARAN DESC, B.SEMESTER DESC, B.KELAS, B.NAMA_EKSTRAKURIKULER, B.NIS, B.TGL_REKAM DESC
                    ) C
                    WHERE 1=1 $v_page_filter "; $query_list_params = [...$v_filter_params, ...$v_filter_kelas_params, ...$v_filter_semester_params, ...$v_filter_tahun_pelajaran_params, $session_user_id, $session_st_kesiswaan, $session_st_admin, ...$v_filter_mapel_params, ...$v_filter_nama_siswa_params, ...$v_page_filter_params];    
$db_ext         = db_query($db_connect, $query_list, $query_list_params);

if(mysqli_num_rows($db_ext) > 0){
    while ($data = mysqli_fetch_array($db_ext)) 
    {
        $jdata[] = $data;
    }

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["data"]           = $jdata;
    $jsondata["jml_page"]       = $v_jml_page;
    $jsondata["jml_data"]       = $v_total_data;
    $jsondata["msg"]            = "Sukses.";
    echo json_encode($jsondata);

} else {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal memuat data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
}


?>


