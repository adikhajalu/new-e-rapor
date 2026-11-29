<?php
// Partial: hanya boleh di-include oleh print_rapor_massal.php.
if (!defined('ERAPOR_PRINT_MASSAL')) {
    http_response_code(403);
    exit('Akses ditolak.');
}
?>
<div class="page">
    <header>
        <img src="../assets/images/logo-kemenprin.png" alt="Logo" width="160px">
        <div class="kop">
        <h2>SEKOLAH MENENGAH KEJURUAN - SMAK PADANG</h2>
        <p>Jl. Alai Pauh V Kel. Kapalo Koto Kec. Pauh - Telp. (0751) 777703, Fax. (0751) 777702</p>
        <p><strong><h2>P A D A N G</h2></strong></p>
        </div>
    </header>
    <center><h3>LAPORAN HASIL BELAJAR</h3></center>
    <?php
        $bulan = [
                    1 => "Januari",
                    "Februari",
                    "Maret",
                    "April",
                    "Mei",
                    "Juni",
                    "Juli",
                    "Agustus",
                    "September",
                    "Oktober",
                    "November",
                    "Desember"
                ];

        $v_filter_siswa     = " AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? "; $v_filter_siswa_params = [$v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester];
        $query_detil_siswa  = "SELECT B.*, 
                             (SELECT A1.NIP FROM tb_wali_kelas A1 WHERE A1.TAHUN_PELAJARAN = ? AND A1.KELAS = ? LIMIT 1) NIP_WALI_KELAS,
                             (SELECT (SELECT A1.NAMA FROM tb_user A1 WHERE A1.NIP = A.NIP LIMIT 1) FROM tb_wali_kelas A WHERE A.KELAS = B.KELAS AND A.TAHUN_PELAJARAN = B.TAHUN_PELAJARAN LIMIT 1) NAMA_WALI_KELAS,
                              (
                                SELECT COUNT(1) CNT 
                                FROM (
                                SELECT NILAI.ID_MAPEL, SUM(NILAI.NILAI_AKHIR) JUMLAH_NILAI, COUNT(1) JUMLAH_MAPEL_SEMESTER
                                FROM tb_penilaian NILAI
                                WHERE NILAI.NIS = ?
                                        AND NILAI.KELAS = ?
                                        AND NILAI.TAHUN_PELAJARAN = ?
                                        AND EXISTS (
                                        SELECT 1 FROM tb_mapel MPL
                                        WHERE MPL.ID_MAPEL = NILAI.ID_MAPEL AND MPL.ID_KATEGORI_MAPEL IN (SELECT X.ID_KATEGORI_MAPEL FROM tb_kategori_mapel X WHERE X.TAHUN_PELAJARAN = ? AND X.NAMA_KATEGORI_MAPEL NOT LIKE '%KEJURUAN%')
                                        ) 
                                        GROUP BY NILAI.ID_MAPEL
                                ) Z
                                WHERE (Z.JUMLAH_NILAI/Z.JUMLAH_MAPEL_SEMESTER) < 80
                              ) AS JML_NILAI_UMUM_TIDAK_LULUS,
                              (
                                SELECT COUNT(1) CNT 
                                FROM (
                                SELECT NILAI.ID_MAPEL, SUM(NILAI.NILAI_AKHIR) JUMLAH_NILAI, COUNT(1) JUMLAH_MAPEL_SEMESTER
                                FROM tb_penilaian NILAI
                                WHERE NILAI.NIS = ?
                                        AND NILAI.KELAS = ?
                                        AND NILAI.TAHUN_PELAJARAN = ?
                                        AND EXISTS (
                                        SELECT 1 FROM tb_mapel MPL
                                        WHERE MPL.ID_MAPEL = NILAI.ID_MAPEL AND MPL.ID_KATEGORI_MAPEL IN (SELECT X.ID_KATEGORI_MAPEL FROM tb_kategori_mapel X WHERE X.TAHUN_PELAJARAN = ? AND X.NAMA_KATEGORI_MAPEL LIKE '%KEJURUAN%')
                                        ) 
                                        GROUP BY NILAI.ID_MAPEL
                                ) Z
                                WHERE (Z.JUMLAH_NILAI/Z.JUMLAH_MAPEL_SEMESTER) < 80
                              ) AS JML_NILAI_KEJURUAN_TIDAK_LULUS,
                              (
                                SELECT COUNT(1) CNT
                                FROM (
                                    SELECT (X.KEHADIRAN / NULLIF(X.KEHADIRAN+X.IZIN+X.TANPA_KETERANGAN+X.SAKIT, 0) * 100) RATA2_KEHADIRAN 
                                    FROM tb_absensi_siswa X
                                    WHERE 1=1
                                    AND X.NIS = ?
                                    AND X.TAHUN_PELAJARAN = ?
                                    AND X.KELAS = ?
                                ) Z 
                                WHERE 1=1
                                AND Z.RATA2_KEHADIRAN < 80
                              ) AS JML_ABSESNSI_TIDAK_LULUS,
                              (
                                SELECT COUNT(1) CNT
                                FROM (
                                    SELECT LEFT(X.NILAI_AKHIR, 1) NILAI_AKHIR FROM tb_penilaian_exr X
                                    WHERE 1=1
                                    AND X.NIS = ?
                                    AND X.TAHUN_PELAJARAN = ?
                                    AND X.KELAS = ?
                                ) Z
                                WHERE UPPER(Z.NILAI_AKHIR) NOT IN ('A','B')
                              ) AS JML_ESKUL_TIDAK_LULUS
                        FROM tb_siswa B WHERE 1=1 $v_filter_siswa"; $query_detil_siswa_params = [$v_tahun_pelajaran, $v_kelas, $v_nis, $v_kelas, $v_tahun_pelajaran, $v_tahun_pelajaran, $v_nis, $v_kelas, $v_tahun_pelajaran, $v_tahun_pelajaran, $v_nis, $v_tahun_pelajaran, $v_kelas, $v_nis, $v_tahun_pelajaran, $v_kelas, ...$v_filter_siswa_params]; // sebelumnya $v_filter (filter kelas) sehingga data diambil dari siswa pertama di kelas 

        $db_ext_siswa           = db_query($db_connect, $query_detil_siswa, $query_detil_siswa_params);
        $data_siswa             = mysqli_fetch_array($db_ext_siswa);
        $status_naik_kelas      = 'T';
        $css_tidak_naik_kelas   = 'style="text-decoration-line: line-through;"';
        $kelas_saat_ini         = '';
        $kelas_selanjutnya      = '';

        if (strpos($data_siswa['KELAS'], "X.") === 0) {
            $fase = "E";
        } else {
            $fase = "F";
        }

        if(str_starts_with($data_siswa['KELAS'], 'XIII'))
        {
            if($data_siswa['JML_NILAI_UMUM_TIDAK_LULUS'] > 2 || $data_siswa['JML_NILAI_KEJURUAN_TIDAK_LULUS'] > 0 || $data_siswa['JML_ABSESNSI_TIDAK_LULUS'] > 0 || $data_siswa['STATUS_KOMPETENSI_LSP'] == 'T')
            {
                $status_naik_kelas = 'T';
                $hasil_lulus       = "<label style='text-decoration-line: line-through;'>LULUS</label> / TIDAK LULUS";
            } 
            else 
            {
                $status_naik_kelas = 'Y';
                $hasil_lulus       = "LULUS / <label style='text-decoration-line: line-through;'>TIDAK LULUS</label>";
            }
        }
        else
        {
            if($data_siswa['JML_NILAI_UMUM_TIDAK_LULUS'] > 2 || $data_siswa['JML_NILAI_KEJURUAN_TIDAK_LULUS'] > 0 || $data_siswa['JML_ABSESNSI_TIDAK_LULUS'] > 0 || $data_siswa['JML_ESKUL_TIDAK_LULUS'] > 0)
            {
               $status_naik_kelas = 'T';
            } 
            else 
            {
                $status_naik_kelas = 'Y';
            }
        }

        if (strpos($data_siswa['KELAS'], "X.") === 0) {
            if($status_naik_kelas == 'Y') {
                $kelas_saat_ini     = "<span id='kelas-saat-ini' ".$css_tidak_naik_kelas.">X (SEPULUH)</span>";
                $kelas_selanjutnya  = "<span id='kelas-selanjutnya'>XI (SEBELAS)</span>";
            } else {
                $kelas_saat_ini     = "<span id='kelas-saat-ini'>X (SEPULUH)</span>";
                $kelas_selanjutnya  = "<span id='kelas-selanjutnya' ".$css_tidak_naik_kelas.">XI (SEBELAS)</span>";
            }
        } else if (strpos($data_siswa['KELAS'], "XI.") === 0) {
            if($status_naik_kelas == 'Y') {
                $kelas_saat_ini     = "<span id='kelas-saat-ini' ".$css_tidak_naik_kelas.">XI (SEBELAS)</span>";
                $kelas_selanjutnya  = "<span id='kelas-selanjutnya'>XII (DUA BELAS)</span>";
            } else {
                $kelas_saat_ini     = "<span id='kelas-saat-ini'>XI (SEBELAS)</span>";
                $kelas_selanjutnya  = "<span id='kelas-selanjutnya' ".$css_tidak_naik_kelas.">XII (DUA BELAS)</span>";
            }
        } else if (strpos($data_siswa['KELAS'], "XII.") === 0) {
            if($status_naik_kelas == 'Y') {
                $kelas_saat_ini     = "<span id='kelas-saat-ini' ".$css_tidak_naik_kelas.">XII (DUA BELAS)</span>";
                $kelas_selanjutnya  = "<span id='kelas-selanjutnya'>XIII (TIGA BELAS)</span>";
            } else {
                $kelas_saat_ini     = "<span id='kelas-saat-ini'>XII (DUA BELAS)</span>";
                $kelas_selanjutnya  = "<span id='kelas-selanjutnya' ".$css_tidak_naik_kelas.">XIII (TIGA BELAS)</span>";
            }
        } 
    ?>
    <table class="identitas">
        <tr>
            <td width="20%">Nama Peserta Didik</td>
            <td width="2%">:</td>
            <td><strong><span id="nama-siswa"><?=htmlspecialchars((string) ($data['NAMA_SISWA']));?></span></strong></td>
            <td width="10%">Kelas</td>
            <td width="2%">:</td>
            <td width="20%"><strong><span id="kelas"><?=htmlspecialchars((string) ($data['KELAS']));?></span></strong></td>
        </tr>
        <tr>
            <td>NIS / NISN</td>
            <td>:</td>
            <td><strong><span id="nis"><?=htmlspecialchars((string) ($data['NIS']));?></span></strong></td>
            <td>Fase</td>
            <td>:</td>
            <td><strong><span id="fase"><?=htmlspecialchars((string) ($fase));?></span></strong></td>
        </tr>
        <tr>
            <td>Nama Sekolah</td>
            <td>:</td>
            <td><strong>SMK SMAK Padang</strong></td>
            <td>Semester</td>
            <td>:</td>
            <td><strong><span id="semester"><?=htmlspecialchars((string) ($data['SEMESTER']));?></span></strong></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td><strong><span id="alamat"><?=htmlspecialchars((string) ($data['ALAMAT']));?></span></strong></td>
            <td>Tahun Ajaran</td>
            <td>:</td>
            <td><strong><span id="tahun-pelajaran"><?=htmlspecialchars((string) ($data['TAHUN_PELAJARAN']));?></span></strong></td>
        </tr>
    </table>

    <table class="nilai">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Mata Pelajaran</th>
                <th>Nilai Akhir</th>
                <th width="60%">Capaian Kompetensi</th>
            </tr>
        </thead>
        <tbody id="tb_mapel">
            <?php
                $query_list_ktg         = "SELECT DISTINCT ID_KATEGORI_MAPEL, ID_SUB_KATEGORI_MAPEL, 
                                                                (SELECT Z.NAMA_KATEGORI_MAPEL FROM tb_kategori_mapel Z WHERE Z.ID_KATEGORI_MAPEL = X.ID_KATEGORI_MAPEL) NAMA_KATEGORI_MAPEL,
                                                                (SELECT Z.NAMA_SUB_KATEGORI_MAPEL FROM tb_sub_kategori_mapel Z WHERE Z.ID_SUB_KATEGORI_MAPEL = X.ID_SUB_KATEGORI_MAPEL) NAMA_SUB_KATEGORI_MAPEL
                                                FROM (
                                                    SELECT B.*, 
                                                        (SELECT A.ID_KATEGORI_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER) ID_KATEGORI_MAPEL,
                                                        (SELECT A.ID_SUB_KATEGORI_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER) ID_SUB_KATEGORI_MAPEL
                                                    FROM tb_penilaian B WHERE 1=1 $v_filter_siswa) X ORDER BY X.ID_KATEGORI_MAPEL ASC, X.ID_SUB_KATEGORI_MAPEL ASC"; $query_list_ktg_params = [...$v_filter_siswa_params]; 

                $db_list_ktg            = db_query($db_connect, $query_list_ktg, $query_list_ktg_params);
                // Penomoran (sama dengan print_rapor.php): nomor berlanjut dalam satu kelompok (A, B, ...) dan
                // dimulai lagi dari 1 saat kelompok berganti. Mapel langsung & judul sub kategori sama-sama
                // mendapat nomor; mapel di dalam sub kategori diberi huruf a, b, c.
                $nomor_urut             = 0;
                $kategori_aktif         = null;
                if(mysqli_num_rows($db_list_ktg) > 0){
                    while ($data_list_ktg = mysqli_fetch_array($db_list_ktg))
                    {
                        if ((string) $data_list_ktg['ID_KATEGORI_MAPEL'] === '') {
                            continue; // mapel tanpa kelompok tidak dicetak (perilaku lama)
                        }

                        // Kelompok baru: cetak judulnya (juga bila kelompok hanya berisi sub kategori) & mulai nomor dari 1.
                        if ($data_list_ktg['ID_KATEGORI_MAPEL'] !== $kategori_aktif) {
                            $kategori_aktif = $data_list_ktg['ID_KATEGORI_MAPEL'];
                            $nomor_urut     = 0;
                            echo "<tr>
                                    <td class='urutan' colspan='4'><strong>. ".htmlspecialchars((string) $data_list_ktg['NAMA_KATEGORI_MAPEL'])."</strong></td>
                                  </tr>";
                        }

                        if($data_list_ktg['ID_SUB_KATEGORI_MAPEL'] == null) {

                            $v_kategori         = $data_list_ktg['ID_KATEGORI_MAPEL'];
                            $v_sub_kategori     = $data_list_ktg['ID_SUB_KATEGORI_MAPEL'];

                            $q_ketegori_non_sub = "SELECT 
                                                            (SELECT Z.NAMA_KATEGORI_MAPEL FROM tb_kategori_mapel Z WHERE Z.ID_KATEGORI_MAPEL = X.ID_KATEGORI_MAPEL) NAMA_KATEGORI_MAPEL,
                                                            (SELECT Z.NAMA_SUB_KATEGORI_MAPEL FROM tb_sub_kategori_mapel Z WHERE Z.ID_SUB_KATEGORI_MAPEL = X.ID_SUB_KATEGORI_MAPEL) NAMA_SUB_KATEGORI_MAPEL,
                                                            X.*
                                                    FROM (
                                                        SELECT B.*, 
                                                            (SELECT A.NAMA_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER) NAMA_MAPEL,
                                                            (SELECT A.ID_KATEGORI_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER) ID_KATEGORI_MAPEL,
                                                            (SELECT A.ID_SUB_KATEGORI_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER) ID_SUB_KATEGORI_MAPEL
                                                        FROM tb_penilaian B WHERE 1=1 $v_filter_siswa) X WHERE X.ID_KATEGORI_MAPEL = ? AND X.ID_SUB_KATEGORI_MAPEL IS NULL ORDER BY X.ID_KATEGORI_MAPEL ASC"; $q_ketegori_non_sub_params = [...$v_filter_siswa_params, $v_kategori];
                            $db_ext_ketegori_non_sub             = db_query($db_connect, $q_ketegori_non_sub, $q_ketegori_non_sub_params);  
                                 
                            while ($data_ketegori_non_sub = mysqli_fetch_array($db_ext_ketegori_non_sub)) {
                                if($data_list_ktg['ID_KATEGORI_MAPEL'] == $data_ketegori_non_sub['ID_KATEGORI_MAPEL']) {
                                    $nomor_urut = $nomor_urut + 1;
                                    echo "<tr>
                                            <td rowspan='2'>".$nomor_urut."</td>
                                            <td rowspan='2'>".htmlspecialchars((string) $data_ketegori_non_sub['NAMA_MAPEL'])."</td>
                                            <td rowspan='2'>".htmlspecialchars((string) $data_ketegori_non_sub['NILAI_AKHIR'])."</td>
                                            <td>".htmlspecialchars((string) $data_ketegori_non_sub['CP_PLUS'])."</td>
                                         </tr>
                                         <tr>
                                            <td>".htmlspecialchars((string) $data_ketegori_non_sub['CP_MIN'])."</td>
                                         </tr>";
                                }
                            }
                        }

                        else {

                            $v_kategori         = $data_list_ktg['ID_KATEGORI_MAPEL'];
                            $v_sub_kategori     = $data_list_ktg['ID_SUB_KATEGORI_MAPEL'];

                            $nomor_urut = $nomor_urut + 1;
                            echo "<tr>
                                    <td>".$nomor_urut."</td>
                                    <td colspan='3'>".htmlspecialchars((string) $data_list_ktg['NAMA_SUB_KATEGORI_MAPEL'])."</td>
                                 </tr>";

                            
                            $q_ketegori_sub = "SELECT 
                                                        (SELECT Z.NAMA_KATEGORI_MAPEL FROM tb_kategori_mapel Z WHERE Z.ID_KATEGORI_MAPEL = X.ID_KATEGORI_MAPEL) NAMA_KATEGORI_MAPEL,
                                                        (SELECT Z.NAMA_SUB_KATEGORI_MAPEL FROM tb_sub_kategori_mapel Z WHERE Z.ID_SUB_KATEGORI_MAPEL = X.ID_SUB_KATEGORI_MAPEL) NAMA_SUB_KATEGORI_MAPEL,
                                                        X.*
                                                FROM (
                                                    SELECT B.*, 
                                                        (SELECT A.NAMA_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER) NAMA_MAPEL,
                                                        (SELECT A.ID_KATEGORI_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER) ID_KATEGORI_MAPEL,
                                                        (SELECT A.ID_SUB_KATEGORI_MAPEL FROM tb_mapel A WHERE A.ID_MAPEL = B.ID_MAPEL AND A.SEMESTER = B.SEMESTER) ID_SUB_KATEGORI_MAPEL
                                                    FROM tb_penilaian B WHERE 1=1 $v_filter_siswa) X WHERE X.ID_KATEGORI_MAPEL = ? AND X.ID_SUB_KATEGORI_MAPEL = ? ORDER BY X.ID_KATEGORI_MAPEL ASC, X.ID_SUB_KATEGORI_MAPEL ASC"; $q_ketegori_sub_params = [...$v_filter_siswa_params, $v_kategori, $v_sub_kategori];
                            $db_ext_ketegori_sub             = db_query($db_connect, $q_ketegori_sub, $q_ketegori_sub_params); 
                            $urut_abjad = 0;    
                            while ($data_ketegori_sub = mysqli_fetch_array($db_ext_ketegori_sub)) {
                                // Huruf a, b, c per sub kategori; nomor utama TIDAK direset di sini
                                // (dulu direset ke 1 sehingga sub kategori berikutnya bernomor 2).
                                $urut_abjad = $urut_abjad + 1;

                                echo "
                                        <tr>
                                            <td rowspan='2'></td>
                                            <td rowspan='2'><ol type='a' start='".$urut_abjad."' style='margin-left:-30px'><li>".htmlspecialchars((string) $data_ketegori_sub['NAMA_MAPEL'])."</li></ol></td>
                                            <td rowspan='2'>".htmlspecialchars((string) $data_ketegori_sub['NILAI_AKHIR'])."</td>
                                            <td>".htmlspecialchars((string) $data_ketegori_sub['CP_PLUS'])."</td>
                                        </tr>
                                        <tr>
                                            <td>".htmlspecialchars((string) $data_ketegori_sub['CP_MIN'])."</td>
                                        </tr>
                                        ";

                            }
                            
                        }
                            
                    }
                }
            ?>
        </tbody>
        <!-- Tambahkan baris lain sesuai kebutuhan -->
    </table>

    <?php
        if (!str_starts_with($v_kelas, "XIII.")) 
        {
    ?>
    <table class="kokurikuler">
        <thead>
            <tr>
                <th>Kokurikuler</th>
            </tr>
        </thead>
        <tbody id="tb_kokurikuler">
            <tr>
                <td style='text-align:center;'><br><?=htmlspecialchars((string) ($data['KOKURIKULER']));?><br><br></td>
            </tr>
        </tbody>
    </table>
    <?php 
    }
    else
    {
    ?>
    
    <label><strong>C. Praktik Kerja Lapangan</strong></label>
    <table class="pkl">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Mitra DU/DI</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody id="tb_pkl">
            <?php

                $query_exr       = "SELECT 
                                            B.* FROM tb_pkl B WHERE 1=1 $v_filter_siswa"; $query_exr_params = [...$v_filter_siswa_params]; 

                $db_exr             = db_query($db_connect, $query_exr, $query_exr_params);

                if(mysqli_num_rows($db_exr) > 0){
                    $v_nomor = 1;
                    while ($data_exr = mysqli_fetch_array($db_exr)) 
                    {
                        echo "<tr>
                                <td>".$v_nomor."</td>
                                <td>".htmlspecialchars((string) $data_exr['MITRA_DU_DI'])."</td>
                                <td>".htmlspecialchars((string) $data_exr['LOKASI'])."</td>
                            </tr>";
                        
                        $v_nomor++;
                    }
                } 
            ?>
        </tbody>
    </table>

    <?php
    }

        $query_exr       = "SELECT ROW_NUMBER() OVER (ORDER BY B.ID_EKSTRAKURIKULER DESC, B.ID_EKSTRAKURIKULER DESC) AS NOMOR, 
                                    B.*, (SELECT A.NAMA_EKSTRAKURIKULER FROM tb_ekstrakurikuler A WHERE A.ID_EKSTRAKURIKULER = B.ID_EKSTRAKURIKULER AND A.SEMESTER = B.SEMESTER) NAMA_EKSTRAKURIKULER FROM tb_penilaian_exr B WHERE 1=1 $v_filter_siswa"; $query_exr_params = [...$v_filter_siswa_params]; 

        $db_exr             = db_query($db_connect, $query_exr, $query_exr_params);

        if(mysqli_num_rows($db_exr) > 0){
    ?>
    <table class="ekstrakurikuler">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Kegiatan Ekstrakurikuler</th>
                <th width="60%">Keterangan</th>
            </tr>
        </thead>
        <tbody id="tb_ekstrakurikuler">
            <?php
                while ($data_exr = mysqli_fetch_array($db_exr)) 
                {
                    echo "<tr>
                            <td>".htmlspecialchars((string) $data_exr['NOMOR'])."</td>
                            <td>".htmlspecialchars((string) $data_exr['NAMA_EKSTRAKURIKULER'])."</td>
                            <td>".htmlspecialchars((string) $data_exr['NILAI_AKHIR'])."</td>
                        </tr>";
                }
            ?>
        </tbody>
    </table>
    <?php } ?>

    <div style="display: flex; gap: 12px; align-items: flex-start;">
        <table class="absensi" style="flex: 1;">
            <thead>
                <tr>
                    <th colspan="3">KETIDAKHADIRAN</th>
            </thead>
            <tbody id="tb_absensi_siswa">
                <?php
                    $query_abs_sis  = "SELECT B.* FROM tb_absensi_siswa B WHERE 1=1 $v_filter_siswa"; $query_abs_sis_params = [...$v_filter_siswa_params]; 

                    $db_abs_sis     = db_query($db_connect, $query_abs_sis, $query_abs_sis_params);
                    $data_abs_sis   = mysqli_fetch_array($db_abs_sis);
                ?>
                <tr>
                    <td width='50%'>Sakit</td>
                    <td width='1%'>:</td>
                    <td><?=htmlspecialchars((string) (isset($data_abs_sis['SAKIT']) ? $data_abs_sis['SAKIT'] : '-'));?> hari</td>
                </tr>
                <tr>
                    <td>Izin</td>
                    <td>:</td>
                    <td><?=htmlspecialchars((string) (isset($data_abs_sis['IZIN']) ? $data_abs_sis['IZIN'] : '-'));?> hari</td>
                </tr>
                <tr>
                    <td>Tanpa Keterangan</td></td>
                    <td>:</td></td>
                    <td><?=htmlspecialchars((string) (isset($data_abs_sis['TANPA_KETERANGAN']) ? $data_abs_sis['TANPA_KETERANGAN'] : '-'));?> hari</td>
                </tr>
            </tbody>
        </table>
        <table class="catatan_wali_kelas" style="flex: 1;">
            <thead>
                <tr>
                    <th>Catatan Wali Kelas</th>
                </tr>
            </thead>
            <tbody id="tb_catatan_wali_kelas">
                <tr>
                    <td style='text-align: center; height: 63px;' ><?=htmlspecialchars((string) ($data['CATATAN_WALI_KELAS']));?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <?php
        if($data_siswa['SEMESTER'] == "Genap" && !str_starts_with($data['KELAS'], 'XIII')) {
    ?>
    <table class="keputusan_naik_kelas">
        <tr>
            <td style="text-align:center;"><br><strong>Keterangan Naik Kelas : <?php if($status_naik_kelas == 'Y'){echo 'Naik ke Kelas '.$kelas_selanjutnya;} else {echo 'Tinggal di Kelas '.$kelas_saat_ini;} ?></strong><br><br></td>
        </tr>
    </table>
    <?php
        }
    ?>

    <table class="tanggapan_ortu">
        <thead>
            <tr>
                <th>Tanggapan Orang Tua/Wali Murid</th>
            </tr>
        </thead>
        <tbody id="tb_tanggapan_ortu">
            <tr>
                <td><br><br><br></td>
            </tr>
        </tbody>
    </table>

    <?php
        if($data_siswa['SEMESTER'] == "Genap" && str_starts_with($data['KELAS'], 'XIII')) {
    ?>
    <table class="footnote">
        <tr>
            <td style="width:20%;"><strong>Diberikan di</strong></td>
            <td colspan="2"><strong>: <span id="tempat-diberikan"><?=htmlspecialchars((string) ($v_tempat));?></span></strong></td>
        </tr>
        <tr>
            <td><strong>Tanggal</strong></td>
            <?php
                $time = strtotime($v_tanggal);
                $hasil = date("j", $time) . " " . $bulan[date("n", $time)] . " " . date("Y", $time);

            ?>
            <td colspan="2"><strong>: <span id="tgl-diberikan"><?=htmlspecialchars((string) ($hasil));?></span></strong></td>
        </tr>
        <tr>
            <td><strong>Keputusan</strong></td>
            <td colspan="2"><strong>:</strong></td>
        </tr>
        <tr>
            <td colspan="3"><strong>Berdasarkan rapat kelulusan yang dilaksanakan dewan guru dan pertimbangan nilai semester 1 sampai 8, peserta didik dinyatakan :</strong> <?=htmlspecialchars((string) ($hasil_lulus));?></td>
        </tr>
    </table>

    <?php
        }
    ?>

    <br><br>
    <div class="ttd-wrapper">
        <table class="ttd">
            <tr>
                <td>Mengetahui</td>
                <td></td>
                <td><span id="tgl-cetak"><?php echo htmlspecialchars((string) ($v_tempat.", ".date("j") . " " . $bulan[date("n")] . " " . date("Y"))); ?></span></td>
            </tr>
            <tr>
                <td>Orang Tua/Wali</td>
                <td></td>
                <td>Wali Kelas</td>
            </tr>
            <tr height="80">
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>.........................................</td>
                <td></td>
                <td><u><span id="nama-wali-kelas"><?=htmlspecialchars((string) ($data_siswa['NAMA_WALI_KELAS'] ?? '..............................................'));?></span></u></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><span id="nip-wali-kelas"><?=htmlspecialchars((string) ($data_siswa['NIP_WALI_KELAS'] ?? '................................'));?></span></td>
            </tr>
            <tr>
                <td></td>
                <td>Mengetahui,</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>Kepala Sekolah</td>
                <td></td>
            </tr>
            <tr height="80">
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <?php
                // Diambil sekali untuk seluruh cetak massal (file ini di-include per siswa).
                // null bila belum ada Kepala Sekolah aktif -> tampilkan garis isian, bukan warning PHP.
                if (!isset($data_kepsek_cetak)) {
                    $data_kepsek_cetak = db_fetch_one($db_connect,
                        "SELECT B.NIP, B.NAMA FROM tb_user B WHERE B.STATUS_KEPALA_SEKOLAH = 'Y' AND B.STATUS_AKTIF = 'Y' LIMIT 1") ?: [];
                }
            ?>
            <tr>
                <td></td>
                <td><u><span id="nama-kepsek"><?=htmlspecialchars((string) ($data_kepsek_cetak['NAMA'] ?? '..............................................'));?></span></u></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td><span id="nip-kepsek"><?=htmlspecialchars((string) ($data_kepsek_cetak['NIP'] ?? '................................'));?></span></td>
                <td></td>
            </tr>
        </table>
    </div>
</div>
