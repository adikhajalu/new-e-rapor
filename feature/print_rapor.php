<?php
include_once '../includes/session.php';
require_role('GURU');
$datasent   = isset($_GET['datasent']) ? $_GET['datasent'] : '-';
$tempat     = isset($_GET['tempatDiberikan']) ? $_GET['tempatDiberikan'] : '-';
$tanggal    = isset($_GET['tglDiberikan']) ? $_GET['tglDiberikan'] : '-';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rapor SMK</title>
    <style>
        /* @page { size: A4; margin: 15mm; } */  /* A4 */
        /*@page { size: 216mm 356mm; margin: 15mm; } */ /* Legal */
        @page { size: 210mm 330mm; margin: 15mm; } /* Folio */
        body {
        background: #ccc; /* area luar kertas abu-abu */
        background: #fff;
        margin: 0;
        padding: 0;
        }
        .page {
        background: #fff;
        width: 210mm;
        min-height: 297mm;
        margin: 10px auto;
        padding: 15mm;
        box-sizing: border-box;
        /* box-shadow: 0 0 5mm rgba(0,0,0,0.3); */
        page-break-after: always;
        font-family: Tahoma, sans-serif;
        font-size: 8pt;
        color: #111;
        }
        header {
        display: flex;
        align-items: center;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
        margin-bottom: 15px;
        }
        header img {
        height: 60px;
        margin-right: 15px;
        }
        header .kop {
        flex: 1;
        text-align: center;
        }
        header .kop h1 {
        margin: 0;
        font-size: 14pt;
        }
        header .kop h2 {
        margin: 0;
        font-size: 12pt;
        }
        header .kop p {
        margin: 2px 0;
        font-size: 10pt;
        }
        table.identitas, table.nilai, table.ekstrakurikuler, table.kokurikuler,table.ttd, table.keputusan_naik_kelas, table.tanggapan_ortu, table.pkl {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
        }
        table.absensi {
        width: 49%;
        border-collapse: collapse;
        margin-bottom: 12px;
        }
        table.catatan_wali_kelas {
        width: 49%;
        border-collapse: collapse;
        margin-bottom: 12px;
        }
        table.footnote {
        width: 40%;
        border-collapse: collapse;
        margin-bottom: 12px;
        }
        table.ttd {
            text-align: center;
        }
        table.nilai th, table.nilai td, table.ekstrakurikuler th, table.ekstrakurikuler td, table.kokurikuler th, table.kokurikuler td, table.absensi th, table.absensi td, table.catatan_wali_kelas th, table.catatan_wali_kelas td, table.keputusan_naik_kelas td, table.tanggapan_ortu th, table.tanggapan_ortu td, table.pkl th, table.pkl td{
        border: 2px solid #444;
        padding: 5px;
        font-size: 8pt;
        }
        table.nilai th, table.ekstrakurikuler th, table.kokurikuler th, table.absensi th, table.catatan_wali_kelas th, table.tanggapan_ortu th, table.pkl th{
        background: #fabf8f;
        }
        table.nilai {
            counter-reset: abjad; /* mulai counter */
        }
        td.urutan::before {
            counter-increment: abjad;
            content: counter(abjad, upper-alpha); /* upper-alpha = A B C ... */
            font-weight: bold;
        }
        table.keputusan {
        width: 85%;
        border-collapse: collapse;
        margin-bottom: 12px;
        }

        @media print {
            .ttd-wrapper {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>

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
    <table class="identitas">
        <tr>
            <td width="20%">Nama Peserta Didik</td>
            <td width="2%">:</td>
            <td><strong><span id="nama-siswa"></span></strong></td>
            <td width="10%">Kelas</td>
            <td width="2%">:</td>
            <td width="20%"><strong><span id="kelas"></span></strong></td>
        </tr>
        <tr>
            <td>NIS / NISN</td>
            <td>:</td>
            <td><strong><span id="nis"></span></strong></td>
            <td>Fase</td>
            <td>:</td>
            <td><strong><span id="fase"></span></strong></td>
        </tr>
        <tr>
            <td>Nama Sekolah</td>
            <td>:</td>
            <td><strong>SMK SMAK Padang</strong></td>
            <td>Semester</td>
            <td>:</td>
            <td><strong><span id="semester"></span></strong></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td><strong><span id="alamat"></span></strong></td>
            <td>Tahun Ajaran</td>
            <td>:</td>
            <td><strong><span id="tahun-pelajaran"></span></strong></td>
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
        </tbody>
    </table>
    
    <table class="kokurikuler" style="display:none">
        <thead>
            <tr>
                <th>Kokurikuler</th>
            </tr>
        </thead>
        <tbody id="tb_kokurikuler">
        </tbody>
    </table>
    
    <!-- PKL hanya untuk kelas XIII (judul ikut disembunyikan); urutan sama dengan cetak massal (print_rapor2.php). -->
    <label class="pkl" style="display:none"><strong>C. Praktik Kerja Lapangan</strong></label>
    <table class="pkl" style="display:none">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Mitra DU/DI</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody id="tb_pkl"></tbody>
    </table>

    <table class="ekstrakurikuler" style="display:none">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Kegiatan Ekstrakurikuler</th>
                <th width="60%">Keterangan</th>
            </tr>
        </thead>
        <tbody id="tb_ekstrakurikuler"></tbody>
    </table>

    <div style="display: flex; gap: 12px; align-items: flex-start;">
        <table class="absensi" style="flex: 1;">
            <thead>
                <tr>
                    <th colspan="3">KETIDAKHADIRAN</th>
                </tr>
            </thead>
            <tbody id="tb_absensi_siswa"></tbody>
        </table>

        <table class="catatan_wali_kelas" style="flex: 1;">
            <thead>
                <tr>
                    <th>Catatan Wali Kelas</th>
                </tr>
            </thead>
            <tbody id="tb_catatan_wali_kelas"></tbody>
        </table>
    </div>

    <table class="keputusan_naik_kelas" style="display:none">
        <tr>
            <td style="text-align:center;"><br><strong>Keterangan Naik Kelas : <span id="ket_naik_kelas"></span><span id="ket_tidak_naik_kelas"></span></strong><br><br></td>
        </tr>
    </table>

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
    										
    <!-- <table class="footnote">
        <tr>
            <td><strong>Diberikan di</strong></td>
            <td><strong>: <span id="tempat-diberikan"></span></strong></td>
        </tr>
        <tr>
            <td><strong>Tanggal</strong></td>
            <td><strong>: <span id="tgl-diberikan"></span></strong></td>
        </tr>
    </table> -->

    <!-- <table class="keputusan" style="display:none">
        <tr>
            <td colspan="2"><strong>Keputusan :</strong></td>
        </tr>
        <tr>
            <td colspan="2">Berdasarkan hasil yang dicapai pada semester 1 dan 2, peserta didik ditetapkan</td>
        </tr>
        <tr>
            <td width="22%"><strong>Naik ke Kelas</strong></td>
            <td><strong>: <span id="kelas-selanjutnya"></span></strong></td>
        </tr>
        <tr>
            <td><strong>Tinggal di Kelas</strong></td>
            <td><strong>: <span id="kelas-saat-ini"></span></strong></td>
        </tr>
    </table> -->
    
    <table class="keputusan" style="display:none">
        <tr>
            <td style="width:20%"><strong>Diberikan di</strong></td>
            <td><strong>: <span id="tempat-diberikan"></span></strong></td>
            <td></td>
        </tr>
        <tr>
            <td><strong>Tanggal</strong></td>
            <td><strong>: <span id="tgl-diberikan"></span></strong></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="1"><strong>Keputusan </strong></td>
            <td colspan="2">:</td>
        </tr>
        <tr>
            <td colspan="3"><strong>Berdasarkan rapat kelulusan yang dilaksanakan dewan guru dan pertimbangan nilai semester 1 sampai 8, peserta didik dinyatakan : </strong><span id="hasil-kelulusan"></span></td>
        </tr>
    </table>

    <br><br>
    <div class="ttd-wrapper">
        <table class="ttd">
            <tr>
                <td>Mengetahui</td>
                <td></td>
                <td>Padang, <span id="tgl-cetak"></span></td>
            </tr>
            <tr>
                <td>Orang Tua/Wali</td>
                <td></td>
                <td>Wali Kelas,</td>
            </tr>
            <tr height="80">
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>.........................................</td>
                <td></td>
                <td><u><span id="nama-wali-kelas"></span></u></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><span id="nip-wali-kelas"></span></td>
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
            <tr>
                <td></td>
                <td><u><span id="nama-kepsek"></span></u></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td><span id="nip-kepsek"></span></td>
                <td></td>
            </tr>
        </table>
    </div>
</div>

</body>

<script src="../assets/js/jquery-1.11.3.min.js"></script>
<script src="../assets/js/secure-encrypt.js"></script>
<script>window.CSRF_TOKEN = <?= json_encode($session_csrf_token) ?>;</script>
<script src="../includes/include_script.js?v=8"></script>
<script>
    $(document).ready(function(){
        // Tautan rusak / dari sesi lama tidak bisa didekripsi -> objek kosong, lalu loadDataPrint menampilkan pesan.
        var dataDecrypt = {};
        try {
            dataDecrypt = decryptJSON(decodeURIComponent(<?= json_encode($datasent, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>), '<?=$session_key?>') || {};
        } catch (e) { dataDecrypt = {}; }

        loadDataPrint(dataDecrypt.nis, dataDecrypt.semester, dataDecrypt.tahunAjaran, dataDecrypt.kelas);

        // "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        // "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        // ];
        

    });

    function loadDataPrint(nis, semester, tahunAjaran, kelas)
    {
        var tempat      = <?= json_encode($tempat, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
        var tanggalGet  = <?= json_encode($tanggal, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
        const bulanIndo = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
            ];
        let dateObj = new Date(tanggalGet);
        
        let tanggal = dateObj.getDate();
        let bulan = bulanIndo[dateObj.getMonth()];
        let tahun = dateObj.getFullYear();

        tanggalDisplay = tanggal+' '+bulan+' '+tahun;

        // .text(): nilai berasal dari parameter URL, jangan dirender sebagai HTML.
        $("#tempat-diberikan").text(tempat);
        $("#tgl-diberikan").text(tanggalDisplay);
        $("#tgl-cetak").text(tanggalDisplay);
        // !x juga menangkap undefined (mis. tautan cetak yang tidak menyertakan NIS).
        if(!nis || !semester || !tahunAjaran || !kelas)
        {
            alert("Data rapor tidak lengkap (NIS, kelas, semester, atau tahun ajaran kosong). Silakan buka kembali dari daftar rapor.");
            return false;
        }

      $.ajax({
        url: "../proses/proses_get_detil_rapor.php",
        type: "POST",
            data: {
                nis             : nis,
                semester        : semester,
                tahunAjaran  : tahunAjaran,
                kelas           : kelas
            },
        success: function(response){
          var jdata = JSON.parse(response);
          if(jdata.isSuccessful == true){
            var data                = jdata.data;
            var kategori            = "";
            var subKategori         = "";
            var listPenilaian       = "";
            var tbExr               = "";
            var tbAbsSis            = "";
            var fase                = "";
            var tbKokurikuler       = "";
            var tbCatatan           = "";
            var tbPkl               = "";
            for(var i=0; i < jdata.data.siswa.length; i++){

                if (kelas.startsWith("X.")) {
                    fase = "E";
                } else {
                    fase = "F";
                }
                
                $("#nama-siswa").html(escapeHtml(data.siswa[0].NAMA_SISWA));
                $("#kelas").html(escapeHtml(data.siswa[0].KELAS));
                $("#nis").html(escapeHtml(data.siswa[0].NIS));
                $("#fase").html(fase);
                $("#semester").html(escapeHtml(data.siswa[0].SEMESTER));
                $("#alamat").html(escapeHtml(data.siswa[0].ALAMAT));
                $("#tahun-pelajaran").html(escapeHtml(data.siswa[0].TAHUN_PELAJARAN));
                // Wali kelas belum ditetapkan untuk kelas/tahun ini: garis isian, bukan teks "null".
                $("#nama-wali-kelas").text(data.siswa[0].NAMA_WALI_KELAS || "..............................................");
                $("#nip-wali-kelas").text("NIP " + (data.siswa[0].NIP_WALI_KELAS || "................................"));

                if(semester == "Genap") {

                    if (!kelas.startsWith("XIII.")) {
                        $(".keputusan_naik_kelas").show();
                        if(data.siswa[0].STATUS_NAIK_KELAS == 'Y') 
                        {
                            if(kelas.startsWith("X.")) {
                                $("#ket_naik_kelas").html("Naik ke Kelas XI (SEBELAS)");
                            } else if(kelas.startsWith("XI.")) {
                                $("#ket_naik_kelas").html("Naik ke Kelas XII (DUA SEBELAS)");
                            } else if(kelas.startsWith("XII.")) {
                                $("#ket_naik_kelas").html("Naik ke Kelas XIII (TIGA SEBELAS)");
                            }
                        }
                        else
                        {
                            if(kelas.startsWith("X.")) {
                                $("#ket_tidak_naik_kelas").html("Tinggal di Kelas X (SEPULUH)");
                            } else if(kelas.startsWith("XI.")) {
                                $("#ket_tidak_naik_kelas").html("Tinggal di Kelas XI (SEBELAS)");
                            } else if(kelas.startsWith("XII.")) {
                                $("#ket_tidak_naik_kelas").html("Tinggal di Kelas XII (DUA SEBELAS)");
                            }
                        }
                    }
                    else
                    {
                        $(".keputusan").show();
                        if(data.siswa[0].STATUS_NAIK_KELAS == 'Y') 
                        {
                            $("#hasil-kelulusan").html("LULUS / <label style='text-decoration-line: line-through;'>TIDAK LULUS</label>");
                        }
                        else
                        {
                            $("#hasil-kelulusan").html("<label style='text-decoration-line: line-through;'>LULUS</label> / TIDAK LULUS");
                        }
                    }
                    
                }
            
            }

            if(jdata.data.siswa.length > 0) {
                // Kepala Sekolah belum ditetapkan (Manajemen Pengguna): sediakan garis isian agar rapor tetap tercetak.
                var kepsek = (data.kepsek && data.kepsek.length > 0) ? data.kepsek[0] : null;
                $("#nama-kepsek").text(kepsek ? kepsek.NAMA : "..............................................");
                $("#nip-kepsek").text("NIP " + (kepsek ? kepsek.NIP : "................................"));
            }

            for(var i=0; i < jdata.data.exr.length; i++){
                $('.ekstrakurikuler').show();
                tbExr += "<tr>";
                tbExr += "<td>"+parseInt(i+1)+"</td>";
                tbExr += "<td>"+escapeHtml(data.exr[i].NAMA_EKSTRAKURIKULER)+"</td>";
                tbExr += "<td>"+escapeHtml(data.exr[i].NILAI_AKHIR)+"</td>";
                tbExr += "</tr>";
            
            }

            for(var i=0; i < jdata.data.absSis.length; i++){
                
                tbAbsSis += "<tr>";
                tbAbsSis += "<td width='50%'>Sakit</td>";
                tbAbsSis += "<td width='1%'>:</td>";
                tbAbsSis += "<td>"+escapeHtml(data.absSis[i].SAKIT)+" hari</td>";
                tbAbsSis += "</tr>";
                tbAbsSis += "<tr>";
                tbAbsSis += "<td>Izin</td>";
                tbAbsSis += "<td>:</td>";
                tbAbsSis += "<td>"+escapeHtml(data.absSis[i].IZIN)+" hari</td>";
                tbAbsSis += "</tr>";
                tbAbsSis += "<tr>";
                tbAbsSis += "<td>Tanpa Keterangan</td></td>";
                tbAbsSis += "<td>:</td></td>";
                tbAbsSis += "<td>"+escapeHtml(data.absSis[i].TANPA_KETERANGAN)+" hari</td>";
                tbAbsSis += "</tr>";
            }

            if(!kelas.startsWith("XIII."))
            {
                $(".kokurikuler").show();
                tbKokurikuler += "<tr>";
                tbKokurikuler += "<td style='text-align: center;'><br>"+escapeHtml(formatNull(data.siswa[0].KOKURIKULER))+"<br><br></td>";
                tbKokurikuler += "</tr>";
            }

            if(kelas.startsWith("XIII."))
            {
                $(".pkl").show();
                for(var i=0; i < jdata.data.pkl.length; i++){
                    tbPkl += "<tr>";
                    tbPkl += "<td>"+parseInt(i+1)+"</td>";
                    tbPkl += "<td>"+escapeHtml(data.pkl[i].MITRA_DU_DI)+"</td>";
                    tbPkl += "<td>"+escapeHtml(data.pkl[i].LOKASI)+"</td>";
                    tbPkl += "</tr>";
                }
            }

            tbCatatan += "<tr>";
            tbCatatan += "<td style='text-align: center; height: 63px;' >"+escapeHtml(data.siswa[0].CATATAN_WALI_KELAS)+"</td>";
            tbCatatan += "</tr>";

            $("#tb_pkl").html(tbPkl);
            $("#tb_ekstrakurikuler").html(tbExr);
            $("#tb_absensi_siswa").html(tbAbsSis);
            $("#tb_kokurikuler").html(tbKokurikuler);
            $("#tb_catatan_wali_kelas").html(tbCatatan);

            // Penomoran (sama dengan print_rapor2.php / cetak massal): nomor berlanjut dalam satu kelompok
            // (A, B, ...) dan dimulai lagi dari 1 saat kelompok berganti. Mapel langsung & judul sub kategori
            // sama-sama mendapat nomor; mapel di dalam sub kategori diberi huruf a, b, c.
            var nomor = 0;
            var kategoriAktif = null;

            for(var i=0; i < jdata.data.listKategori.length; i++){
                var ktg = data.listKategori[i];
                if (!ktg.ID_KATEGORI_MAPEL) { continue; } // mapel tanpa kelompok tidak dicetak (perilaku lama)

                // Kelompok baru: cetak judulnya (juga bila kelompok hanya berisi sub kategori) & mulai nomor dari 1.
                if (ktg.ID_KATEGORI_MAPEL !== kategoriAktif) {
                    kategoriAktif = ktg.ID_KATEGORI_MAPEL;
                    nomor = 0;
                    listPenilaian += "<tr>";
                    listPenilaian += "<td class='urutan' colspan='4'><strong>. "+escapeHtml(ktg.NAMA_KATEGORI_MAPEL)+"</strong></td>";
                    listPenilaian += "</tr>";
                }

                if(ktg.ID_SUB_KATEGORI_MAPEL == null) {
                    for(var x=0; x < data.mapelKategori.length; x++) {
                        if(data.mapelKategori[x].ID_KATEGORI_MAPEL == ktg.ID_KATEGORI_MAPEL) {
                            nomor = nomor + 1;
                            listPenilaian += "<tr>";
                            listPenilaian += "<td rowspan='2'>"+nomor+"</td>";
                            listPenilaian += "<td rowspan='2'>"+escapeHtml(data.mapelKategori[x].NAMA_MAPEL)+"</td>";
                            listPenilaian += "<td rowspan='2'>"+escapeHtml(data.mapelKategori[x].NILAI_AKHIR)+"</td>";
                            listPenilaian += "<td>"+escapeHtml(data.mapelKategori[x].CP_PLUS)+"</td>";
                            listPenilaian += "</tr>";
                            listPenilaian += "<tr>";
                            listPenilaian += "<td>"+escapeHtml(data.mapelKategori[x].CP_MIN)+"</td>";
                            listPenilaian += "</tr>";
                        }
                    }
                }
                
                else {
                    nomor = nomor + 1;
                    listPenilaian += "<tr>";
                    listPenilaian += "<td>"+nomor+"</td>";
                    listPenilaian += "<td colspan='3'>"+escapeHtml(ktg.NAMA_SUB_KATEGORI_MAPEL)+"</td>";
                    listPenilaian += "</tr>";

                    var counter = 0; // huruf a, b, c per sub kategori
                    for(var x=0; x < data.mapelSubKategori.length; x++) {
                        if(data.mapelSubKategori[x].ID_KATEGORI_MAPEL == ktg.ID_KATEGORI_MAPEL && data.mapelSubKategori[x].ID_SUB_KATEGORI_MAPEL == ktg.ID_SUB_KATEGORI_MAPEL) {
                            var huruf = String.fromCharCode(97 + counter); // 97 = 'a'
                            counter = counter + 1;
                            listPenilaian += "<tr>";
                            listPenilaian += "<td rowspan='2'></td>";
                            listPenilaian += "<td rowspan='2'>"+huruf+". "+escapeHtml(data.mapelSubKategori[x].NAMA_MAPEL)+"</td>";
                            listPenilaian += "<td rowspan='2'>"+escapeHtml(data.mapelSubKategori[x].NILAI_AKHIR)+"</td>";
                            listPenilaian += "<td>"+escapeHtml(data.mapelSubKategori[x].CP_PLUS)+"</td>";
                            listPenilaian += "</tr>";
                            listPenilaian += "<tr>";
                            listPenilaian += "<td>"+escapeHtml(data.mapelSubKategori[x].CP_MIN)+"</td>";
                            listPenilaian += "</tr>";
                        }
                    }
                }
            }

            $("#tb_mapel").html(listPenilaian);

          } else {
            $("#tb-siswa").html("<tr><td colspan='7'><center>-- Data tidak ditemukan --</center></td></tr>");
          }

          window.print();
        }
      });
    }
</script>

</html>
