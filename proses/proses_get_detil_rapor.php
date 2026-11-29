<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');

$v_nis              = (string) ($_POST['nis'] ?? '');
$v_kelas            = (string) ($_POST['kelas'] ?? '');
$v_tahun_pelajaran  = (string) ($_POST['tahunAjaran'] ?? '');
$v_semester         = (string) ($_POST['semester'] ?? '');

// Hanya wali kelas yang bersangkutan (atau Admin/Kurikulum) yang boleh melihat rapor.
require_kelas_access($db_connect, $v_kelas, $v_tahun_pelajaran);

// Filter standar: NIS, KELAS, TAHUN_PELAJARAN, SEMESTER (4 parameter).
$filter        = " AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? ";
$filter_params = [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester];

// Subquery nilai + info mapel (dipakai berulang).
$sql_nilai_mapel = "SELECT B.*,
                        (SELECT A.NAMA_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER LIMIT 1) NAMA_MAPEL,
                        (SELECT A.ID_KATEGORI_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER LIMIT 1) ID_KATEGORI_MAPEL,
                        (SELECT A.ID_SUB_KATEGORI_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER LIMIT 1) ID_SUB_KATEGORI_MAPEL
                    FROM tb_penilaian B WHERE 1=1 $filter";

$sql_nama_kategori = "(SELECT Z.NAMA_KATEGORI_MAPEL FROM tb_kategori_mapel Z WHERE Z.ID_KATEGORI_MAPEL = X.ID_KATEGORI_MAPEL LIMIT 1) NAMA_KATEGORI_MAPEL,
                      (SELECT Z.NAMA_SUB_KATEGORI_MAPEL FROM tb_sub_kategori_mapel Z WHERE Z.ID_SUB_KATEGORI_MAPEL = X.ID_SUB_KATEGORI_MAPEL LIMIT 1) NAMA_SUB_KATEGORI_MAPEL";

// ---------- Nilai mata pelajaran per kategori ----------
$list_kategori = db_fetch_all(
    $db_connect,
    "SELECT DISTINCT ID_KATEGORI_MAPEL, ID_SUB_KATEGORI_MAPEL, $sql_nama_kategori
       FROM ($sql_nilai_mapel) X
      ORDER BY X.ID_KATEGORI_MAPEL ASC, X.ID_SUB_KATEGORI_MAPEL ASC",
    $filter_params
);

$jdata_mapel_ketegori_non_sub = [];
$jdata_mapel_ketegori_sub     = [];

foreach ($list_kategori as $data) {
    $v_kategori     = $data['ID_KATEGORI_MAPEL'];
    $v_sub_kategori = $data['ID_SUB_KATEGORI_MAPEL'];

    if (isset($v_kategori) && !isset($v_sub_kategori)) {
        $rows = db_fetch_all(
            $db_connect,
            "SELECT $sql_nama_kategori, X.*
               FROM ($sql_nilai_mapel) X
              WHERE X.ID_KATEGORI_MAPEL = ? AND X.ID_SUB_KATEGORI_MAPEL IS NULL
              ORDER BY X.ID_KATEGORI_MAPEL ASC",
            array_merge($filter_params, [$v_kategori])
        );
        array_push($jdata_mapel_ketegori_non_sub, ...$rows);
    }

    if (isset($v_kategori) && isset($v_sub_kategori)) {
        $rows = db_fetch_all(
            $db_connect,
            "SELECT $sql_nama_kategori, X.*
               FROM ($sql_nilai_mapel) X
              WHERE X.ID_KATEGORI_MAPEL = ? AND X.ID_SUB_KATEGORI_MAPEL = ?
              ORDER BY X.ID_KATEGORI_MAPEL ASC, X.ID_SUB_KATEGORI_MAPEL ASC",
            array_merge($filter_params, [$v_kategori, $v_sub_kategori])
        );
        array_push($jdata_mapel_ketegori_sub, ...$rows);
    }
}

