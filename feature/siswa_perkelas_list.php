<?php
  include_once '../includes/session.php';
  require_role('GURU');
  include_once '../includes/sidebar_menu.php';
  include_once '../includes/header.php';
  $datasent      = isset($_GET['datasent']) ? $_GET['datasent'] : '-';
  $semester_sent = isset($_GET['semester']) ? $_GET['semester'] : '-';
?>
<style>
/* Latar belakang popup */
.modal {
  display: none; /* awalnya tersembunyi */
  position: fixed;
  z-index: 2147483647;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.5);
  align-items: center;
  justify-content: center;
  padding: 20px;
  box-sizing: border-box;
}

/* Konten popup */
.modal-content {
  position: relative;
  z-index: 2147483647;
  background: #fff;
  margin: 0;
  padding: 20px;
  border-radius: 10px;
  width: min(1000px, 100%);
  /* min-height: min(800px, calc(100vh - 40px)); */
  max-height: calc(100vh - 40px);
  overflow-y: auto;
  box-shadow: 0 5px 10px rgba(0,0,0,0.3);
}

/* Tombol close (X) */
.close {
  float: right;
  font-size: 18px;
  font-weight: bold;
  cursor: pointer;
}

.metric-clickable {
  cursor: pointer;
  color: #206bc4;
  text-decoration: underline;
}

