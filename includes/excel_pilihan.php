<?php
/*
 * Daftar pilihan (dropdown) untuk template Excel.
 *
 * Jangan menulis daftar langsung di rumus validasi ('"a,b,c"'): Excel membatasinya 255 karakter,
 * dan bila lebih, Excel menganggap file rusak lalu MEMBUANG validasinya ("Removed Feature: Data
 * validation"). Isi daftar juga tidak boleh mengandung koma/tanda kutip.
 * Sebagai gantinya daftar ditulis ke sheet tersembunyi "Daftar" dan validasi merujuk ke range sel.
 */

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

const EXCEL_SHEET_DAFTAR = 'Daftar';

/**
 * Tulis $items ke kolom berikutnya di sheet "Daftar" (dibuat & disembunyikan bila belum ada).
 * @return string rumus range untuk DataValidation, mis. 'Daftar'!$A$1:$A$25
 */
function excel_daftar_pilihan(Spreadsheet $ss, array $items, string $kosong = '-- Belum ada data --'): string
{
    $daftar = $ss->getSheetByName(EXCEL_SHEET_DAFTAR);
    if ($daftar === null) {
        $daftar = new Worksheet($ss, EXCEL_SHEET_DAFTAR);
        $ss->addSheet($daftar);
        $daftar->setSheetState(Worksheet::SHEETSTATE_VERYHIDDEN); // tidak bisa ditampilkan dari menu Excel
        $daftar->getProtection()->setSheet(true);
    }

    // Kolom berikutnya yang masih kosong (satu kolom per daftar).
    $kolomKe = 1;
    while ($daftar->getCellByColumnAndRow($kolomKe, 1)->getValue() !== null) {
        $kolomKe++;
    }
    $kolom = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($kolomKe);

    $items = array_values(array_filter(array_map('strval', $items), fn($v) => $v !== ''));
    if (!$items) {
        $items = [$kosong];
    }
    foreach ($items as $i => $v) {
        $daftar->setCellValueExplicit($kolom . ($i + 1), $v, DataType::TYPE_STRING);
    }
    return "'" . EXCEL_SHEET_DAFTAR . "'!\$$kolom\$1:\$$kolom\$" . count($items);
}

/** Validasi dropdown standar yang merujuk ke range dari excel_daftar_pilihan(). */
function excel_validasi_daftar(string $range): DataValidation
{
    $v = new DataValidation();
    $v->setType(DataValidation::TYPE_LIST);
    $v->setErrorStyle(DataValidation::STYLE_STOP);
    $v->setAllowBlank(true);
    $v->setShowDropDown(true);
    $v->setFormula1($range);
    return $v;
}
