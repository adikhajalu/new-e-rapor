-- Migrasi 002: beri nilai DEFAULT '' pada kolom NOT NULL yang tidak diisi oleh aplikasi.
--
-- Latar belakang: beberapa INSERT di aplikasi tidak menyertakan kolom berikut. Di server tanpa
-- mode ketat (STRICT_TRANS_TABLES nonaktif) MySQL/MariaDB otomatis mengisi '' sehingga berjalan,
-- tetapi di server dengan mode ketat (bawaan MySQL/MariaDB modern) INSERT tersebut GAGAL:
--   - tambah wali kelas / upload wali kelas      -> tb_wali_kelas(.PIC_KOKURIKULER), tb_wali_kelas_temp
--   - preview upload siswa                       -> tb_siswa_temp.SEMESTER
--   - preview upload mata pelajaran              -> tb_mapel_temp.SEMESTER
-- Migrasi ini menyamakan perilaku di semua mode ('' seperti saat ini). Tidak mengubah data.
--
--   mysql -u root -p db_erapor < database/migrations/002_default_kolom_wajib.sql

ALTER TABLE tb_wali_kelas      MODIFY COLUMN PIC_KOKURIKULER varchar(50) NOT NULL DEFAULT '';
ALTER TABLE tb_wali_kelas_temp MODIFY COLUMN PIC_KOKURIKULER varchar(50) NOT NULL DEFAULT '';
ALTER TABLE tb_siswa_temp      MODIFY COLUMN SEMESTER varchar(10) NOT NULL DEFAULT '';
ALTER TABLE tb_mapel_temp      MODIFY COLUMN SEMESTER varchar(10) NOT NULL DEFAULT '';
