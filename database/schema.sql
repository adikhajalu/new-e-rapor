
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_absensi_siswa` (
  `NIS` varchar(50) NOT NULL,
  `NAMA_SISWA` varchar(100) NOT NULL,
  `KEHADIRAN` int(11) NOT NULL DEFAULT 0,
  `SAKIT` int(11) NOT NULL DEFAULT 0,
  `IZIN` int(11) NOT NULL DEFAULT 0,
  `TANPA_KETERANGAN` int(11) NOT NULL DEFAULT 0,
  `KELAS` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  PRIMARY KEY (`NIS`,`KELAS`,`TAHUN_PELAJARAN`,`SEMESTER`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_absensi_siswa_temp` (
  `NIS` varchar(50) NOT NULL,
  `NAMA_SISWA` varchar(100) NOT NULL,
  `KEHADIRAN` int(11) NOT NULL DEFAULT 0,
  `SAKIT` int(11) NOT NULL DEFAULT 0,
  `IZIN` int(11) NOT NULL DEFAULT 0,
  `TANPA_KETERANGAN` int(11) NOT NULL DEFAULT 0,
  `KELAS` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `STATUS_VALID` varchar(50) DEFAULT 'T',
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  KEY `IDX_TB_ABSENSI_SISWA_TEMP` (`NIS`,`KELAS`,`TAHUN_PELAJARAN`,`SEMESTER`,`PETUGAS_REKAM`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_ekstrakurikuler` (
  `ID_EKSTRAKURIKULER` varchar(15) NOT NULL,
  `ID_EKSTRAKURIKULER_SEMESTER` varchar(15) NOT NULL,
  `NAMA_EKSTRAKURIKULER` varchar(100) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(100) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(100) DEFAULT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  PRIMARY KEY (`ID_EKSTRAKURIKULER`,`ID_EKSTRAKURIKULER_SEMESTER`) USING BTREE,
  UNIQUE KEY `UN1_EKSTRAKURIKULER` (`NAMA_EKSTRAKURIKULER`,`TAHUN_PELAJARAN`,`SEMESTER`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_guru_mapel` (
  `NIP` varchar(50) NOT NULL,
  `ID_MAPEL` varchar(15) NOT NULL,
  `ID_MAPEL_SEMESTER` varchar(15) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `TGL_REKAM` datetime NOT NULL,
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID_MAPEL`,`ID_MAPEL_SEMESTER`,`KELAS`) USING BTREE,
  KEY `IDX_TB_GURU_MAPEL` (`ID_MAPEL`,`ID_MAPEL_SEMESTER`,`KELAS`) USING BTREE,
  KEY `FK_NIP_GURU_MAPEL` (`NIP`),
  CONSTRAINT `FK_NIP_GURU_MAPEL` FOREIGN KEY (`NIP`) REFERENCES `tb_user` (`NIP`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_guru_mapel_temp` (
  `NIP` varchar(50) NOT NULL,
  `ID_MAPEL` varchar(15) NOT NULL,
  `ID_MAPEL_SEMESTER` varchar(15) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `TGL_REKAM` datetime NOT NULL,
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `STATUS_VALID` varchar(1) NOT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  KEY `IDX_TB_GURU_MAPEL` (`NIP`,`ID_MAPEL`,`ID_MAPEL_SEMESTER`,`KELAS`,`PETUGAS_REKAM`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_jadwal_penilaian` (
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `NO_URUT` int(11) NOT NULL,
  `TGL_AWAL` date NOT NULL,
  `TGL_AKHIR` date NOT NULL,
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_REKAM` datetime NOT NULL,
  PRIMARY KEY (`TAHUN_PELAJARAN`,`SEMESTER`,`NO_URUT`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_kategori_mapel` (
  `ID_KATEGORI_MAPEL` varchar(15) NOT NULL,
  `NO_URUT` int(11) NOT NULL AUTO_INCREMENT,
  `NAMA_KATEGORI_MAPEL` varchar(100) NOT NULL,
  `TAHUN_PELAJARAN` varchar(50) NOT NULL,
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(20) NOT NULL,
  PRIMARY KEY (`ID_KATEGORI_MAPEL`),
  UNIQUE KEY `UNQ_NO_URUT` (`NO_URUT`) USING BTREE,
  KEY `IDX_TB_KATEGORI_MAPEL` (`ID_KATEGORI_MAPEL`,`NO_URUT`,`TAHUN_PELAJARAN`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_mapel` (
  `ID_MAPEL` varchar(15) NOT NULL,
  `ID_MAPEL_SEMESTER` varchar(15) NOT NULL,
  `NAMA_MAPEL` varchar(100) NOT NULL,
  `ID_KATEGORI_MAPEL` varchar(15) NOT NULL,
  `ID_SUB_KATEGORI_MAPEL` varchar(15) DEFAULT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `TGL_REKAM` datetime NOT NULL,
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  PRIMARY KEY (`ID_MAPEL`,`ID_MAPEL_SEMESTER`) USING BTREE,
  UNIQUE KEY `UN1_MAPEL` (`NAMA_MAPEL`,`SEMESTER`,`TAHUN_PELAJARAN`) USING BTREE,
  UNIQUE KEY `IDX_TB_MAPEL` (`ID_MAPEL`,`ID_MAPEL_SEMESTER`,`ID_KATEGORI_MAPEL`,`ID_SUB_KATEGORI_MAPEL`),
  KEY `FK_KATEGORI_MAPEL2` (`ID_KATEGORI_MAPEL`),
  KEY `FK_SUBKATEGORI_MAPEL2` (`ID_SUB_KATEGORI_MAPEL`),
  CONSTRAINT `FK_KATEGORI_MAPEL2` FOREIGN KEY (`ID_KATEGORI_MAPEL`) REFERENCES `tb_kategori_mapel` (`ID_KATEGORI_MAPEL`),
  CONSTRAINT `FK_SUBKATEGORI_MAPEL2` FOREIGN KEY (`ID_SUB_KATEGORI_MAPEL`) REFERENCES `tb_sub_kategori_mapel` (`ID_SUB_KATEGORI_MAPEL`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_mapel_temp` (
  `NAMA_MAPEL` varchar(100) NOT NULL,
  `ID_KATEGORI_MAPEL` varchar(15) NOT NULL,
  `ID_SUB_KATEGORI_MAPEL` varchar(15) DEFAULT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `TGL_REKAM` datetime NOT NULL,
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `STATUS_VALID` varchar(5) NOT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  KEY `NAMA_MAPEL` (`NAMA_MAPEL`,`SEMESTER`,`TAHUN_PELAJARAN`,`PETUGAS_REKAM`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_penilaian` (
  `ID_MAPEL` varchar(15) NOT NULL,
  `ID_MAPEL_SEMESTER` varchar(15) NOT NULL,
  `NIS` varchar(50) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `NIP_GURU` varchar(50) NOT NULL,
  `NILAI_AKHIR` float NOT NULL,
  `CP_PLUS` varchar(4000) NOT NULL,
  `CP_MIN` varchar(4000) NOT NULL,
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  PRIMARY KEY (`ID_MAPEL`,`ID_MAPEL_SEMESTER`,`NIS`,`KELAS`,`TAHUN_PELAJARAN`) USING BTREE,
  KEY `FK_SISWA` (`NIS`),
  KEY `FK_WALI_KELAS` (`NIP_GURU`),
  CONSTRAINT `FK_MAPEL` FOREIGN KEY (`ID_MAPEL`, `ID_MAPEL_SEMESTER`) REFERENCES `tb_mapel` (`ID_MAPEL`, `ID_MAPEL_SEMESTER`),
  CONSTRAINT `FK_SISWA` FOREIGN KEY (`NIS`) REFERENCES `tb_siswa` (`NIS`),
  CONSTRAINT `FK_WALI_KELAS` FOREIGN KEY (`NIP_GURU`) REFERENCES `tb_user` (`NIP`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_penilaian_exr` (
  `ID_EKSTRAKURIKULER` varchar(15) NOT NULL,
  `NIS` varchar(50) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `NILAI_AKHIR` varchar(20) NOT NULL,
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  PRIMARY KEY (`ID_EKSTRAKURIKULER`,`NIS`,`KELAS`,`SEMESTER`,`TAHUN_PELAJARAN`) USING BTREE,
  KEY `FK_SISWA_EXR` (`NIS`),
  CONSTRAINT `FK_ESKUL` FOREIGN KEY (`ID_EKSTRAKURIKULER`) REFERENCES `tb_ekstrakurikuler` (`ID_EKSTRAKURIKULER`),
  CONSTRAINT `FK_SISWA_EXR` FOREIGN KEY (`NIS`) REFERENCES `tb_siswa` (`NIS`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_penilaian_exr_temp` (
  `ID_EKSTRAKURIKULER` varchar(15) NOT NULL,
  `NIS` varchar(50) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `NILAI_AKHIR` varchar(20) NOT NULL,
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `STATUS_VALID` varchar(5) DEFAULT 'T',
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  KEY `IDX_TB_PENILAIAN_EXR_TEMP` (`ID_EKSTRAKURIKULER`,`NIS`,`KELAS`,`SEMESTER`,`TAHUN_PELAJARAN`,`PETUGAS_REKAM`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_penilaian_temp` (
  `ID_MAPEL` varchar(15) NOT NULL,
  `ID_MAPEL_SEMESTER` varchar(15) NOT NULL,
  `NIS` varchar(50) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `NIP_GURU` varchar(50) NOT NULL,
  `NAMA_SISWA` varchar(150) NOT NULL,
  `NILAI_AKHIR` float NOT NULL,
  `CP_PLUS` varchar(4000) NOT NULL,
  `CP_MIN` varchar(4000) NOT NULL,
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `STATUS_VALID` varchar(2) DEFAULT 'T',
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  KEY `IDX_TB_SISWA_TEMP` (`ID_MAPEL`,`NIS`,`SEMESTER`,`TAHUN_PELAJARAN`,`KELAS`,`PETUGAS_REKAM`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_pkl` (
  `NIS` varchar(50) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `MITRA_DU_DI` varchar(150) NOT NULL,
  `LOKASI` varchar(150) NOT NULL,
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_REKAM` datetime NOT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  PRIMARY KEY (`NIS`,`KELAS`,`SEMESTER`,`TAHUN_PELAJARAN`,`MITRA_DU_DI`) USING BTREE,
  KEY `FK_PKL` (`NIS`,`SEMESTER`,`TAHUN_PELAJARAN`,`KELAS`),
  KEY `IDX_NIS` (`NIS`,`KELAS`,`SEMESTER`,`TAHUN_PELAJARAN`,`MITRA_DU_DI`,`LOKASI`) USING BTREE,
  CONSTRAINT `FK_PKL` FOREIGN KEY (`NIS`, `SEMESTER`, `TAHUN_PELAJARAN`, `KELAS`) REFERENCES `tb_siswa` (`NIS`, `SEMESTER`, `TAHUN_PELAJARAN`, `KELAS`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_pkl_temp` (
  `NIS` varchar(50) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `MITRA_DU_DI` varchar(150) NOT NULL,
  `LOKASI` varchar(150) NOT NULL,
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_REKAM` datetime NOT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `STATUS_VALID` char(1) DEFAULT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  KEY `IDX_PKL_TEMP` (`NIS`,`KELAS`,`SEMESTER`,`TAHUN_PELAJARAN`,`MITRA_DU_DI`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_siswa` (
  `NIS` varchar(50) NOT NULL,
  `NAMA_SISWA` varchar(150) NOT NULL,
  `ALAMAT` varchar(4000) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `CATATAN_WALI_KELAS` varchar(4000) DEFAULT NULL,
  `KOKURIKULER` varchar(4000) DEFAULT NULL,
  `STATUS_KOMPETENSI_LSP` varchar(2) NOT NULL DEFAULT 'Y',
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  PRIMARY KEY (`NIS`,`SEMESTER`,`TAHUN_PELAJARAN`,`KELAS`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_siswa_temp` (
  `NIS` varchar(50) NOT NULL,
  `NAMA_SISWA` varchar(150) NOT NULL,
  `ALAMAT` varchar(4000) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `SEMESTER` varchar(10) NOT NULL,
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `STATUS_VALID` varchar(5) NOT NULL DEFAULT 'T',
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  KEY `IDX_TB_SISWA_TEMP` (`NIS`,`SEMESTER`,`TAHUN_PELAJARAN`,`KELAS`,`PETUGAS_REKAM`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_sub_kategori_mapel` (
  `ID_SUB_KATEGORI_MAPEL` varchar(15) NOT NULL,
  `NAMA_SUB_KATEGORI_MAPEL` varchar(100) NOT NULL,
  `ID_KATEGORI_MAPEL` varchar(15) NOT NULL,
  `TGL_REKAM` datetime NOT NULL DEFAULT current_timestamp(),
  `PETUGAS_REKAM` varchar(100) NOT NULL,
  PRIMARY KEY (`ID_SUB_KATEGORI_MAPEL`),
  KEY `FK_KATEGORI_MAPEL` (`ID_KATEGORI_MAPEL`),
  CONSTRAINT `FK_KATEGORI_MAPEL` FOREIGN KEY (`ID_KATEGORI_MAPEL`) REFERENCES `tb_kategori_mapel` (`ID_KATEGORI_MAPEL`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_user` (
  `NIP` varchar(50) NOT NULL,
  `NAMA` varchar(150) NOT NULL,
  `POSISI_JABATAN` varchar(150) NOT NULL,
  `STATUS_KEPALA_SEKOLAH` varchar(5) NOT NULL DEFAULT 'T',
  `STATUS_GURU` varchar(5) NOT NULL DEFAULT 'T',
  `STATUS_KESISWAAN` varchar(5) NOT NULL DEFAULT 'T',
  `STATUS_KURIKULUM` varchar(5) NOT NULL DEFAULT 'T',
  `STATUS_AKTIF` varchar(5) NOT NULL DEFAULT 'T',
  `STATUS_ADMIN` varchar(5) NOT NULL DEFAULT 'T',
  `PASSWORD` varchar(100) NOT NULL,
  `TGL_REKAM` datetime NOT NULL,
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  PRIMARY KEY (`NIP`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_wali_kelas` (
  `NIP` varchar(50) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `PIC_KOKURIKULER` varchar(50) NOT NULL,
  `KETERANGAN` varchar(1000) DEFAULT NULL,
  `TGL_REKAM` datetime NOT NULL,
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `TGL_UBAH` datetime DEFAULT NULL,
  `PETUGAS_UBAH` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`NIP`,`KELAS`,`TAHUN_PELAJARAN`) USING BTREE,
  UNIQUE KEY `UN_TB_WALI_KELAS` (`KELAS`,`TAHUN_PELAJARAN`),
  KEY `IDX_TB_WALI_KELAS` (`NIP`,`KELAS`,`TAHUN_PELAJARAN`) USING BTREE,
  CONSTRAINT `FK_WALI_KELASS` FOREIGN KEY (`NIP`) REFERENCES `tb_user` (`NIP`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_wali_kelas_temp` (
  `NIP` varchar(50) NOT NULL,
  `KELAS` varchar(10) NOT NULL,
  `TAHUN_PELAJARAN` varchar(10) NOT NULL,
  `PIC_KOKURIKULER` varchar(50) NOT NULL,
  `TGL_REKAM` datetime NOT NULL,
  `PETUGAS_REKAM` varchar(50) NOT NULL,
  `STATUS_VALID` varchar(2) NOT NULL,
  `KETERANGAN` varchar(4000) DEFAULT NULL,
  KEY `IDX_TB_WALI_KELAS` (`NIP`,`KELAS`,`TAHUN_PELAJARAN`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

