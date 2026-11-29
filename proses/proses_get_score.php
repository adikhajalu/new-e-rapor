<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');

$v_search_type              = ($_POST['searchType'] ?? '');
$v_search_val               = (string) ($_POST['searchVal'] ?? '');
$v_page                     = max(1, (int) ($_POST['page'] ?? 1));
$v_jml_per_page             = max(1, (int) ($_POST['jmlPerPage'] ?? 10));
$v_filter                   = ""; $v_filter_params = [];
$v_filter_mapel             = ""; $v_filter_mapel_params = [];
$v_search_kelas             = (string) ($_POST['searchKelas'] ?? '');
$v_search_semester          = (string) ($_POST['searchSemester'] ?? '');
$v_search_tahun_pelajaran   = (string) ($_POST['searchTahunAjaran'] ?? '');
$v_filter_kelas             = ""; $v_filter_kelas_params = [];
$v_filter_semester          = ""; $v_filter_semester_params = [];
$v_filter_tahun_pelajaran   = ""; $v_filter_tahun_pelajaran_params = [];
$v_status_admin             = is_admin() ? 'Y' : 'T'; // dari sesi, bukan dari request

if($v_search_type == "" || $v_search_val == ""){
    $v_filter       = ""; $v_filter_params = [];
    $v_filter_mapel = ""; $v_filter_mapel_params = [];
} else {
    if($v_search_type == "NIS"){
        $v_filter = " AND A.NIS = ? "; $v_filter_params = [$v_search_val];
    } else {
        $v_filter = ""; $v_filter_params = [];
        if($v_search_type == "NAMA_MAPEL"){
            $v_filter_mapel = " AND B.NAMA_MAPEL like CONCAT('%', ?, '%') "; $v_filter_mapel_params = [$v_search_val];
        } else if($v_search_type == "NAMA_GURU"){
            $v_filter_mapel = " AND B.NAMA_GURU like CONCAT('%', ?, '%') "; $v_filter_mapel_params = [$v_search_val];
        } else if($v_search_type == "NAMA_SISWA"){
            $v_filter_mapel = " AND B.NAMA_SISWA like CONCAT('%', ?, '%') "; $v_filter_mapel_params = [$v_search_val];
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


// Basis query nilai + nama mapel/guru/siswa (JOIN ke primary key; jauh lebih cepat dari
// subquery per baris). Nama siswa diambil dari baris siswa di semester yang sama, dengan
// fallback ke semester lain bila tidak ada (perilaku lama).
// Hanya kolom kunci + kolom urut/filter yang dibawa (sempit); kolom lengkap diambil setelah paginasi.
// Hak akses: guru pengampu mapel tsb, wali kelasnya, atau admin.
$sql_base = "SELECT A.ID_MAPEL, A.ID_MAPEL_SEMESTER, A.NIS, A.KELAS, A.TAHUN_PELAJARAN, A.SEMESTER,
                    M.NAMA_MAPEL, U.NAMA AS NAMA_GURU,
                    COALESCE(S.NAMA_SISWA,
                             (SELECT S2.NAMA_SISWA FROM tb_siswa S2 WHERE S2.NIS = A.NIS AND S2.KELAS = A.KELAS AND S2.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN LIMIT 1)
                    ) AS NAMA_SISWA
               FROM tb_penilaian A
               LEFT JOIN tb_mapel M ON M.ID_MAPEL = A.ID_MAPEL AND M.ID_MAPEL_SEMESTER = A.ID_MAPEL_SEMESTER
               LEFT JOIN tb_user  U ON U.NIP = A.NIP_GURU
               LEFT JOIN tb_siswa S ON S.NIS = A.NIS AND S.SEMESTER = A.SEMESTER AND S.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN AND S.KELAS = A.KELAS
              WHERE 1=1 $v_filter $v_filter_kelas $v_filter_semester $v_filter_tahun_pelajaran
                AND (
                      ? = 'Y'
                      OR EXISTS (SELECT NULL FROM tb_guru_mapel G
                                  WHERE G.NIP = ?
                                    AND G.ID_MAPEL_SEMESTER = CONCAT(A.ID_MAPEL, CASE WHEN A.SEMESTER = 'GENAP' THEN '.2' ELSE '.1' END)
                                    AND G.KELAS = A.KELAS
                                    AND G.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN)
                      OR EXISTS (SELECT NULL FROM tb_wali_kelas W
                                  WHERE W.NIP = ?
                                    AND W.KELAS = A.KELAS
                                    AND W.TAHUN_PELAJARAN = A.TAHUN_PELAJARAN)
                    )";
$sql_base_params = [...$v_filter_params, ...$v_filter_kelas_params, ...$v_filter_semester_params, ...$v_filter_tahun_pelajaran_params,
                    $v_status_admin, $session_user_id, $session_user_id];

$query_count    = "SELECT COUNT(*) AS CNT_ROW FROM ($sql_base) B WHERE 1=1 $v_filter_mapel";
$query_count_params = [...$sql_base_params, ...$v_filter_mapel_params];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_data   = $data_count['CNT_ROW'];
$v_data_perpage = $v_jml_per_page;   // jumlah data per halaman
$v_jml_page     = ceil($v_total_data / $v_data_perpage);
$v_first_num    = ($v_page - 1) * $v_data_perpage + 1;
$v_last_num     = $v_first_num + $v_data_perpage - 1;
$v_page_filter  = " AND C.NOMOR BETWEEN $v_first_num AND $v_last_num ";

// Paginasi tetap aktif saat mencari; khusus filter per NIS (dipakai modal per siswa,
// jumlah baris terbatas) semua baris dikembalikan.
if($v_search_type == "NIS" && $v_filter != ""){
    $v_page_filter = ""; $v_page_filter_params = [];
}

// Deferred join: nomor & paginasi dihitung pada kolom sempit, baru kemudian baris lengkap
// tb_penilaian diambil (lewat PRIMARY KEY) hanya untuk baris di halaman ini.
$query_list     = "SELECT P.*, C.NAMA_MAPEL, C.NAMA_GURU, C.NAMA_SISWA, C.NOMOR,
                           CASE WHEN (SELECT COUNT(1) FROM tb_jadwal_penilaian XX WHERE CURDATE() BETWEEN TGL_AWAL AND TGL_AKHIR AND XX.TAHUN_PELAJARAN = C.TAHUN_PELAJARAN AND XX.SEMESTER = C.SEMESTER) > 0 THEN 'Y' ELSE 'T' END STATUS_BOLEH_UBAH
                     FROM (
                         SELECT B.*, ROW_NUMBER() OVER (ORDER BY B.TAHUN_PELAJARAN DESC, B.SEMESTER DESC, B.KELAS ASC, B.NAMA_MAPEL ASC, B.NAMA_SISWA ASC, B.NIS, B.ID_MAPEL) AS NOMOR
                           FROM ($sql_base) B
                          WHERE 1=1 $v_filter_mapel
                     ) C
                     JOIN tb_penilaian P
                       ON P.ID_MAPEL = C.ID_MAPEL AND P.ID_MAPEL_SEMESTER = C.ID_MAPEL_SEMESTER AND P.NIS = C.NIS
                      AND P.KELAS = C.KELAS AND P.TAHUN_PELAJARAN = C.TAHUN_PELAJARAN
                    WHERE 1=1 $v_page_filter
                    ORDER BY C.NOMOR";
$query_list_params = [...$sql_base_params, ...$v_filter_mapel_params];
try {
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
        $jsondata["ret"]            = "-2";
        $jsondata["msg"]            = "Data penilaian tidak ditemukan.";
        echo json_encode($jsondata);
    }
} catch (mysqli_sql_exception $e) {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal memuat data, silakan coba beberapa saat lagi.";
    error_log($e->getMessage()); // detail error tidak dikirim ke browser
    echo json_encode($jsondata);
}

?>


