<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$response = [
    "isSuccessful" => false,
    "ret" => "-1",
    "msg" => "",
    "data" => []
];

if (!isset($_FILES['file_excel'])) {
    $response['msg'] = "File tidak ditemukan.";
    echo json_encode($response);
    exit();
}

$file = $_FILES['file_excel']['tmp_name'];
$fileType = $_FILES['file_excel']['type'];
$fileSize = $_FILES['file_excel']['size'];

if ($fileSize > 5 * 1024 * 1024) {
    $response['msg'] = "Ukuran file melebihi 5MB.";
    echo json_encode($response);
    exit();
}

try {
    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = [];
    foreach ($sheet->getRowIterator(3) as $row) { // Mulai dari baris ke-3 (data)
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);

        $data = [];
        foreach ($cellIterator as $cell) {
            $cellValue = $cell->getValue();
            if ($cellValue === null) {
                $cellValue = '';
            }
            // cast ke string untuk menghindari warning pada trim/empty
            $data[] = trim((string)$cellValue);
        }

        $requiredCols = 9;
        for ($i = 0; $i < $requiredCols; $i++) {
            if (!isset($data[$i])) {
                $data[$i] = '';
            }
        }

        $v_tahun_pelajaran  = (string) trim($data[0]);
        $v_semester         = (string) trim($data[1]);
        $v_kelas            = (string) trim($data[2]);
        $v_nis              = (string) trim($data[3]);
        $v_mitra_du_di      = (string) trim($data[4]);
        $v_lokasi           = (string) trim($data[5]);

        // Pastikan minimal NIS dan Nama Siswa terisi
        if (!empty($v_nis) && !empty($v_kelas) && !empty($v_tahun_pelajaran) && !empty($v_semester)) {
            $rows[] = [
                "nis"                   => $v_nis,
                "kelas"                 => $v_kelas,
                "tahunpelajaran"        => $v_tahun_pelajaran,
                "semester"              => $v_semester
            ];
        }

        $v_status_valid_ext = "T";
        $v_keterangan_ext   = "";
        $v_status_valid_temp= "T";
        $v_keterangan_temp  = "";
        $v_status_valid_nis= "T";
        $v_keterangan_nis  = "";
        $v_status_valid_jadwal= "T";
        $v_keterangan_jadwal  = "";
        $v_keterangan       = "";

        $query_count        = "SELECT COUNT(1) CNT_ROW FROM tb_pkl A 
                                WHERE 1=1 AND MITRA_DU_DI = ? AND NIS = trim(?) AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? "; $query_count_params = [$v_mitra_du_di, $v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester];
        $db_ext             = db_query($db_connect, $query_count, $query_count_params);
        $data_count         = mysqli_fetch_array($db_ext);
        $v_total_exist      = $data_count['CNT_ROW'];
        $v_status_valid_ext = ($v_total_exist > 0) ? "T" : "Y";
        $v_keterangan_ext   = ($v_total_exist > 0) ? "PKL dengan Siswa, Tahun Ajaran, Semester dan Mitra DU/DI tersebut sudah pernah direkam sebelumnya." : "";

        $query_count_temp   = "SELECT COUNT(1) CNT_ROW FROM tb_pkl_temp A WHERE 1=1 AND MITRA_DU_DI = ? AND NIS = trim(?) AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? AND PETUGAS_REKAM = ?"; $query_count_temp_params = [$v_mitra_du_di, $v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester, $session_user_id];
        $db_ext             = db_query($db_connect, $query_count_temp, $query_count_temp_params);
        $data_count         = mysqli_fetch_array($db_ext);
        $v_total_exist_temp = $data_count['CNT_ROW'];
        $v_status_valid_temp= ($v_total_exist_temp > 0) ? "T" : "Y";
        $v_keterangan_temp  = ($v_total_exist_temp > 0) ? "Data duplikat pada template excel." : "";
        
        $query_count_nis    = "SELECT COUNT(1) CNT_ROW FROM tb_siswa A WHERE 1=1 AND nis = ? AND kelas = ? AND kelas LIKE 'XIII%'AND TAHUN_PELAJARAN = ? AND SEMESTER = ?"; $query_count_nis_params = [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester];
        $db_ext             = db_query($db_connect, $query_count_nis, $query_count_nis_params);
        $data_count         = mysqli_fetch_array($db_ext);
        $v_total_cek_nis    = $data_count['CNT_ROW'];
        $v_status_valid_nis = ($v_total_cek_nis < 1) ? "T" : "Y";
        $v_keterangan_nis   = ($v_total_cek_nis < 1) ? "Data Siswa dengan NIS, Kelas dan Tahun Ajaran tersebut tidak ditemukan. Atau pastikan siswa yang direkam adalah siswa kelas XIII." : "";

        if($v_total_exist > 0 && $v_total_exist_temp == 0){
            $v_status_valid = "T";
            $v_keterangan   = $v_keterangan_ext;
        } 
        
        if($v_total_exist_temp > 0){
            $v_status_valid = "T";
            $v_keterangan   = $v_keterangan_temp;
        }  
        
        if($v_total_cek_nis < 1){
            $v_status_valid = "T";
            $v_keterangan   = $v_keterangan_nis;
        } 
        
        if($v_status_valid_ext == 'Y' && $v_status_valid_temp == 'Y' && $v_status_valid_nis == 'Y') {
            $v_status_valid = "Y";
            $v_keterangan   = "";
        }

        if(trim($v_mitra_du_di) == "" || trim($v_nis) == "" || trim($v_kelas) == "" || trim($v_tahun_pelajaran) == "" || trim($v_semester) == "" || trim($v_lokasi) == ""){
            $v_status_valid = "T";
            if($v_keterangan != "") {
                $v_keterangan  .= "\nData tidak lengkap: MITRA_DU_DI, NIS, KELAS, TAHUN_PELAJARAN, SEMESTER, LOKASI harus diisi.";
            } else {
                $v_keterangan   = "Data tidak lengkap: MITRA_DU_DI, NIS, KELAS, TAHUN_PELAJARAN, SEMESTER, LOKASI harus diisi.";
            }
        }
        
        if(trim($v_mitra_du_di) != "" || trim($v_nis) != "" || trim($v_kelas) != "" || trim($v_tahun_pelajaran) != "" || trim($v_semester) != "" || trim($v_lokasi) != ""){
            $query  = "INSERT INTO tb_pkl_temp (MITRA_DU_DI, NIS, KELAS, TAHUN_PELAJARAN, SEMESTER, LOKASI, STATUS_VALID, KETERANGAN, TGL_REKAM, PETUGAS_REKAM)
                        VALUES (trim(?), trim(UPPER(?)), trim(UPPER(?)), trim(UPPER(?)), trim(?), trim(?), ?, ?, NOW(), ?) "; $query_params = [$v_mitra_du_di, $v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester, $v_lokasi, $v_status_valid, $v_keterangan, $session_user_id];
            $db_ext = db_query($db_connect, $query, $query_params);
        }
        
    }

    if (count($rows) == 0) {
        $response['msg'] = "Data tidak ditemukan di file.";
    } else {
        $response['isSuccessful'] = true;
        $response['ret'] = "1";
        $response['msg'] = "Sukses membaca data.";
        $response['ret'] = "1";
    }
} catch (Exception $e) {
    $response['msg'] = "Gagal membaca file, pastikan data di excel sudah terisi dengan benar: " . $e->getMessage();
}

echo json_encode($response);
?>