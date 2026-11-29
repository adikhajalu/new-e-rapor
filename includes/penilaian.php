<?php
/*
 * Aturan bisnis penilaian yang dipakai bersama oleh beberapa endpoint.
 */

/**
 * True jika jadwal pengisian nilai untuk tahun pelajaran & semester tsb sedang dibuka
 * (hari ini berada di antara TGL_AWAL dan TGL_AKHIR pada tb_jadwal_penilaian).
 */
function jadwal_penilaian_terbuka(mysqli $db, string $tahunPelajaran, string $semester): bool
{
    return db_count(
        $db,
        "SELECT COUNT(1) FROM tb_jadwal_penilaian
          WHERE CURDATE() BETWEEN TGL_AWAL AND TGL_AKHIR
            AND TAHUN_PELAJARAN = ? AND SEMESTER = ?",
        [$tahunPelajaran, $semester]
    ) > 0;
}

/** Hentikan request (JSON) bila jadwal pengisian nilai belum dibuka / sudah ditutup. */
function require_jadwal_penilaian(mysqli $db, string $tahunPelajaran, string $semester): void
{
    if (!jadwal_penilaian_terbuka($db, $tahunPelajaran, $semester)) {
        json_fail("Jadwal Penilaian dengan Tahun Ajaran $tahunPelajaran dan Semester $semester belum dimulai atau sudah ditutup.");
    }
}

/** Format nama kelas: tingkat (X, XI, XII, XIII) + "." + lokal bilangan bulat positif 1-99, mis. "XI.3". */
function kelas_format_valid(string $kelas): bool
{
    return (bool) preg_match('/^(X|XI|XII|XIII)\.[1-9][0-9]?$/', $kelas);
}

/** Hentikan request (JSON) bila format kelas tidak valid. */
function require_kelas_format(string $kelas): void
{
    if (!kelas_format_valid($kelas)) {
        json_fail('Kelas tidak valid. Lokal harus berupa angka bulat positif (1-99), contoh: X.1');
    }
}

/** Kelas XIII tidak memiliki kokurikuler (sesuai tampilan rapor). */
function kelas_punya_kokurikuler(string $kelas): bool
{
    return strncasecmp($kelas, 'XIII', 4) !== 0;
}

/** Normalisasi teks catatan: baris baru seragam (\n) dan tanpa spasi di awal/akhir. */
function normalisasi_teks_catatan($value): string
{
    return trim(str_replace(["\r\n", "\r"], "\n", (string) ($value ?? '')));
}

/**
 * Ringkasan data upload (tabel *_temp) milik satu petugas: total, valid, invalid.
 * Dihitung dari SELURUH data upload petugas tsb, tidak terpengaruh filter tampilan.
 */
function ringkasan_upload_temp(mysqli $db, string $tabel, string $petugas): array
{
    $tabelDiizinkan = [
        'tb_penilaian_temp', 'tb_penilaian_exr_temp', 'tb_absensi_siswa_temp', 'tb_pkl_temp',
        'tb_siswa_temp', 'tb_mapel_temp', 'tb_guru_mapel_temp', 'tb_wali_kelas_temp',
    ];
    if (!in_array($tabel, $tabelDiizinkan, true)) {
        throw new InvalidArgumentException("Tabel ringkasan tidak dikenal: $tabel");
    }
    $row = db_fetch_one(
        $db,
        "SELECT COUNT(*) AS TOTAL,
                COALESCE(SUM(STATUS_VALID = 'Y'), 0) AS VALID
           FROM $tabel WHERE PETUGAS_REKAM = ?",
        [$petugas],
        MYSQLI_ASSOC
    );
    $total = (int) ($row['TOTAL'] ?? 0);
    $valid = (int) ($row['VALID'] ?? 0);
    return ['total' => $total, 'valid' => $valid, 'invalid' => $total - $valid];
}