$jsondata["data"]["listKategori"]     = $list_kategori;
$jsondata["data"]["mapelKategori"]    = $jdata_mapel_ketegori_non_sub;
$jsondata["data"]["mapelSubKategori"] = $jdata_mapel_ketegori_sub;

// ---------- Ekstrakurikuler ----------
$jsondata["data"]["exr"] = db_fetch_all(
    $db_connect,
    "SELECT B.*, (SELECT A.NAMA_EKSTRAKURIKULER FROM tb_ekstrakurikuler A WHERE A.ID_EKSTRAKURIKULER = B.ID_EKSTRAKURIKULER AND A.SEMESTER = B.SEMESTER LIMIT 1) NAMA_EKSTRAKURIKULER
       FROM tb_penilaian_exr B WHERE 1=1 $filter",
    $filter_params
);

// ---------- Absensi ----------
$jsondata["data"]["absSis"] = db_fetch_all(
    $db_connect,
    "SELECT B.* FROM tb_absensi_siswa B WHERE 1=1 $filter",
    $filter_params
);

// ---------- Data siswa + status kenaikan kelas ----------
// Parameter (urutan sesuai tanda ? di query):
//   wali kelas: tahun, kelas
//   nilai umum: nis, kelas, tahun, tahun
//   nilai kejuruan: nis, kelas, tahun, tahun
//   absensi: nis, tahun, kelas
//   eskul: nis, tahun, kelas
//   filter siswa: nis, kelas, tahun, semester
$siswa_params = array_merge(
    [$v_tahun_pelajaran, $v_kelas],
    [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_tahun_pelajaran],
    [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_tahun_pelajaran],
    [$v_nis, $v_tahun_pelajaran, $v_kelas],
    [$v_nis, $v_tahun_pelajaran, $v_kelas],
    $filter_params
);

$rows_siswa = db_fetch_all(
    $db_connect,
    "SELECT B.*,
            (SELECT A1.NIP FROM tb_wali_kelas A1 WHERE A1.TAHUN_PELAJARAN = ? AND A1.KELAS = ? LIMIT 1) NIP_WALI_KELAS,
            (SELECT (SELECT A1.NAMA FROM tb_user A1 WHERE A1.NIP = A.NIP LIMIT 1) FROM tb_wali_kelas A WHERE A.KELAS = B.KELAS AND A.TAHUN_PELAJARAN = B.TAHUN_PELAJARAN LIMIT 1) NAMA_WALI_KELAS,
            (
              SELECT COUNT(1)
                FROM (
                  SELECT NILAI.ID_MAPEL, SUM(NILAI.NILAI_AKHIR) JUMLAH_NILAI, COUNT(1) JUMLAH_MAPEL_SEMESTER
                    FROM tb_penilaian NILAI
                   WHERE NILAI.NIS = ?
                     AND NILAI.KELAS = ?
                     AND NILAI.TAHUN_PELAJARAN = ?
                     AND EXISTS (
                           SELECT 1 FROM tb_mapel MPL
                            WHERE MPL.ID_MAPEL = NILAI.ID_MAPEL
                              AND MPL.ID_KATEGORI_MAPEL IN (SELECT X.ID_KATEGORI_MAPEL FROM tb_kategori_mapel X WHERE X.TAHUN_PELAJARAN = ? AND X.NAMA_KATEGORI_MAPEL NOT LIKE '%KEJURUAN%')
                         )
                   GROUP BY NILAI.ID_MAPEL
                ) Z
               WHERE (Z.JUMLAH_NILAI / Z.JUMLAH_MAPEL_SEMESTER) < 80
            ) AS JML_NILAI_UMUM_TIDAK_LULUS,
            (
              SELECT COUNT(1)
                FROM (
                  SELECT NILAI.ID_MAPEL, SUM(NILAI.NILAI_AKHIR) JUMLAH_NILAI, COUNT(1) JUMLAH_MAPEL_SEMESTER
                    FROM tb_penilaian NILAI
                   WHERE NILAI.NIS = ?
                     AND NILAI.KELAS = ?
                     AND NILAI.TAHUN_PELAJARAN = ?
                     AND EXISTS (
                           SELECT 1 FROM tb_mapel MPL
                            WHERE MPL.ID_MAPEL = NILAI.ID_MAPEL
                              AND MPL.ID_KATEGORI_MAPEL IN (SELECT X.ID_KATEGORI_MAPEL FROM tb_kategori_mapel X WHERE X.TAHUN_PELAJARAN = ? AND X.NAMA_KATEGORI_MAPEL LIKE '%KEJURUAN%')
                         )
                   GROUP BY NILAI.ID_MAPEL
                ) Z
               WHERE (Z.JUMLAH_NILAI / Z.JUMLAH_MAPEL_SEMESTER) < 80
            ) AS JML_NILAI_KEJURUAN_TIDAK_LULUS,
            (
              SELECT COUNT(1)
                FROM (
                  -- NULLIF mencegah pembagian dengan nol bila seluruh data absensi bernilai 0
                  SELECT (X.KEHADIRAN / NULLIF(X.KEHADIRAN + X.IZIN + X.TANPA_KETERANGAN + X.SAKIT, 0) * 100) RATA2_KEHADIRAN
                    FROM tb_absensi_siswa X
                   WHERE X.NIS = ?
                     AND X.TAHUN_PELAJARAN = ?
                     AND X.KELAS = ?
                ) Z
               WHERE Z.RATA2_KEHADIRAN < 80
            ) AS JML_ABSESNSI_TIDAK_LULUS,
            (
              SELECT COUNT(1)
                FROM (
                  SELECT LEFT(X.NILAI_AKHIR, 1) NILAI_AKHIR
                    FROM tb_penilaian_exr X
                   WHERE X.NIS = ?
                     AND X.TAHUN_PELAJARAN = ?
                     AND X.KELAS = ?
                ) Z
               WHERE UPPER(Z.NILAI_AKHIR) NOT IN ('A','B')
            ) AS JML_ESKUL_TIDAK_LULUS
       FROM tb_siswa B WHERE 1=1 $filter",
    $siswa_params
);

