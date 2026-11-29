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
    foreach ($sheet->getRowIterator(3) as $row) { // Mulai dari baris ke-2 (data)
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);
        $v_nis              = "";
        $v_nama_siswa       = "";
        $v_alamat           = "";
        $v_kelas            = "";
        $v_tahun_pelajaran  = "";

        $data = [];
        foreach ($cellIterator as $cell) {
            $cellValue = $cell->getValue();
            if ($cellValue === null) {
                $cellValue = '';
            }
            // cast ke string untuk menghindari warning pada trim/empty
            $data[] = trim((string)$cellValue);
        }
        $requiredCols = 5;
        for ($i = 0; $i < $requiredCols; $i++) {
            if (!isset($data[$i])) {
                $data[$i] = '';
            }
        }
        // Pastikan minimal NIS, Nama Siswa, Alamat, Kelas, dan Tahun Ajaran terisi
        if (!empty($data[0]) && !empty($data[1]) && !empty($data[2]) && !empty($data[3]) && !empty($data[4])) {
            $rows[] = [
                "nis" => $data[0],
                "nama_siswa" => $data[1],
                "alamat" => $data[2],
                "kelas" => $data[3],
                "tahun_pelajaran" => $data[4]
            ];
        
        }
        
        $v_nis              = (string) trim($data[0]);
        $v_nama_siswa       = (string) trim($data[1]);
        $v_alamat           = (string) trim($data[2]);
        $v_kelas            = (string) trim($data[3]);
        $v_tahun_pelajaran  = (string) trim($data[4]);


        $v_status_valid_ext = "T";
        $v_keterangan_ext   = "";
        $v_status_valid_temp= "T";
        $v_keterangan_temp  = "";

        $query_count        = "SELECT COUNT(1) CNT_ROW FROM tb_siswa A 
                                WHERE 1=1 AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ?"; $query_count_params = [$v_nis, $v_kelas, $v_tahun_pelajaran]; // AND SEMESTER = trim('$data[6]')
        $db_ext             = db_query($db_connect, $query_count, $query_count_params);
        $data_count         = mysqli_fetch_array($db_ext);
        $v_total_exist      = $data_count['CNT_ROW'];
        $v_status_valid_ext = ($v_total_exist > 0) ? "T" : "Y";
        $v_keterangan_ext   = ($v_total_exist > 0) ? "Data siswa sudah pernah direkam sebelumnya." : "";

        $query_count_temp   = "SELECT COUNT(1) CNT_ROW FROM tb_siswa_temp A WHERE 1=1 AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND PETUGAS_REKAM = ?"; $query_count_temp_params = [$v_nis, $v_kelas, $v_tahun_pelajaran, $session_user_id]; //AND SEMESTER = trim('$data[6]') 
        $db_ext             = db_query($db_connect, $query_count_temp, $query_count_temp_params);
        $data_count         = mysqli_fetch_array($db_ext);
        $v_total_exist_temp = $data_count['CNT_ROW'];
        $v_status_valid_temp= ($v_total_exist_temp > 0) ? "T" : "Y";
        $v_keterangan_temp  = ($v_total_exist_temp > 0) ? "Data duplikat." : "";

        
        $query_count_wali   = "SELECT COUNT(1) CNT_ROW FROM tb_wali_kelas A WHERE 1=1 AND kelas = ? AND tahun_pelajaran = ?"; $query_count_wali_params = [$v_kelas, $v_tahun_pelajaran];
        $db_ext             = db_query($db_connect, $query_count_wali, $query_count_wali_params);
        $data_count         = mysqli_fetch_array($db_ext);
        $v_total_cek_wali    = $data_count['CNT_ROW'];
        $v_status_valid_wali = ($v_total_cek_wali < 1) ? "T" : "Y";
        $v_keterangan_wali   = ($v_total_cek_wali < 1) ? "Tidak ada Wali Kelas pada kelas dan tahun pelajaran yang diisi." : "";

        if($v_total_exist > 0 && $v_total_exist_temp == 0){
            $v_status_valid = "T";
            $v_keterangan   = $v_keterangan_ext;
        } else if($v_total_exist == 0 && $v_total_exist_temp > 0){
            $v_status_valid = "T";
            $v_keterangan   = $v_keterangan_temp;
        } else if($v_total_exist > 0 && $v_total_exist_temp > 0){
            $v_status_valid = "T";
            $v_keterangan   = $v_keterangan_ext;
        } 
        
        if($v_status_valid_ext == 'Y' && $v_status_valid_temp == 'Y') {
            $v_status_valid = "Y";
            $v_keterangan   = "";
        }

        if($v_total_cek_wali < 1){
            $v_status_valid = "T";
            $v_keterangan   = $v_keterangan_wali;
        }

        if($v_nis == "" || $v_nama_siswa == "" || $v_alamat == "" || $v_kelas == "" || $v_tahun_pelajaran == ""){
            $v_status_valid = "T";
            $v_keterangan   = "Data tidak lengkap. NIS, NISN, Nama Siswa, Alamat, Kelas, Tahun Ajaran, NIP Wali Kelas harus diisi."; //Semester,
        }
        
        if($v_nis != "" || $v_nama_siswa != "" || $v_alamat != "" || $v_kelas != "" || $v_tahun_pelajaran != ""){
            $query  = "INSERT INTO tb_siswa_temp (NIS, NAMA_SISWA, ALAMAT, KELAS, TAHUN_PELAJARAN, STATUS_VALID, KETERANGAN, TGL_REKAM, PETUGAS_REKAM) 
                        VALUES (?, ?, ?, UPPER(?), ?, ?, ?, NOW(), ?)"; $query_params = [$v_nis, $v_nama_siswa, $v_alamat, $v_kelas, $v_tahun_pelajaran, $v_status_valid, $v_keterangan, $session_user_id];
            $db_ext = db_query($db_connect, $query, $query_params);
        }
        
    }

    $query_list     = "SELECT DISTINCT A.NIS, A.NAMA_SISWA, A.ALAMAT, A.KELAS, A.TAHUN_PELAJARAN, A.STATUS_VALID, A.KETERANGAN FROM tb_siswa_temp A 
                            WHERE 1=1 AND PETUGAS_REKAM = ?
                            ORDER BY A.NIS, A.TAHUN_PELAJARAN DESC, A.TGL_REKAM DESC"; $query_list_params = [$session_user_id]; //A.SEMESTER,
    $db_ext         = db_query($db_connect, $query_list, $query_list_params);

    if(mysqli_num_rows($db_ext) > 0){
        while ($data = mysqli_fetch_array($db_ext)) 
        {
            $jdata[] = $data;
        }
        if (count($rows) == 0) {
            $response['msg'] = "Pastikan semua kolom data sudah terisi.";
        } else {
            $response['msg'] = "Berhasil upload " . count($rows) . " data.";
        }
        $response['isSuccessful'] = true;
        $response['ret'] = "1";
        $response['data']           = $jdata;
    }

} catch (Exception $e) {
    $response['msg'] = "Gagal membaca file, pastikan data di excel sudah terisi dengan benar: " . $e->getMessage();
}

echo json_encode($response);
?>