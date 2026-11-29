-- Migrasi 001: indeks untuk mempercepat daftar, rapor, dan cetak rapor massal.
-- Aman dijalankan berulang kali (IF NOT EXISTS), tidak mengubah data.
--
--   mysql -u root -p db_erapor < database/migrations/001_indeks_performa.sql
--
-- Catatan: query aplikasi tidak lagi membungkus kolom dengan UPPER() (semua kolom
-- ber-collation utf8mb4_general_ci = case-insensitive), sehingga indeks di bawah bisa dipakai.
-- Indeks "per periode" diawali TAHUN_PELAJARAN, SEMESTER agar melayani filter
-- tahun saja, tahun+semester, maupun tahun+semester+kelas.

-- Nilai mapel: per siswa (rapor) dan per periode/kelas (daftar nilai, cetak massal)
CREATE INDEX IF NOT EXISTS IDX_PENILAIAN_SISWA   ON tb_penilaian (NIS, KELAS, TAHUN_PELAJARAN, SEMESTER);
CREATE INDEX IF NOT EXISTS IDX_PENILAIAN_PERIODE ON tb_penilaian (TAHUN_PELAJARAN, SEMESTER, KELAS);

-- Nilai ekstrakurikuler
CREATE INDEX IF NOT EXISTS IDX_PENILAIAN_EXR_SISWA   ON tb_penilaian_exr (NIS, KELAS, TAHUN_PELAJARAN, SEMESTER);
CREATE INDEX IF NOT EXISTS IDX_PENILAIAN_EXR_PERIODE ON tb_penilaian_exr (TAHUN_PELAJARAN, SEMESTER, KELAS);

-- Absensi & PKL per periode/kelas (per siswa sudah tercakup PRIMARY KEY / FK_PKL)
CREATE INDEX IF NOT EXISTS IDX_ABSENSI_PERIODE ON tb_absensi_siswa (TAHUN_PELAJARAN, SEMESTER, KELAS);
CREATE INDEX IF NOT EXISTS IDX_PKL_PERIODE     ON tb_pkl (TAHUN_PELAJARAN, SEMESTER, KELAS);

-- Siswa per periode/kelas (daftar siswa perwali, jumlah siswa per kelas, cetak massal).
-- Urutan TAHUN, KELAS, SEMESTER: banyak query memfilter tahun+kelas tanpa semester.
CREATE INDEX IF NOT EXISTS IDX_SISWA_PERIODE ON tb_siswa (TAHUN_PELAJARAN, KELAS, SEMESTER);

-- Hak akses guru mapel (EXISTS di daftar nilai)
CREATE INDEX IF NOT EXISTS IDX_GURU_MAPEL_NIP ON tb_guru_mapel (NIP, ID_MAPEL_SEMESTER, KELAS, TAHUN_PELAJARAN);

ANALYZE TABLE tb_penilaian, tb_penilaian_exr, tb_absensi_siswa, tb_pkl, tb_siswa, tb_guru_mapel;