$jdata_sis = [];
foreach ($rows_siswa as $data) {
    if (str_starts_with($data['KELAS'], 'XIII')) {
        $tidak_naik = $data['JML_NILAI_UMUM_TIDAK_LULUS'] > 2
                   || $data['JML_NILAI_KEJURUAN_TIDAK_LULUS'] > 0
                   || $data['JML_ABSESNSI_TIDAK_LULUS'] > 0
                   || $data['STATUS_KOMPETENSI_LSP'] == 'T';
    } else {
        $tidak_naik = $data['JML_NILAI_UMUM_TIDAK_LULUS'] > 2
                   || $data['JML_NILAI_KEJURUAN_TIDAK_LULUS'] > 0
                   || $data['JML_ABSESNSI_TIDAK_LULUS'] > 0
                   || $data['JML_ESKUL_TIDAK_LULUS'] > 0;
    }
    $data["STATUS_NAIK_KELAS"] = $tidak_naik ? "T" : "Y";
    $jdata_sis[] = $data;
}
$jsondata["data"]["siswa"] = $jdata_sis;

// ---------- Kepala sekolah (hanya kolom yang diperlukan, TANPA password) ----------
$jsondata["data"]["kepsek"] = db_fetch_all(
    $db_connect,
    "SELECT B.NIP, B.NAMA, B.POSISI_JABATAN FROM tb_user B WHERE B.STATUS_KEPALA_SEKOLAH = 'Y' AND B.STATUS_AKTIF = 'Y' LIMIT 1"
);

// ---------- PKL ----------
$jsondata["data"]["pkl"] = db_fetch_all(
    $db_connect,
    "SELECT B.* FROM tb_pkl B WHERE 1=1 $filter",
    $filter_params
);

$jsondata["isSuccessful"] = true;
$jsondata["ret"]          = "1";
$jsondata["msg"]          = "Sukses.";
echo json_encode($jsondata);