.back-btn-inline {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #fff;
  color: #4673b2;
  border: 1px solid #649add;
  border-radius: 8px;
  padding: 8px 12px;
  font-weight: 600;
  margin-right: 12px;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.back-btn-inline:hover {
  background: #f3f4f6;
}
</style>

    <!-- [ Main Content ] start -->
    <div class="pc-container">
      <div class="pc-content">

        <!-- [ Main Content ] start -->
        <div class="grid grid-cols-1 gap-x-6">
          <div class="col-span-1 xl:col-span-8 md:col-span-6">
            <div class="card table-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div style="display: flex; align-items: center; width: 100%; position: relative;">
                  <a type="button" class="back-btn-inline" type="button" href="kelas_perwali" style="position: absolute; left: 0;">
                    <i data-feather="arrow-left"></i>
                    <span>Kembali</span>
</a>
                  <div style="flex: 1; text-align: center;">
                    <h4 style="margin: 0;">Daftar Siswa <span id="kelas-title"></span></h4>
                  </div>
                </div>
                <br>
                <br>

                <div class="page-header" style="margin-top: -20px;">
                  <div class="me-auto pc-mob-drp">
                    <ul class="inline-flex *:min-h-header-height *:inline-flex *:items-center">
                      <li class="dropdown pc-h-item">
                        <a class="pc-head-link" href="#" id="btn-show-cetak-massal" onclick="openModal('Massal')" role="button" aria-haspopup="false" aria-expanded="false">
                          <i data-feather="printer" style='display: inline-block'></i> Cetak Rapor Massal
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>

                <div id="search-area" style="flex: 1; width: auto; min-width: 0;">
                  <div style="display: flex; align-items: center; gap: 10px; width: 100%;">
                    <span>Semester : </span>
                    <div style="width: 150px;">
                      <select id="search-semester" class="form-control" onchange="loadDataSiswa()">
                        <option value="Gasal">Gasal</option>
                        <option value="Genap">Genap</option>
                      </select>
                      <input type="hidden" id="tahun-pelajaran" class="form-control" value="">
                      <input type="hidden" id="kelas" class="form-control" value="">
                    </div>
                    <div style="margin-left: auto; display: flex; gap: 8px; flex-wrap: wrap;">
                      <button id='btn-download-template-kokurikuler' type='button' class='btn btn-outline-primary' title='Unduh template Excel kokurikuler & catatan wali kelas untuk kelas dan semester ini'>
                        <i data-feather="download" style="display: inline-block; width: 16px;"></i> Template Excel
                      </button>
                      <button id='btn-upload-kokurikuler' type='button' class='btn btn-outline-primary' title='Ubah kokurikuler & catatan wali kelas secara massal dari file Excel'>
                        <i data-feather="upload" style="display: inline-block; width: 16px;"></i> Upload Excel
                      </button>
                      <button id='btn-save' type='button' class='btn btn-primary'>Simpan Kokurikuler dan Catatan</button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead>
                      <tr style="text-align: center; font-weight: bold;">
                        <td rowspan="2">No</td>
                        <td rowspan="2">NIS</td>
                        <td rowspan="2">Nama Siswa</td>
                        <td colspan="3" style="text-align: center; font-weight: bold;">Total Rekap</td>
                        <td rowspan="2" id="cl-kokurikuler">Kokurikuler</td>
                        <td rowspan="2">Catatan Wali Kelas</td>
                        <td rowspan="2" id="cl-lks" style="display:none;">Status Kompeten LKS</td>
                        <td rowspan="2">Action</td>
                      </tr>
                      <tr style="text-align: center; font-weight: bold;">
                        <td>Mapel</td>
                        <td>Eskul</td>
                        <td>Tidak Hadir</td>
                      </tr>
                    </thead>
                    <tbody id="tb-siswa"></tbody>
                  </table>

                  <br>
                    
                  <!-- <div id="page-area" style="width: 100%; padding-left: 15px; padding-right: 15px; margin-top: 10px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                      <div class="flex flex-wrap gap-2" style="align-items: center;">
                        <div style="width: 80px;">
                          <select id="select-jml-per-page" class="form-control">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                          </select>
                        </div>
                        <span>baris data per halaman </span>
                      </div>

                      <div class="flex flex-wrap gap-2" style="align-items: center; margin-left: auto;">
                        <span>Halaman </span>
                        <div style="width: 80px;">
                          <select id="select-page" class="form-control"></select>
                        </div>
                        <div style="display: flex; gap: 10px;">
                          <nav>dari <span id="jml-page"></span> halaman dan total <span id="jml-data"></span> data</nav>
                        </div>
                      </div>
                    </div>
                  </div> -->
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- [ Main Content ] end -->
      </div>
    </div>
    <!-- [ Main Content ] end -->

    <!-- Tombol buka modal -->

    <!-- Modal -->
    <div id="myModal" class="modal">
      <div class="modal-content" style="width: 300px !important; height: 300px !important;">
        <span class="close" onclick="closeModal()">&times;</span>
        <h5>Data Penyerahan</h5><br>
        <div class="grid grid-cols-12 gap-6 mb-6">
          <div class="col-span-12 sm:col-span-12">
            <input type="text" id="tempat-diberikan" class="form-control" placeholder="Diberikan di . . .">
            <input type="hidden" id="tipe-cetak" class="form-control">
            <input type="hidden" id="datasent" class="form-control">
            <input type="hidden" id="data-tahun-penilaian" class="form-control">
            <input type="hidden" id="data-semester" class="form-control">
            <input type="hidden" id="data-kelas" class="form-control">
          </div>
        </div>
        <div class="grid grid-cols-12 gap-6 mb-6">
          <div class="col-span-12 sm:col-span-12">
            <input type="date" id="tgl-diberikan" maxlength="150" class="form-control">
          </div>
        </div>
        
        <button id="btn-print" type="button" onclick="cetak()" class="btn btn-primary">Cetak</button>

      </div>
    </div>

    <!-- Modal Upload Excel Kokurikuler & Catatan Wali Kelas -->
    <div id="modalUploadKokurikuler" class="modal">
      <div class="modal-content" style="width: min(1200px, 100%);">
        <span class="close" onclick="closeUploadKokurikuler()">&times;</span>
        <h4>Upload Kokurikuler &amp; Catatan Wali Kelas</h4>
        <p style="margin: 4px 0 12px;"><span id="upload-kok-identitas"></span></p>
        <ol style="margin: 0 0 12px 18px; list-style: decimal; font-size: 13px;">
          <li>Unduh <a href="#" onclick="downloadTemplateKokurikuler(); return false;">template Excel</a> kelas &amp; semester ini (sudah berisi data saat ini).</li>
          <li>Ubah kolom <b id="upload-kok-kolom">KOKURIKULER dan CATATAN WALI KELAS</b>. Sel yang dikosongkan akan menghapus isinya.</li>
          <li>Pilih file lalu tekan <b>Preview</b>, periksa perubahan, kemudian <b>Simpan Perubahan</b>.</li>
          <li>Isian di tabel halaman ini yang belum disimpan akan tertimpa data dari file setelah disimpan.</li>
        </ol>
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
          <input type="file" id="file-kokurikuler" accept=".xlsx" class="form-control" style="max-width: 420px;">
          <button id="btn-preview-kokurikuler" type="button" class="btn btn-primary">Preview</button>
        </div>
        <div id="upload-kok-ringkasan" style="margin-top: 14px;"></div>
        <div class="table-responsive" id="upload-kok-tabel-area" style="display: none; margin-top: 10px; max-height: 55vh; overflow-y: auto;">
          <table class="table table-hover">
            <thead>
              <tr style="text-align: center; font-weight: bold;">
                <td>Baris</td>
                <td>NIS</td>
                <td>Nama Siswa</td>
                <td class="upload-kok-col-kokurikuler">Kokurikuler</td>
                <td>Catatan Wali Kelas</td>
                <td>Status</td>
              </tr>
            </thead>
            <tbody id="tb-preview-kokurikuler"></tbody>
          </table>
        </div>
        <div style="margin-top: 14px; display: flex; gap: 8px; justify-content: flex-end;">
          <button type="button" class="btn btn-secondary" onclick="closeUploadKokurikuler()">Batal</button>
          <button id="btn-simpan-upload-kokurikuler" type="button" class="btn btn-primary" disabled>Simpan Perubahan</button>
        </div>
      </div>
    </div>

    <!-- Modal Detil Absensi -->
    <div id="modalAbsensi" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closeMetricModal('ABSENSI')">&times;</span>
        <h4>Daftar Absensi Siswa</h4>
        <br>
        <table style="all: revert; border: none !important; border-collapse: collapse;">
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">NIS</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-absensi-nis"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Nama Siswa</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-absensi-nama-siswa"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Tahun Ajaran</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-absensi-tahun-ajaran"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Semester</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-absensi-semester"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Kelas</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-absensi-kelas"></span></td>
          </tr>
        </table>
        <br>
        
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr style="text-align: center; font-weight: bold;">
                <td>Hadir</td>
                <td>Sakit</td>
                <td>Izin Hadir</td>
                <td>Tanpa Keterangan</td>
              </tr>
            </thead>
            <tbody id="tb-detil-absensi"></tbody>
          </table>
        </div>

      </div>
    </div>

    <!-- Modal Detil Mapel -->
    <div id="modalMapel" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closeMetricModal('MAPEL')">&times;</span>
        <h4>Daftar Penilaian Mata Pelajaran</h4>
        <br>
        <table style="all: revert; border: none !important; border-collapse: collapse;">
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">NIS</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-mapel-nis"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Nama Siswa</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-mapel-nama-siswa"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Tahun Ajaran</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-mapel-tahun-ajaran"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Semester</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-mapel-semester"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Kelas</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-mapel-kelas"></span></td>
          </tr>
        </table>
        <br>

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr style="text-align: center; font-weight: bold;">
                <td>No</td>
                <td>Mata Pelajaran</td>
                <td>Nama Guru</td>
                <td>Nilai</td>
                <td>CP+</td>
                <td>CP-</td>
              </tr>
            </thead>
            <tbody id="tb-siswa-mapel"></tbody>
          </table>

          <br>
        </div>

      </div>
    </div>

    <!-- Modal Detil Eskul -->
    <div id="modalEskul" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closeMetricModal('ESKUL')">&times;</span>
        <h4>Daftar Penilaian Ekstrakurikuler</h4>
        <br>
        <table style="all: revert; border: none !important; border-collapse: collapse;">
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">NIS</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-eskul-nis"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Nama Siswa</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-eskul-nama-siswa"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Tahun Ajaran</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-eskul-tahun-ajaran"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Semester</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-eskul-semester"></span></td>
          </tr>
          <tr>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 150px;">Kelas</td>
            <td style="all: revert; border: none !important; border-collapse: collapse; width: 10px;">:</td>
            <td style="all: revert; border: none !important; border-collapse: collapse;"><span id="modal-eskul-kelas"></span></td>
          </tr>
        </table>
        <br>

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr style="text-align: center; font-weight: bold;">
                <td>No</td>
                <td>Ekstrakurikuler</td>
                <td>Nilai</td>
              </tr>
            </thead>
            <tbody id="tb-siswa-eskul"></tbody>
          </table>

          <br>
        </div>

      </div>
    </div>

 
    <!-- Required Js -->
    <script src="../assets/js/plugins/simplebar.min.js"></script>
    <script src="../assets/js/plugins/popper.min.js"></script>
    <script src="../assets/js/icon/custom-icon.js"></script>
    <script src="../assets/js/plugins/feather.min.js"></script>
    <script src="../assets/js/component.js"></script>
    <script src="../assets/js/theme.js"></script>
    <script src="../assets/js/script.js"></script>
    <!-- include_script.js sudah dimuat oleh includes/sidebar_menu.php (jangan dimuat dua kali) -->

    <div class="floting-button fixed bottom-[50px] right-[30px] z-[1030]">
    </div>

    
    <script>
      layout_change('false');
    </script>
     
    
    <script>
      layout_theme_sidebar_change('dark');
    </script>
    
     
    <script>
      change_box_container('false');
    </script>
     
    <script>
      layout_caption_change('true');
    </script>
     
    <script>
      layout_rtl_change('false');
    </script>
     
    <script>
      preset_change('preset-1');
    </script>
     
    <script>
      main_layout_change('vertical');
    </script>
    

  </body>
  <!-- [Body] end -->
  <script>
    function openModal(tipe,val) {
      document.getElementById("myModal").style.display = "flex";
        $("#tipe-cetak").val(tipe);
        $("#datasent").val(val);
    }

    function closeModal(val) {
        document.getElementById("myModal").style.display = "none";
    }

    function openMetricModal(kategori, nis, namaSiswa, tahunPelajaran, semester, kelas) {
      if(kategori == 'ABSENSI') {
        document.getElementById("modalAbsensi").style.display = "flex";
        loadDataAbsensi(nis, namaSiswa, tahunPelajaran, semester, kelas);
      }

      if(kategori == 'MAPEL') {
        document.getElementById("modalMapel").style.display = "flex";
        loadDataScore(nis, namaSiswa, tahunPelajaran, semester, kelas);
      }

      if(kategori == 'ESKUL') {
        document.getElementById("modalEskul").style.display = "flex";
        loadDataEskul(nis, namaSiswa, tahunPelajaran, semester, kelas);
      }
    }

    function closeMetricModal(val) {
      if(val == 'ABSENSI') 
      {
        document.getElementById("modalAbsensi").style.display = "none";
      }

      if(val == 'MAPEL') 
      {
        document.getElementById("modalMapel").style.display = "none";
      }

      if(val == 'ESKUL') 
      {
        document.getElementById("modalEskul").style.display = "none";
      }
    }

  </script>

  <script type="text/javascript">
    $(document).ready(function(){
      var dataDecrypt = decryptJSON(decodeURIComponent(<?= json_encode($datasent, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>), '<?=$session_key?>');
      var selectSemester = $("#search-semester").val();
      $('#data-tahun-penilaian').val(dataDecrypt.tahunAjaran);
      $('#data-semester').val(selectSemester);
      $('#data-kelas').val(dataDecrypt.kelas);

      $("#kelas-title").text(" Kelas " + dataDecrypt.kelas + " Tahun Ajaran " + dataDecrypt.tahunAjaran);
      $("#tahun-pelajaran").val(dataDecrypt.tahunAjaran);
      $("#kelas").val(dataDecrypt.kelas);
      var semesterSent = <?= json_encode($semester_sent, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
      if(semesterSent != '-')
      {
        $("#search-semester").val(semesterSent);
        loadDataSiswa();
      }
      else
      {
        loadDataSiswa();
      }

      $("#select-semester").prop("style","background-color:#D3D3D3 !important");
      $("#kelas").prop("style","background-color:#DCDCDC !important");


      $("#select-jml-per-page").on('change', function(){
        $("#search-type").val("");
        $("#search-val").val("");
        var page        = $("#select-page").val("1");
        var jmlPerPage  = $("#select-jml-per-page").val();
        
        loadDataSiswa();
        
      });

      $("#select-jml-per-page, #select-page").on('change', function(){
        $("#search-type").val("");
        $("#search-val").val("");
        var page        = $("#select-page").val();
        var jmlPerPage  = $("#select-jml-per-page").val();
        
        loadDataSiswa();
        
      });

      
      $("#btn-show-cetak-massal").click(function(){
        $("#id-extrakurikuler").val('');
        $("#nama-extrakurikuler").val('');
        $("#select-tahun-ajaran").val('');
        $("#select-semester").val('');
        
        if($('#insert-area').is(':visible')){
          $('#insert-area').hide();
        } else {
          $('#insert-area').show();
        }
      });

      $("#btn-save").click(function(){
         updateKokurikulerCatatan();

      });

      // Upload Excel kokurikuler & catatan wali kelas
      $("#btn-download-template-kokurikuler").click(downloadTemplateKokurikuler);
      $("#btn-upload-kokurikuler").click(openUploadKokurikuler);
      $("#btn-preview-kokurikuler").click(previewUploadKokurikuler);
      $("#btn-simpan-upload-kokurikuler").click(simpanUploadKokurikuler);
      $("#file-kokurikuler").on("change", resetPreviewKokurikuler);

    });

    function loadDataSiswa(){

      var selectSemester = $("#search-semester").val();
      var cekKelas       = $("#kelas").val();
      var cekTahunAjaran = $("#tahun-pelajaran").val();

      $('#data-semester').val(selectSemester);


$.ajax({
        url: "../proses/proses_get_siswa_perkelas_list.php",
        type: "POST",
            data: {
              tahunPelajaran    : cekTahunAjaran,
              kelas             : cekKelas,
              semester          : selectSemester,
              statusAdmin       : window.statusAdmin
            },
        success: function(response){
          var jdata = JSON.parse(response);
          var valDataSent = '';
          if(jdata.isSuccessful == true){
            var tb_siswa    = "";
            var op_page     = "";
            var v_selected  = "";
            for(var i=0; i < jdata.data.length; i++){
              tb_siswa += "<tr>";
              tb_siswa += "<td>" + escapeHtml(jdata.data[i].NOMOR) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].NIS) + "</td>";
              tb_siswa += "<td style='text-align: left;'>" + escapeHtml(jdata.data[i].NAMA_SISWA) + "</td>";
              tb_siswa += "<td style='text-align: center; font-weight: bold;'><span class='metric-clickable' onclick='openMetricModal(\"MAPEL\",\"" + escapeJsAttr(jdata.data[i].NIS) + "\",\"" + escapeJsAttr(jdata.data[i].NAMA_SISWA) + "\",\"" + escapeJsAttr(jdata.data[i].TAHUN_PELAJARAN) + "\",\"" + escapeJsAttr(jdata.data[i].KELAS) + "\",\"" + escapeJsAttr(jdata.data[i].SEMESTER) + "\")'>" + escapeHtml(jdata.data[i].JML_MAPEL) + "</span></td>";
              tb_siswa += "<td style='text-align: center; font-weight: bold;'><span class='metric-clickable' onclick='openMetricModal(\"ESKUL\",\"" + escapeJsAttr(jdata.data[i].NIS) + "\",\"" + escapeJsAttr(jdata.data[i].NAMA_SISWA) + "\",\"" + escapeJsAttr(jdata.data[i].TAHUN_PELAJARAN) + "\",\"" + escapeJsAttr(jdata.data[i].KELAS) + "\",\"" + escapeJsAttr(jdata.data[i].SEMESTER) + "\")'>" + escapeHtml(jdata.data[i].JML_ESKUL) + "</span></td>";
              tb_siswa += "<td style='text-align: center; font-weight: bold;'><span class='metric-clickable' onclick='openMetricModal(\"ABSENSI\",\"" + escapeJsAttr(jdata.data[i].NIS) + "\",\"" + escapeJsAttr(jdata.data[i].NAMA_SISWA) + "\",\"" + escapeJsAttr(jdata.data[i].TAHUN_PELAJARAN) + "\",\"" + escapeJsAttr(jdata.data[i].KELAS) + "\",\"" + escapeJsAttr(jdata.data[i].SEMESTER) + "\")'>" + escapeHtml(jdata.data[i].JML_TIDAK_HADIR) + "</span></td>";

              if(!jdata.data[i].KELAS.startsWith('XIII')){
                tb_siswa += "<td><div style='display: flex; align-items: center; gap: 10px;'>";
                if(jdata.data[i].STATUS_BOLEH_UBAH == "Y")
                {
                  tb_siswa += "<textarea id='kokurikuler-" + escapeHtml(jdata.data[i].NIS) + "' cols='20' rows='2' style='border: 1px solid #999;'>" + escapeHtml(formatNull(jdata.data[i].KOKURIKULER)) + "</textarea>";
                }
                else
                {
                  tb_siswa += "<textarea disabled id='kokurikuler-" + escapeHtml(jdata.data[i].NIS) + "' cols='20' rows='2' style='border: 1px solid #999;'>" + escapeHtml(formatNull(jdata.data[i].KOKURIKULER)) + "</textarea>"; 
                }
                tb_siswa += "</td>";
              }
              else
              {
                $("#cl-kokurikuler").hide();
              }
              

              tb_siswa += "<td><div style='display: flex; align-items: center; gap: 10px;'>";
              if(jdata.data[i].STATUS_BOLEH_UBAH == "Y")
              {
                tb_siswa += "<textarea id='catatan-wali-kelas-" + escapeHtml(jdata.data[i].NIS) + "' cols='20' rows='2' style='border: 1px solid #999;'>" + escapeHtml(formatNull(jdata.data[i].CATATAN_WALI_KELAS)) + "</textarea>";
              }
              else
              {
                tb_siswa += "<textarea disabled id='catatan-wali-kelas-" + escapeHtml(jdata.data[i].NIS) + "' cols='20' rows='2' style='border: 1px solid #999;'>" + escapeHtml(formatNull(jdata.data[i].CATATAN_WALI_KELAS)) + "</textarea>"; 
              }
              
              tb_siswa += "</td>";
              
              if(jdata.data[i].KELAS.startsWith('XIII') && jdata.data[i].SEMESTER == 'Genap')
              {
                var stCekLsp    = '';
                var stLulusLsp  = '<i>Tidak Lulus</i>';
                
                $("#cl-lks").show();
                tb_siswa += "<td><div style='text-align: center;'>";

                if(jdata.data[i].STATUS_KOMPETENSI_LSP == 'Y')
                {
                  stCekLsp    = 'checked';
                  stLulusLsp  = '<i>Lulus</i>';
                }

                if(jdata.data[i].STATUS_BOLEH_UBAH == "Y")
                {
                  tb_siswa += "<input data-nis='" + escapeHtml(jdata.data[i].NIS) + "' id='lsp_" + escapeHtml(jdata.data[i].NIS) + "_" + escapeHtml(cekTahunAjaran.replace("/", "_")) + "_" + escapeHtml(cekKelas.replace(".", "_")) + "_" + escapeHtml(selectSemester) + "' type='checkbox' " + stCekLsp + " onchange='redaksiLulus(\"LSP\",\"" + escapeJsAttr(jdata.data[i].NIS) + "\",\"" + escapeJsAttr(jdata.data[i].TAHUN_PELAJARAN) + "\",\"" + escapeJsAttr(jdata.data[i].KELAS) + "\",\"" + escapeJsAttr(jdata.data[i].SEMESTER) + "\")'/> <span id='ket-lulus-lsp_" + escapeHtml(jdata.data[i].NIS) + "_" + escapeHtml(cekTahunAjaran.replace("/", "_")) + "_" + escapeHtml(cekKelas.replace(".", "_")) + "_" + escapeHtml(selectSemester) + "'> " + stLulusLsp + "</span>";
                }
                else
                {
                  tb_siswa += "<input data-nis='" + escapeHtml(jdata.data[i].NIS) + "' id='lsp_" + escapeHtml(jdata.data[i].NIS) + "_" + escapeHtml(jdata.data[i].TAHUN_PELAJARAN) + "_" + escapeHtml(jdata.data[i].KELAS) + "_" + escapeHtml(jdata.data[i].SEMESTER) + "' type='checkbox' " + stCekLsp + " disabled/> <span id='ket-lulus-lsp'> " + stLulusLsp + "</span>";
                }

                tb_siswa += "</td>";
              }
              else
              {              
                $("#cl-lks").hide();
              }
              
              tb_siswa += `<td style='text-align: center;'>
                              <a href='#' onclick="openModal(`+ "'SATUAN','" +encodeURIComponent(encryptJSON({nis: jdata.data[i].NIS,kelas: jdata.data[i].KELAS,semester: jdata.data[i].SEMESTER,tahunAjaran: jdata.data[i].TAHUN_PELAJARAN}, '<?=$session_key?>'))+`')">
                                  <span class='er-act er-act-print' title='cetak rapor' aria-label='cetak rapor'><i class='ti ti-printer'></i></span>
                              </a>
                          </td>`;
              tb_siswa += "</tr>";
            }

            $("#tb-siswa").html(tb_siswa);
            setStatusUploadKokurikuler(jdata.data.length > 0 && jdata.data[0].STATUS_BOLEH_UBAH == "Y");
            $("#jml-page").html(escapeHtml(jdata.jml_page));
            $("#jml-data").html(escapeHtml(jdata.jml_data));
            // jmlPerPage tidak didefinisikan di fungsi ini (paginasi dinonaktifkan) -> ambil dari elemen.
            var jmlPerPageSel = $("#select-jml-per-page").val();
            $("#select-jml-per-page").val(jmlPerPageSel);

            for(var i=1; i <= jdata.jml_page; i++){
              if(i == page) 
              {
                op_page += "<option value='" + i + "' selected >" + i + "</option>";
              } 
              else 
              {
                op_page += "<option value='" + i + "'>" + i + "</option>";
              }
            }

            $("#select-page").html(op_page);

          } else {
            $("#tb-siswa").html("<tr><td colspan='9'><center>-- Data tidak ditemukan --</center></td></tr>");
            setStatusUploadKokurikuler(false);
          }
        }
      });
    }

    function updateKokurikulerCatatan(){
      var tahunAjaran = $("#tahun-pelajaran").val();
      var kelas       = $("#kelas").val();
      var semester    = $("#search-semester").val();
      var dataSiswa   = {};

      $("textarea[id^='kokurikuler-']").each(function(){
        var nis = this.id.replace("kokurikuler-", "");

        if(!dataSiswa[nis]) {
          dataSiswa[nis] = {nis: nis};
        }

        dataSiswa[nis].kokurikuler = $(this).val();
      });

      $("textarea[id^='catatan-wali-kelas-']").each(function(){
        var nis = this.id.replace("catatan-wali-kelas-", "");

        if(!dataSiswa[nis]) {
          dataSiswa[nis] = {nis: nis};
        }

        dataSiswa[nis].catatanWaliKelas = $(this).val();
      });
      
      $("input[id^='lsp_']:not(:disabled)").each(function(){
        var nis = $(this).data("nis").toString();

        if(!dataSiswa[nis]) {
          dataSiswa[nis] = {nis: nis};
        }

        dataSiswa[nis].statusKompetensiLsp = $(this).is(":checked") ? "Y" : "T";
      });

      var daftarSiswa = Object.keys(dataSiswa).map(function(nis){
        return dataSiswa[nis];
      });

      if(daftarSiswa.length === 0) {
        alert("Data siswa tidak ditemukan.");
        return;
      }

      $("#btn-save").prop("disabled", true);

      $.ajax({
        url: "../proses/proses_update_kokurikuler_catatan.php",
        type: "POST",
        dataType: "json",
        data: {
          tahunAjaran: tahunAjaran,
          kelas: kelas,
          semester: semester,
          dataSiswa: JSON.stringify(daftarSiswa)
        },
        success: function(response){
          alert(response.msg);

          if(response.isSuccessful === true) {
            window.location.href = 'siswa_kelas_perwali?semester='+ semester +'&datasent=' + encodeURIComponent(encryptJSON({kelas: kelas,tahunAjaran: tahunAjaran}, '<?=$session_key?>'));
          }
        },
        error: function(){
          alert("Gagal menyimpan data, silakan coba lagi.");
        },
        complete: function(){
          $("#btn-save").prop("disabled", false);
        }
      });
    }

    // ================= Upload Excel kokurikuler & catatan wali kelas =================

    function identitasKelasAktif() {
      return {
        kelas       : $("#kelas").val(),
        tahunAjaran : $("#tahun-pelajaran").val(),
        semester    : $("#search-semester").val()
      };
    }

    // Upload hanya aktif selama jadwal penilaian dibuka (server juga memeriksa).
    function setStatusUploadKokurikuler(bolehUbah) {
      $("#btn-upload-kokurikuler")
        .prop("disabled", !bolehUbah)
        .attr("title", bolehUbah
          ? "Ubah kokurikuler & catatan wali kelas secara massal dari file Excel"
          : "Jadwal penilaian untuk semester ini belum dibuka atau sudah ditutup");
    }

    function downloadTemplateKokurikuler() {
      var p = identitasKelasAktif();
      window.location.href = "download_template_kokurikuler_catatan"
        + "?kelas=" + encodeURIComponent(p.kelas)
        + "&tahunAjaran=" + encodeURIComponent(p.tahunAjaran)
        + "&semester=" + encodeURIComponent(p.semester);
    }

    function openUploadKokurikuler() {
      var p = identitasKelasAktif();
      var adaKokurikuler = !p.kelas.startsWith("XIII");
      $("#upload-kok-identitas").text("Kelas " + p.kelas + "  |  Tahun Ajaran " + p.tahunAjaran + "  |  Semester " + p.semester);
      $("#upload-kok-kolom").text(adaKokurikuler ? "KOKURIKULER dan CATATAN WALI KELAS" : "CATATAN WALI KELAS");
      $("#file-kokurikuler").val("");
      resetPreviewKokurikuler();
      document.getElementById("modalUploadKokurikuler").style.display = "flex";
    }

    function closeUploadKokurikuler() {
      document.getElementById("modalUploadKokurikuler").style.display = "none";
    }

    function resetPreviewKokurikuler() {
      $("#upload-kok-ringkasan").html("");
      $("#tb-preview-kokurikuler").html("");
      $("#upload-kok-tabel-area").hide();
      $("#btn-simpan-upload-kokurikuler").prop("disabled", true);
    }

    function pesanUploadKokurikuler(teks, jenis) {
      var warna = { error: ["#fef2f2", "#991b1b", "#fecaca"], info: ["#eff6ff", "#1e40af", "#bfdbfe"], ok: ["#ecfdf5", "#065f46", "#a7f3d0"] }[jenis || "info"];
      return "<div style='background:" + warna[0] + "; color:" + warna[1] + "; border:1px solid " + warna[2] + "; padding:10px 12px; border-radius:8px;'>" + teks + "</div>";
    }

    // Isi sel: tampilkan "lama -> baru" bila berubah. Semua data di-escape.
    function selPerubahanKokurikuler(lama, baru, status) {
      if (status !== "UBAH" || lama === baru) {
        return "<div style='white-space: pre-wrap;'>" + escapeHtml(status === "ERROR" ? baru : lama) + "</div>";
      }
      return "<div style='white-space: pre-wrap; color:#9ca3af; text-decoration: line-through;'>" + (lama === "" ? "<i>(kosong)</i>" : escapeHtml(lama)) + "</div>"
           + "<div style='white-space: pre-wrap; background:#ecfdf5; color:#065f46; padding:2px 4px; border-radius:4px; margin-top:4px;'>" + (baru === "" ? "<i>(dikosongkan)</i>" : escapeHtml(baru)) + "</div>";
    }

    function previewUploadKokurikuler() {
      var file = $("#file-kokurikuler")[0].files[0];
      if (!file) { alert("Pilih file Excel terlebih dahulu."); return; }
      if (!/\.xlsx$/i.test(file.name)) { alert("Format file harus .xlsx (gunakan template dari halaman ini)."); return; }
      if (file.size > 2 * 1024 * 1024) { alert("Ukuran file melebihi 2 MB."); return; }

      var p  = identitasKelasAktif();
      var fd = new FormData();
      fd.append("file_excel", file);
      fd.append("kelas", p.kelas);
      fd.append("tahunAjaran", p.tahunAjaran);
      fd.append("semester", p.semester);

      resetPreviewKokurikuler();
      $("#upload-kok-ringkasan").html(pesanUploadKokurikuler("Memproses file . . ."));
      $("#btn-preview-kokurikuler").prop("disabled", true);

      $.ajax({
        url: "../proses/proses_preview_upload_kokurikuler_catatan.php",
        type: "POST",
        data: fd,
        processData: false,
        contentType: false,
        success: function (response) {
          var jdata = JSON.parse(response);
          if (!jdata.isSuccessful) {
            $("#upload-kok-ringkasan").html(pesanUploadKokurikuler(escapeHtml(jdata.msg), "error"));
            return;
          }

          var r = jdata.ringkasan;
          $(".upload-kok-col-kokurikuler").toggle(!!r.adaKokurikuler);

          var tb = "";
          for (var i = 0; i < jdata.data.length; i++) {
            var d = jdata.data[i];
            var bg = d.status === "ERROR" ? " style='background:#fef2f2;'" : "";
            var status = d.status === "UBAH"
              ? "<span style='color:#1d4ed8; font-weight:600;'>Diubah</span>"
              : d.status === "SAMA"
                ? "<span style='color:#6b7280;'>Tidak berubah</span>"
                : "<span style='color:#b91c1c; font-weight:600;'>Error</span><div style='color:#b91c1c; font-size:12px; white-space: normal;'>" + escapeHtml(d.keterangan) + "</div>";

            tb += "<tr" + bg + ">";
            tb += "<td style='text-align:center;'>" + escapeHtml(d.baris) + "</td>";
            tb += "<td style='text-align:center;'>" + escapeHtml(d.nis) + "</td>";
            tb += "<td class='breakword'>" + escapeHtml(d.nama) + "</td>";
            if (r.adaKokurikuler) {
              tb += "<td class='breakword'>" + selPerubahanKokurikuler(d.kokurikulerLama, d.kokurikulerBaru, d.status) + "</td>";
            }
            tb += "<td class='breakword'>" + selPerubahanKokurikuler(d.catatanLama, d.catatanBaru, d.status) + "</td>";
            tb += "<td style='text-align:center; white-space: normal;'>" + status + "</td>";
            tb += "</tr>";
          }
          $("#tb-preview-kokurikuler").html(tb);
          $("#upload-kok-tabel-area").show();

          var info = "<b>" + escapeHtml(r.total) + "</b> baris dibaca: "
                   + "<b>" + escapeHtml(r.ubah) + "</b> diubah, "
                   + escapeHtml(r.sama) + " tidak berubah, "
                   + "<b>" + escapeHtml(r.error) + "</b> error.";
          if (r.tidakAdaDiFile > 0) {
            info += " " + escapeHtml(r.tidakAdaDiFile) + " siswa kelas ini tidak ada di file (tidak diubah).";
          }
          info += "<br>" + escapeHtml(jdata.msg);
          // Panel ringkasan seragam dengan halaman upload lain: Total / Valid / Invalid (+ Diubah)
          var statHtml = "<div class='er-upload-ringkasan'>"
                       + erRenderStatUpload({ total: r.total, valid: Number(r.ubah) + Number(r.sama), invalid: r.error })
                       + "<span class='er-stat er-stat-total' title='Siswa yang isinya akan diperbarui'><i class='ti ti-pencil'></i>Diubah <b>" + escapeHtml(r.ubah) + "</b></span>"
                       + "</div>";
          $("#upload-kok-ringkasan").html(statHtml + pesanUploadKokurikuler(info, r.error > 0 ? "error" : (r.bisaSimpan ? "ok" : "info")));
          $("#btn-simpan-upload-kokurikuler").prop("disabled", !r.bisaSimpan);
        },
        complete: function () {
          $("#btn-preview-kokurikuler").prop("disabled", false);
        }
      });
    }

    function simpanUploadKokurikuler() {
      if (!confirm("Simpan perubahan kokurikuler / catatan wali kelas dari file Excel?")) {
        return;
      }
      $("#btn-simpan-upload-kokurikuler").prop("disabled", true);

      $.ajax({
        url: "../proses/proses_save_upload_kokurikuler_catatan.php",
        type: "POST",
        data: identitasKelasAktif(),
        success: function (response) {
          var jdata = JSON.parse(response);
          alert(jdata.msg);
          if (jdata.isSuccessful) {
            closeUploadKokurikuler();
            loadDataSiswa();
          } else {
            resetPreviewKokurikuler();
            $("#upload-kok-ringkasan").html(pesanUploadKokurikuler(escapeHtml(jdata.msg), "error"));
          }
        }
      });
    }

    function cetak() {
        var tempatDiberikan = $("#tempat-diberikan").val();
        var tglDiberikan    = $("#tgl-diberikan").val();
        var datasent        = $("#datasent").val();
        var tipe            = $("#tipe-cetak").val();
        var tahunPenilaian  = $("#data-tahun-penilaian").val();
        var semester        = $("#data-semester").val();
        var kelas           = $("#data-kelas").val();
        var url             = "";
        
        if(tipe == 'Massal') {
          url = 'cetak_rapor_massal?tahunAjaran='+tahunPenilaian+'&semester='+semester+'&kelas='+kelas+'&tglDiberikan='+tglDiberikan+'&tempatDiberikan='+tempatDiberikan;
        } else {
          url = 'cetak_rapor?datasent='+datasent+'&tglDiberikan='+tglDiberikan+'&tempatDiberikan='+tempatDiberikan;
        }

        if(tempatDiberikan == "" || tglDiberikan == ""){
          alert("isi data terlebih dahulu.");
          return;
        }
        
        window.open(url,'_blank');
    }

    function loadDataAbsensi(nis, namaSiswa, tahunPelajaran, kelas, semester){
      
      $.ajax({
        url: "../proses/proses_get_absensi_by_siswa.php",
        type: "POST",
            data: {
              nis               : nis,
              namaSiswa         : namaSiswa,
              tahunPelajaran    : tahunPelajaran,
              kelas             : kelas,
              semester          : semester
            },
        success: function(response){
          var jdata = JSON.parse(response);
          if(jdata.isSuccessful == true){
            var tb_siswa    = "";
            var op_page     = "";
            var v_selected  = "";
            
            $("#modal-absensi-nis").text(nis);
            $("#modal-absensi-nama-siswa").text(namaSiswa);
            $("#modal-absensi-tahun-ajaran").text(tahunPelajaran);
            $("#modal-absensi-semester").text(semester);
            $("#modal-absensi-kelas").text(kelas);

            for(var i=0; i < jdata.data.length; i++){
              tb_siswa += "<tr>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].KEHADIRAN) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].SAKIT) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].IZIN) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].TANPA_KETERANGAN) + "</td>";
              tb_siswa += "</tr>";
            }

            $("#tb-detil-absensi").html(tb_siswa);

          } else {
            $("#modal-absensi-nis").text(nis);
            $("#modal-absensi-nama-siswa").text(namaSiswa);
            $("#modal-absensi-tahun-ajaran").text(tahunPelajaran);
            $("#modal-absensi-semester").text(semester);
            $("#modal-absensi-kelas").text(kelas);
            $("#tb-detil-absensi").html("<tr><td colspan='6'><center>-- Data tidak ditemukan --</center></td></tr>");
          }
        }
      });
    }

    function loadDataScore(nis, namaSiswa, tahunAjaran, kelas, semester){

      $.ajax({
        url: "../proses/proses_get_score.php",
        type: "POST",
            data: {
              searchType            : 'NIS',
              searchVal             : nis,
              page                  : 1,
              jmlPerPage            : 100,
              searchTahunAjaran     : tahunAjaran,
              searchKelas           : kelas,
              searchSemester        : semester,
              statusAdmin           : window.statusAdmin
            },
        success: function(response){
          var jdata = JSON.parse(response);
          if(jdata.isSuccessful == true){
            var tb_siswa    = "";
            var op_page     = "";
            var v_selected  = "";
            $("#modal-mapel-nis").text(nis);
            $("#modal-mapel-nama-siswa").text(namaSiswa);
            $("#modal-mapel-tahun-ajaran").text(tahunAjaran);
            $("#modal-mapel-semester").text(semester);
            $("#modal-mapel-kelas").text(kelas);
            for(var i=0; i < jdata.data.length; i++){
              tb_siswa += "<tr style=''>";
              tb_siswa += "<td>" + escapeHtml(jdata.data[i].NOMOR) + "</td>";
              tb_siswa += "<td>" + escapeHtml(jdata.data[i].NAMA_MAPEL) + "</td>";
              tb_siswa += "<td>" + escapeHtml(jdata.data[i].NAMA_GURU) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].NILAI_AKHIR) + "</td>";
              tb_siswa += "<td><textarea cols='20' rows='1' readonly>" + escapeHtml(jdata.data[i].CP_PLUS) + "</textarea></td>";
              tb_siswa += "<td><textarea cols='20' rows='1' readonly>" + escapeHtml(jdata.data[i].CP_MIN) + "</textarea></td>";
              tb_siswa += "</tr>";
            }

            $("#tb-siswa-mapel").html(tb_siswa);

          } else {
            $("#modal-mapel-nis").text(nis);
            $("#modal-mapel-nama-siswa").text(namaSiswa);
            $("#modal-mapel-tahun-ajaran").text(tahunAjaran);
            $("#modal-mapel-semester").text(semester);
            $("#modal-mapel-kelas").text(kelas);
            $("#tb-siswa-mapel").html("<tr><td colspan='9'><center>-- Data tidak ditemukan --</center></td></tr>");
          }
        }
      });
    }
    
    function loadDataEskul(nis, namaSiswa, tahunAjaran, kelas, semester){

      $.ajax({
        url: "../proses/proses_get_ekstrakurikuler_grade_list.php",
        type: "POST",
            data: {
              searchType            : 'NIS',
              searchVal             : nis,
              page                  : 1,
              jmlPerPage            : 100,
              searchTahunAjaran     : tahunAjaran,
              searchKelas           : kelas,
              searchSemester        : semester,
              statusAdmin           : window.statusAdmin
            },
        success: function(response){
          var jdata = JSON.parse(response);
          if(jdata.isSuccessful == true){
            var tb_siswa    = "";
            var op_page     = "";
            var v_selected  = "";
            $("#modal-eskul-nis").text(nis);
            $("#modal-eskul-nama-siswa").text(namaSiswa);
            $("#modal-eskul-tahun-ajaran").text(tahunAjaran);
            $("#modal-eskul-semester").text(semester);
            $("#modal-eskul-kelas").text(kelas);
            for(var i=0; i < jdata.data.length; i++){
              tb_siswa += "<tr style=''>";
              tb_siswa += "<td>" + escapeHtml(jdata.data[i].NOMOR) + "</td>";
              tb_siswa += "<td>" + escapeHtml(jdata.data[i].NAMA_EKSTRAKURIKULER) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].NILAI_AKHIR) + "</td>";
              tb_siswa += "</tr>";
            }

            $("#tb-siswa-eskul").html(tb_siswa);

          } else {
            $("#modal-eskul-nis").text(nis);
            $("#modal-eskul-nama-siswa").text(namaSiswa);
            $("#modal-eskul-tahun-ajaran").text(tahunAjaran);
            $("#modal-eskul-semester").text(semester);
            $("#modal-eskul-kelas").text(kelas);
            $("#tb-siswa-eskul").html("<tr><td colspan='3'><center>-- Data tidak ditemukan --</center></td></tr>");
          }
        }
      });
    }

    
    function redaksiLulus(jenis,nis,tahunAjaran,kelas,semester){
      var catatan = '';


if($("#lsp_" + nis + "_" + tahunAjaran.replace("/", "_") + "_" + kelas.replace(".", "_") + "_" + semester).is(":checked"))
        {
          $("#ket-lulus-lsp_" + nis + "_" + tahunAjaran.replace("/", "_") + "_" + kelas.replace(".", "_") + "_" + semester).text("Lulus");
        } 
        else 
        {
          $("#ket-lulus-lsp_" + nis + "_" + tahunAjaran.replace("/", "_") + "_" + kelas.replace(".", "_") + "_" + semester).text("Tidak Lulus");
        }
    }
    

  </script>
</html>
