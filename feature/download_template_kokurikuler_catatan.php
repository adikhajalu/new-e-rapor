<?php
/*
 * Template Excel kokurikuler & catatan wali kelas untuk satu kelas/semester.
 * Terisi data saat ini; hanya kolom KOKURIKULER dan CATATAN WALI KELAS yang dapat diubah.
 * Kelas XIII tidak memiliki kolom kokurikuler.
 */
include_once '../includes/session.php';
require_role('GURU');
include '../koneksi/koneksi.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$v_kelas    = trim((string) ($_GET['kelas'] ?? ''));
$v_tahun    = trim((string) ($_GET['tahunAjaran'] ?? ''));
$v_semester = trim((string) ($_GET['semester'] ?? ''));

if ($v_kelas === '' || $v_tahun === '' || !in_array($v_semester, ['Gasal', 'Genap'], true)) {
    http_response_code(400);
    exit('Parameter kelas, tahun ajaran, dan semester tidak lengkap.');
}

// Hanya wali kelas tsb (atau Admin/Kurikulum).
require_kelas_access($db_connect, $v_kelas, $v_tahun);

$adaKokurikuler = kelas_punya_kokurikuler($v_kelas);

$siswa = db_fetch_all(
    $db_connect,
    "SELECT NIS, NAMA_SISWA, KOKURIKULER, CATATAN_WALI_KELAS
       FROM tb_siswa
      WHERE TAHUN_PELAJARAN = ? AND KELAS = ? AND SEMESTER = ?
      ORDER BY NAMA_SISWA, NIS",
    [$v_tahun, $v_kelas, $v_semester],
    MYSQLI_ASSOC
);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Kokurikuler & Catatan');

// Kolom: NO | NIS | NAMA SISWA | [KOKURIKULER] | CATATAN WALI KELAS
$headers = ['NO', 'NIS', 'NAMA SISWA'];
if ($adaKokurikuler) {
    $headers[] = 'KOKURIKULER';
}
$headers[] = 'CATATAN WALI KELAS';
$lastCol   = chr(ord('A') + count($headers) - 1);
$editCols  = $adaKokurikuler ? ['D', 'E'] : ['D'];

// Judul & identitas (dibaca kembali saat upload untuk memastikan template sesuai kelas)
$sheet->setCellValue('A1', 'TEMPLATE KOKURIKULER & CATATAN WALI KELAS');
$sheet->mergeCells("A1:{$lastCol}1");
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
$identitas = ['Kelas' => $v_kelas, 'Tahun Pelajaran' => $v_tahun, 'Semester' => $v_semester];
$r = 2;
foreach ($identitas as $label => $nilai) {
    $sheet->setCellValueExplicit("A$r", $label, DataType::TYPE_STRING);
    $sheet->setCellValueExplicit("C$r", $nilai, DataType::TYPE_STRING);
    $sheet->setCellValue("B$r", ':');
    $sheet->getStyle("A$r:C$r")->getFont()->setBold(true);
    $r++;
}
$catatan = $adaKokurikuler
    ? 'Petunjuk: ubah hanya kolom KOKURIKULER dan CATATAN WALI KELAS. Sel yang dikosongkan akan menghapus isinya. Jangan mengubah NIS, identitas kelas, maupun urutan kolom.'
    : 'Petunjuk: ubah hanya kolom CATATAN WALI KELAS (kelas XIII tidak memiliki kokurikuler). Sel yang dikosongkan akan menghapus isinya. Jangan mengubah NIS, identitas kelas, maupun urutan kolom.';
$sheet->setCellValue('A5', $catatan);
$sheet->mergeCells("A5:{$lastCol}5");
$sheet->getStyle('A5')->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('C00000');
$sheet->getStyle('A5')->getAlignment()->setWrapText(true);
$sheet->getRowDimension(5)->setRowHeight(30);

// Header tabel
$headerRow = 7;
foreach ($headers as $i => $h) {
    $sheet->setCellValueExplicit(chr(ord('A') + $i) . $headerRow, $h, DataType::TYPE_STRING);
}
$sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")->applyFromArray([
    'font' => ['bold' => true],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D5EBFE']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
]);

// Data siswa. Semua nilai ditulis sebagai TEKS (mencegah isi yang diawali "=" menjadi rumus Excel).
$row = $headerRow + 1;
foreach ($siswa as $i => $s) {
    $vals = [(string) ($i + 1), $s['NIS'], $s['NAMA_SISWA']];
    if ($adaKokurikuler) {
        $vals[] = (string) ($s['KOKURIKULER'] ?? '');
    }
    $vals[] = (string) ($s['CATATAN_WALI_KELAS'] ?? '');
    foreach ($vals as $c => $v) {
        $sheet->setCellValueExplicit(chr(ord('A') + $c) . $row, $v, DataType::TYPE_STRING);
    }
    $row++;
}
$lastRow = max($headerRow, $row - 1);

if (count($siswa) === 0) {
    $sheet->setCellValue('A' . ($headerRow + 1), '-- Data siswa tidak ditemukan --');
} else {
    $range = "A{$headerRow}:{$lastCol}{$lastRow}";
    $sheet->getStyle($range)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle("A" . ($headerRow + 1) . ":C{$lastRow}")->getFill()
          ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('EEEEEE');
    $sheet->getStyle("A" . ($headerRow + 1) . ":{$lastCol}{$lastRow}")->getAlignment()
          ->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);
    // Kolom yang boleh diubah tidak dikunci
    foreach ($editCols as $col) {
        $sheet->getStyle("{$col}" . ($headerRow + 1) . ":{$col}{$lastRow}")->getProtection()
              ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);
    }
}

// Lebar kolom
$sheet->getColumnDimension('A')->setWidth(6);
$sheet->getColumnDimension('B')->setWidth(16);
$sheet->getColumnDimension('C')->setWidth(34);
foreach ($editCols as $col) {
    $sheet->getColumnDimension($col)->setWidth(55);
}

// Proteksi lembar (tanpa password): mencegah NIS / identitas terubah tanpa sengaja,
// tetapi tetap mengizinkan pengaturan lebar kolom & tinggi baris.
$protection = $sheet->getProtection();
$protection->setSheet(true);
$protection->setFormatColumns(false);
$protection->setFormatRows(false);
$protection->setFormatCells(false);

$sheet->freezePane('A' . ($headerRow + 1));

$namaFile = 'Kokurikuler_Catatan_' . preg_replace('/[^A-Za-z0-9._-]/', '_', "{$v_kelas}_{$v_tahun}_{$v_semester}") . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $namaFile . '"');
header('Cache-Control: max-age=0');

(new Xlsx($spreadsheet))->save('php://output');
exit;
