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
          <div class="col-span-1 xl:col-span-2 md:col-span-6">
            <div class="card table-card">
              <!--  -->
                <div class="card-body !p-10">
                    <h4 class="text-left font-medium mb-4"><center>Upload Data Penilaian Ekstrakurikuler Siswa Massal</center></h4> <br>
                    <form method="post" id="upload-form" enctype="multipart/form-data">
                        <div class="grid grid-cols-12 gap-3 mb-3">
                            <div class="col-span-4 sm:col-span-3">
                                <select name="" id="select-tahun-ajaran" class="form-control" onchange="selectedTahunAjaran()"></select>
                            </div>
                            <div class="col-span-4 sm:col-span-3">
                                <select name="" id="select-semester" class="form-control" onchange="selectedSemsester()" disabled>
                                    <option value="">-- Pilih Semester --</option>
                                    <option value="Gasal">Gasal</option>
                                    <option value="Genap">Genap</option>
                                </select>
                            </div>
                            <div class="col-span-4 sm:col-span-3">
                                <select name="" id="select-ekstrakurikuler" class="form-control" onchange="selectedEkstrakurikuler()" disabled>
                                    <option value="">-- Pilih Ekstrakurikuler --</option>
                                </select>
                            </div>
                            <div class="col-span-4 sm:col-span-3">
                                 <input type="number" id="jml-data" maxlength="10"  class="form-control" placeholder="Jumlah Data Upload" disabled>
                            </div>
                            <div class="col-span-6 sm:col-span-6">
                                <a class="btn btn-success" id="btn-download-template">Download Template</a><br>
                                <span style="color:red">*daftar siswa yang muncul pada template adalah siswa yang belum pernah dilakukan penilaian</span>
                            </div>
                        </div>
                        <hr><br>
                        <div class="grid grid-cols-12 gap-3 mb-3">
                            <div class="col-span-12 sm:col-span-6">
                                <input type="file" id="file_excel" name="file_excel" class="form-control" accept=".xls,.xlsx">
                                <small class="text-muted">Format file: XLS, XLSX. Max size: 5MB</small>
                            </div>
                            <div class="col-span-12 sm:col-span-6">
                                <button id="btn-upload" type="button" class="btn btn-primary mx-auto shadow-2xl">Upload File</button>
                            </div>
                        </div>
                    </form>
                    <div id="preview-data" class="mt-4" style="display:none;">
                        <h5>Preview Data:</h5>
                        <div style='display: inline-block'>
                             <label class="er-filter-invalid" for="kat-status-valid" title="Tampilkan hanya baris yang tidak valid"><input id="kat-status-valid" type="checkbox"><i class="ti ti-alert-triangle er-filter-invalid__icon"></i><span class="er-filter-invalid__text">Lihat Hanya Data Invalid</span><span class="er-filter-invalid__count" hidden></span></label>
                        </div>
                        <div class="table-responsive">
                            <table class="table" id="preview-table">
                                <thead>
                                    <tr>
                                        <th>Status Valid</th>
                                        <th>Keterangan</th>
                                        <th>Tahun Ajaran</th>
                                        <th>Semester</th>
                                        <th>Kelas</th>
                                        <th>ID Ekstrakurikuler</th>
                                        <th>Nama Ekstrakurikuler</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>NA</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <button id="btn-save-all" class="btn btn-success mt-3" style="display:none;">Simpan Data</button>
                        <button id="btn-clear" class="btn btn-danger mt-3" style="display:none;">Hapus Semua Data</button>
                        <button id="btn-clear-invalid" class="btn btn-danger mt-3" style="display:none;">Hapus Data Invalid</button>
                        <a href="daftar_nilai_ekstrakurikuler" id="btn-close" class="btn btn-warning mt-3" style="display:none;">Tutup</a>
                    </div>
                </div>

              <!--  -->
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
            generateTahunAjaran2();
            loadDataPenilaianTemp('Y');

            $("#kat-status-valid").change(function() {
                if(this.checked) 
                {
                    loadDataPenilaianTemp('T');
                }
                else
                {
                    loadDataPenilaianTemp('Y');
                }
            });

            $("#select-semester").prop("style","background-color:#D3D3D3 !important");
            $("#select-ekstrakurikuler").prop("style","background-color:#D3D3D3 !important");
            $("#jml-data").prop("style","background-color:#DCDCDC !important");
            
            $("#btn-clear").click(function(){
                if(confirm("Apakah Anda yakin akan menghapus semua data preview?")){
                    clearDataTemp();
                }
            });
            
            $("#btn-clear-invalid").click(function(){
                if(confirm("Apakah Anda yakin akan semua menghapus data tidak valid?")){
                    clearInvalidDataTemp();
                }
            })

            $("#btn-upload").click(function(){
                var formData = new FormData();
                var file = $('#file_excel')[0].files[0];
                formData.append('file_excel', file);

                $("#loader-overlay").css("display", "flex");
                $.ajax({
                    url: '../proses/proses_preview_upload_grade.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response){
                        var data = JSON.parse(response);
                        if(data.isSuccessful){
                            loadDataPenilaianTemp('Y');
                        } else {
                            $("#loader-overlay").css("display", "none");
                            alert(data.msg);
                        }
                    }
                });
            });

            $("#btn-save-all").click(function(){
                if(confirm("Apakah Anda yakin akan menyimpan semua data?")){
                    $("#loader-overlay").css("display", "flex");
                    $.ajax({
                        url: '../proses/proses_save_upload_grade.php',
                        type: 'POST',
                        data: {},
                        success: function(response){
                            var result = JSON.parse(response);
                            if(result.isSuccessful == true)
                            {
                                alert(result.msg);
                                clearDataTemp();
                            }
                            else
                            {
                                $("#loader-overlay").css("display", "none");
                                alert(result.msg);
                                location.reload();
                            }
                        }
                    });
                }
            });

            $("#btn-download-template").click(function(){
                var idExrSplit          = $("#select-ekstrakurikuler").val();
                var idEkstrakurikuler   = idExrSplit ? idExrSplit.split('#')[0] : "";
                var namaEkstrakurikuler = idExrSplit ? idExrSplit.split('#')[1] : "";
                var tahunAjaran      = $("#select-tahun-ajaran").val();
                var semester            = $("#select-semester").val();
                var jmlData             = $("#jml-data").val();

                if(tahunAjaran === "" || semester === "" || jmlData === "" || idEkstrakurikuler === ""){
                    alert("Tahun Ajaran, Semester, Ekstrakurikuler, dan Jumlah Data harus diisi.");
                    return false;
                }
                else
                {
                    downloadTemplate(idEkstrakurikuler,namaEkstrakurikuler,tahunAjaran,semester,jmlData);
                }
            });
        });

        function tambah() {
            alert("Silakan hubungi administrator untuk menambahkan data semester baru.");
        }

        function showPreview(data) {
            window.previewData = data;
            var tbody = "";
            $("#preview-table tbody").html(tbody);
            data.forEach(function(row){
                var statusValid = "";
                if(row.STATUS_VALID == "Y"){
                    statusValid = "<center><span class='er-status er-status-yes' title='Valid' aria-label='Valid'><i class='ti ti-check'></i></span></center>";
                } else {
                    statusValid = "<center><span class='er-status er-status-bad' title='Tidak Valid' aria-label='Tidak Valid'><i class='ti ti-x'></i></span></center>";
                }
                
                tbody += `<tr>
                    <td>${statusValid}</td>
                    <td><textarea rows="2" style="font-weight:bolder; min-width:100px; max-width:300px;">`+escapeHtml(row.KETERANGAN)+`</textarea></td>
                    <td>${escapeHtml(row.TAHUN_PELAJARAN)}</td>
                    <td>${escapeHtml(row.SEMESTER)}</td>
                    <td>${escapeHtml(row.KELAS)}</td>
                    <td>${escapeHtml(row.ID_EKSTRAKURIKULER)}</td>
                    <td>${escapeHtml(row.NAMA_EKSTRAKURIKULER)}</td>
                    <td>${escapeHtml(row.NIS)}</td>
                    <td>${escapeHtml(row.NAMA_SISWA)}</td>
                    <td>${escapeHtml(row.NILAI_AKHIR)}</td>
                </tr>`;
            });
            $("#preview-table tbody").html(tbody);
            $("#preview-data").show();
            $("#btn-save-all").show();
            $("#btn-clear").show();
            $("#btn-clear-invalid").show();
            $("#btn-close").show();
            $("#file_excel").val('');
            $("#loader-overlay").css("display", "none");
        }

        function loadDataPenilaianTemp(val) {
            $("#loader-overlay").css("display", "flex");
            $.ajax({
                url: '../proses/proses_get_penilaian_exr_temp_list.php',
                type: 'POST',
                data: {statusValid:val},
                success: function(response){
                    var data = JSON.parse(response);
                    if(data.isSuccessful && data.data.length > 0){
                        showPreview(data.data);
                    }
                    else
                    {
                        var tbody = "`<tr><td colspan='13'><center>-- Belum tersedia data upload --</center></td></tr>"
                        $("#preview-table tbody").html(tbody);
                        $("#preview-data").show();
                        $("#btn-close").show();
                        $("#loader-overlay").css("display", "none");
                    }
                }
            });
        }

        function clearDataTemp() {
            $("#loader-overlay").css("display", "flex");
            $.ajax({
                url: '../proses/proses_delete_penilaian_exr_temp.php',
                type: 'POST',
                data: {},
                success: function(response){
                    var data = JSON.parse(response);
                    if(data.isSuccessful){
                        $("#loader-overlay").css("display", "none");
                        location.reload();
                    } else {
                        $("#loader-overlay").css("display", "none");
                        alert(data.msg);
                    }
                }
            });
        }

        function selectedTahunAjaran() {
            var tahunAjaran = $("#select-tahun-ajaran").val();
            var semester = $("#select-semester").val();

            if(tahunAjaran !== ""){
                $("#select-semester").prop("disabled", false);
                $("#select-semester").prop("style","background-color:white !important;");
                if(tahunAjaran === "tambah"){
                    alert("Silakan hubungi administrator untuk menambahkan data tahun pelajaran baru.");
                    $("#select-tahun-ajaran").val("");
                }
            } else {
                $("#select-semester").prop("disabled", true);
                $("#select-semester").val("");
                $("#select-semester").prop("style","background-color:#D3D3D3 !important;");
            }

            if(semester !== ""){
                loadEkstrakurikuler();
                $("#select-ekstrakurikuler").prop("disabled", false);
                $("#select-semester").prop("style","background-color:white !important;");
            }   
        }

        function selectedSemsester() {
            var semester = $("#select-semester").val();
            if(semester !== ""){
                loadEkstrakurikuler();
                $("#select-ekstrakurikuler").prop("disabled", false);
                $("#select-ekstrakurikuler").prop("style","background-color:white !important;");
            } else {
                $("#select-ekstrakurikuler").prop("disabled", true);
                $("#select-ekstrakurikuler").val("");
                $("#select-ekstrakurikuler").prop("style","background-color:#D3D3D3 !important;");
                $("#jml-data").prop("style","background-color:#DCDCDC !important;");
            }
        }

        function loadEkstrakurikuler() {
            var tahunAjaran = $("#select-tahun-ajaran").val();
            var semester = $("#select-semester").val();
            $("#loader-overlay").css("display", "flex");
            $.ajax({
                url: '../proses/proses_get_ekstrakurikuler.php',
                type: 'POST',
                data: {
                    tahunAjaran  : tahunAjaran,
                    semester        : semester
                },
                success: function(response){
                    var data = JSON.parse(response);
                    if(data.isSuccessful){
                        var options = '<option value="">-- Pilih Ekstrakurikuler --</option>';
                        data.data.forEach(function(row){
                            options += `<option value="${escapeHtml(row.ID_EKSTRAKURIKULER)}#${escapeHtml(row.NAMA_EKSTRAKURIKULER)}">${escapeHtml(row.NAMA_EKSTRAKURIKULER)}</option>`;
                        });
                        $("#select-ekstrakurikuler").html(options);
                        $("#select-ekstrakurikuler").prop("style","background-color:white !important;");
                        $("#loader-overlay").css("display", "none");
                    } else {
                        $("#loader-overlay").css("display", "none");
                        alert(data.msg);
                        $("#select-ekstrakurikuler").html('<option value="">-- Pilih Ekstrakurikuler --</option>');
                        $("#select-ekstrakurikuler").prop("disabled", true);
                        $("#select-ekstrakurikuler").prop("style","background-color:#D3D3D3 !important;");
                        $("#jml-data").prop("style","background-color:#DCDCDC !important;");
                    }
                }
            });
        }

        function selectedEkstrakurikuler() {
            var selectMataPelajaran = $("#select-ekstrakurikuler").val();
            if(selectMataPelajaran === ""){
                $("#jml-data").val("");
                $("#jml-data").prop("disabled", true);
                $("#jml-data").prop("style","background-color:#DCDCDC !important;");
                return false;
            }
            else
            {   
                $("#jml-data").prop("disabled", false);
                $("#jml-data").prop("style","background-color:white !important;");
            }
        }

        function downloadTemplate(idEkstrakurikuler,namaEkstrakurikuler,tahunAjaran,semester,jmlData)
        {
             $("#loader-overlay").css("display", "flex");
            $.ajax({
                url: '../proses/proses_validasi_download_template_grade.php',
                type: 'POST',
                data: {
                    idEkstrakurikuler   : idEkstrakurikuler,
                    namaEkstrakurikuler : namaEkstrakurikuler,
                    tahunAjaran      : tahunAjaran,
                    semester            : semester
                },
                success: function(response){
                    var data = JSON.parse(response);
                    if(data.isSuccessful == true)
                    {
                        var url = `download_template_grade.php?idEkstrakurikuler=${encodeURIComponent(idEkstrakurikuler)}&namaEkstrakurikuler=${encodeURIComponent(namaEkstrakurikuler)}&tahunAjaran=${encodeURIComponent(tahunAjaran)}&semester=${encodeURIComponent(semester)}&jmlData=${encodeURIComponent(jmlData)}`;
                        window.location.href = url;
                        setTimeout(() => {
                            $("#loader-overlay").css("display", "none");
                        }, 3000);
                    }
                    else
                    {
                        $("#loader-overlay").css("display", "none");
                        alert(data.msg);
                    }
                }
            });
        }
        
        function clearInvalidDataTemp() {
            $("#loader-overlay").css("display", "flex");
            $.ajax({
                url: '../proses/proses_delete_invalid_grade_temp.php',
                type: 'POST',
                data: {},
                success: function(response){
                    var data = JSON.parse(response);
                    if(data.isSuccessful){
                        $("#loader-overlay").css("display", "none");
                        location.reload();
                    } else {
                        $("#loader-overlay").css("display", "none");
                        alert(data.msg);
                    }
                }
            });
        }

    </script>
</html>
