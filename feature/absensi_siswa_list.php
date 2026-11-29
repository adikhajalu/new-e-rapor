<?php
  include_once '../includes/session.php';
  require_role('KESISWAAN');
  include_once '../includes/sidebar_menu.php';
  include_once '../includes/header.php';
?>

    <!-- [ Main Content ] start -->
    <div class="pc-container">
      <div class="pc-content">

        <!-- [ Main Content ] start -->
        <div class="grid grid-cols-1 gap-x-6">
          <div class="col-span-1 xl:col-span-8 md:col-span-6">
            <div class="card table-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <center><h4>Absensi Siswa</h4></center><br>
                <!-- [ breadcrumb ] start -->
                <div class="page-header" style="margin-top: -20px;">
                  <div class="me-auto pc-mob-drp">
                    <ul class="inline-flex *:min-h-header-height *:inline-flex *:items-center">
                      <li class="dropdown pc-h-item">
                        <a class="pc-head-link dropdown-toggle me-0" data-pc-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                          <i data-feather="plus" style='display: inline-block'></i> Tambah Data Absensi
                        </a>
                        <div class="dropdown-menu pc-h-dropdown drp-search">
                          <form class="px-2 py-1">
                            <a type="button" href="satuan_absensi" id="btn-insert-score" type="button" class="btn btn-secondary">&nbsp;&nbsp;&nbsp;Satuan&nbsp;&nbsp;&nbsp;</a><br><br>
                            <a type="button" href="upload_absensi" id="btn-upload-score" type="button" class="btn btn-secondary">&nbsp;&nbsp;&nbsp;&nbsp;Massal&nbsp;&nbsp;&nbsp;&nbsp;</a>
                          </form>
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
                <!-- [ breadcrumb ] end -->
                <div id="search-area" style="width: 1500px;">
                  <div style="display: flex; align-items: center; gap: 10px;">
                    <span>Cari : </span>
                    <div style="width: 150px;">
                      <select id="search-type" class="form-control" onchange="placeholderSearch(this.value)">
                        <option value="">--Pencari--</option>
                        <option value="NIS">NIS</option>
                        <option value="NAMA_SISWA">Nama Siswa</option>
                        <option value="KELAS">Kelas</option>
                      </select>
                    </div>
                    <div style="display: flex; gap: 10px;">
                      <input id="search-val" style="width: 160px;" type="text" class="form-control" placeholder="Pilih Pencari..." />
                    </div>
                    <span>Lainnya : </span>
                    <div style="display: flex; gap: 10px;">
                      <input id="search-semester" style="width: 120px;" type="text" class="form-control" placeholder="Semester . . ." />
                    </div>
                    <div style="display: flex; gap: 10px;">
                      <input id="search-tahun-pelajaran" style="width: 165px;" type="text" class="form-control" placeholder="Tahun Ajaran . . ." />
                      <button id="btn-search-siswa" type="button" class="btn btn-primary">Cari</button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead>
                      <tr style="text-align: center; font-weight: bold;">
                        <td width="5%">No</td>
                        <td width="8%">Tahun Ajaran</td>
                        <td width="8%">Semester</td>
                        <td width="5%">Kelas</td>
                        <td width="9%">NIS</td>
                        <td>Nama Siswa</td>
                        <td>Hadir</td>
                        <td>Sakit</td>
                        <td>Izin</td>
                        <td>Tanpa Keterangan</td>
                        <td width="10%">Action</td>
                      </tr>
                    </thead>
                    <tbody id="tb-siswa"></tbody>
                  </table>

                  <br>
                    
                  <div id="page-area" style="width: 100%; padding-left: 15px; padding-right: 15px; margin-top: 10px;">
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
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- [ Main Content ] end -->
      </div>
    </div>
    <!-- [ Main Content ] end -->
 
    <!-- Required Js -->
    <script src="../assets/js/plugins/simplebar.min.js"></script>
    <script src="../assets/js/plugins/popper.min.js"></script>
    <script src="../assets/js/icon/custom-icon.js"></script>
    <script src="../assets/js/plugins/feather.min.js"></script>
    <script src="../assets/js/component.js"></script>
    <script src="../assets/js/theme.js"></script>
    <script src="../assets/js/script.js"></script>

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

  <script type="text/javascript">
    $(document).ready(function(){
      loadDataAbsensi('','','','',1,10);

      $("#btn-search-siswa").click(function(){
        var searchType            = $("#search-type").val();
        var searchVal             = $("#search-val").val();
        var page                  = 1; // pencarian baru selalu mulai dari halaman 1
        var jmlPerPage            = $("#select-jml-per-page").val();
        var searchSemester        = $("#search-semester").val();
        var searchTahunAjaran  = $("#search-tahun-pelajaran").val();
        
        if((searchType == "" || searchVal == "") && searchSemester == "" && searchTahunAjaran == ""){
          loadDataAbsensi('','','','',1,jmlPerPage);
        } else {
          loadDataAbsensi(searchType,searchVal,searchSemester,searchTahunAjaran,page,jmlPerPage);
        }
      });

      $("#select-jml-per-page, #select-page").on('change', function(){
        // Filter pencarian tetap berlaku saat berpindah halaman.
        // Ganti jumlah baris per halaman -> kembali ke halaman 1.
        if (this.id === "select-jml-per-page") { $("#select-page").val("1"); }
        var searchType            = $("#search-type").val();
        var searchVal             = $("#search-val").val();
        var page                  = $("#select-page").val();
        var jmlPerPage            = $("#select-jml-per-page").val();
        var searchSemester        = $("#search-semester").val();
        var searchTahunAjaran  = $("#search-tahun-pelajaran").val();
        
        loadDataAbsensi(searchType,searchVal,searchSemester,searchTahunAjaran,page,jmlPerPage);
        
      });

    });

    function loadDataAbsensi(searchType,searchVal,searchSemester,searchTahunAjaran,page,jmlPerPage){
      if(page == null || page == "" || page == 0)
      {
        page = 1;
      }

      if(jmlPerPage == null || jmlPerPage == "" || jmlPerPage == 0)
        {
        jmlPerPage = 10;
      }

      $.ajax({
        url: "../proses/proses_get_absensi_list.php",
        type: "POST",
            data: {
              searchType            : searchType,
              searchVal             : searchVal,
              page                  : page,
              jmlPerPage            : jmlPerPage,
              searchSemester        : searchSemester,
              searchTahunAjaran  : searchTahunAjaran
            },
        success: function(response){
          var jdata = JSON.parse(response);
          if(jdata.isSuccessful == true){
            var tb_siswa    = "";
            var op_page     = "";
            var v_selected  = "";
            for(var i=0; i < jdata.data.length; i++){
              tb_siswa += "<tr>";
              tb_siswa += "<td>" + escapeHtml(jdata.data[i].NOMOR) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].TAHUN_PELAJARAN) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].SEMESTER) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].KELAS) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].NIS) + "</td>";
              tb_siswa += "<td>" + escapeHtml(jdata.data[i].NAMA_SISWA) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].KEHADIRAN) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].SAKIT) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].IZIN) + "</td>";
              tb_siswa += "<td style='text-align: center;'>" + escapeHtml(jdata.data[i].TANPA_KETERANGAN) + "</td>";
              tb_siswa += `<td style='text-align: center;'>
                              <a href='ubah_absensi?datasent=` + encodeURIComponent(encryptJSON({
                                  nis: jdata.data[i].NIS,
                                  namaSiswa: jdata.data[i].NAMA_SISWA,
                                  kelas: jdata.data[i].KELAS,
                                  semester: jdata.data[i].SEMESTER,
                                  tahunAjaran: jdata.data[i].TAHUN_PELAJARAN,
                                  kehadiran: jdata.data[i].KEHADIRAN,
                                  sakit: jdata.data[i].SAKIT,
                                  izin: jdata.data[i].IZIN,
                                  tanpaKeterangan: jdata.data[i].TANPA_KETERANGAN,
                              }, '<?=$session_key?>')) + `'>
                                  <span class='er-act er-act-edit' title='ubah' aria-label='ubah'><i class='ti ti-pencil'></i></span>
                              </a>
                              <a id='btn-delete-siswa' href='#' onclick='deleteDataAbsensiSiswa("` + escapeJsAttr(jdata.data[i].NIS) + `","` + escapeJsAttr(jdata.data[i].KELAS) + `","` + escapeJsAttr(jdata.data[i].SEMESTER) + `","` + escapeJsAttr(jdata.data[i].TAHUN_PELAJARAN) + `")'>
                                  <span class='er-act er-act-delete' title='hapus' aria-label='hapus'><i class='ti ti-trash'></i></span>
                              </a>
                          </td>`;
              tb_siswa += "</tr>";
            }

            $("#tb-siswa").html(tb_siswa);
            $("#jml-page").html(escapeHtml(jdata.jml_page));
            $("#jml-data").html(escapeHtml(jdata.jml_data));
            $("#select-jml-per-page [value='"+jmlPerPage+"']").prop('selected', true);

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
            $("#tb-siswa").html("<tr><td colspan='11'><center>-- Data tidak ditemukan --</center></td></tr>");
          }
        }
      });
    }

    function deleteDataAbsensiSiswa(nis,kelas,semester,tahunAjaran){
      if(nis == ""  || kelas == "" || tahunAjaran == ""  || semester == "" ){
        alert("Data Penilaian tidak ditemukan.");
        return false;
      }
      
      var konfirmasi = confirm("Apakah Anda yakin ingin menghapus data Penilaian?");
      if(!konfirmasi) {
        return false;
      }

      $.ajax({
        url: "../proses/proses_delete_absensi_siswa.php",
        type: "POST",
            data: {
              nis               : nis,
              kelas             : kelas,
              tahunAjaran    : tahunAjaran,
              semester          : semester
            },
        success: function(response){
          var jdata = JSON.parse(response);
          if(jdata.isSuccessful == true){
            alert(jdata.msg);

            $("#search-type").val("");
            $("#search-val").val("");
            $("#search-semester").val("");
            $("#search-tahun-pelajaran").val("");
            var searchType            = $("#search-type").val();
            var searchVal             = $("#search-val").val();
            var page                  = $("#select-page").val();
            var jmlPerPage            = $("#select-jml-per-page").val();
            var searchSemester        = $("#search-semester").val();
            var searchTahunAjaran  = $("#search-tahun-pelajaran").val();
            
            loadDataAbsensi(searchType,searchVal,searchSemester,searchTahunAjaran,page,jmlPerPage);

          } else {
            alert("Gagal memuat data penilaian.");
          }
        }
      });
    }

  </script>
</html>
