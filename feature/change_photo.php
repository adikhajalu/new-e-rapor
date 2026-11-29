<?php
  include_once '../includes/session.php';
  include_once '../includes/sidebar_menu.php';
  include_once '../includes/header.php';
  // Halaman akun: berlaku untuk semua pengguna yang login, hanya untuk foto miliknya sendiri.
  $punya_foto = $img_profile !== FOTO_PROFIL_DEFAULT;
?>

    <!-- [ Main Content ] start -->
    <div class="pc-container">
      <div class="pc-content">
        <div class="grid grid-cols-1 gap-x-6">
          <div class="col-span-1">
            <div class="card">
              <div class="card-header">
                <h5>Ubah Foto Profil</h5>
              </div>
              <div class="card-body">
                <div class="er-foto-profil">
                  <img id="foto-pratinjau" class="er-avatar er-avatar--lg" src="<?= htmlspecialchars($img_profile) ?>" alt="Foto profil <?= htmlspecialchars($session_nama) ?>" />

                  <div class="er-foto-profil__aksi">
                    <div>
                      <h6 class="mb-1"><?= htmlspecialchars($session_nama) ?></h6>
                      <span class="text-muted"><?= htmlspecialchars($session_user_id) ?></span>
                    </div>

                    <label class="er-foto-profil__pilih" for="foto">
                      <input type="file" id="foto" accept="image/jpeg,image/png,image/webp">
                      <i class="ti ti-upload"></i>
                      <span>
                        <span id="foto-nama" class="er-foto-profil__nama">Pilih foto…</span><br>
                        <span class="er-foto-profil__bantuan">JPG, PNG, atau WEBP. Maksimal 2 MB. Foto akan dipotong persegi.</span>
                      </span>
                    </label>

                    <div class="er-foto-profil__tombol">
                      <button id="btn-simpan" type="button" class="btn btn-primary" disabled><i class="ti ti-device-floppy"></i> Simpan Foto</button>
                      <button id="btn-batal" type="button" class="btn btn-secondary" hidden><i class="ti ti-arrow-back-up"></i> Batal</button>
                      <button id="btn-hapus" type="button" class="btn btn-danger" <?= $punya_foto ? '' : 'hidden' ?>><i class="ti ti-trash"></i> Hapus Foto</button>
                      <button id="btn-tutup" type="button" class="btn btn-warning"><i class="ti ti-x"></i> Tutup</button>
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

    <!-- Required Js -->
    <script src="../assets/js/plugins/simplebar.min.js"></script>
    <script src="../assets/js/plugins/popper.min.js"></script>
    <script src="../assets/js/icon/custom-icon.js"></script>
    <script src="../assets/js/plugins/feather.min.js"></script>
    <script src="../assets/js/component.js"></script>
    <script src="../assets/js/theme.js"></script>
    <script src="../assets/js/script.js"></script>

    <script>
      layout_change('false');
      layout_theme_sidebar_change('dark');
      change_box_container('false');
      layout_caption_change('true');
      layout_rtl_change('false');
      preset_change('preset-1');
      main_layout_change('vertical');
    </script>

  </body>
  <!-- [Body] end -->

  <script type="text/javascript">
    var FOTO_MAKS_BYTE = <?= (int) FOTO_PROFIL_MAKS_BYTE ?>;
    var FOTO_SAAT_INI  = <?= json_encode($img_profile, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
    var urlPratinjau   = null;

    $(document).ready(function(){
        $("#foto").on("change", function(){
            var file = this.files && this.files[0];
            if (!file) { resetPilihan(); return; }

            if (["image/jpeg", "image/png", "image/webp"].indexOf(file.type) === -1) {
                alert("Format foto harus JPG, PNG, atau WEBP.");
                resetPilihan();
                return;
            }
            if (file.size > FOTO_MAKS_BYTE) {
                alert("Ukuran foto maksimal 2 MB.");
                resetPilihan();
                return;
            }

            if (urlPratinjau) { URL.revokeObjectURL(urlPratinjau); }
            urlPratinjau = URL.createObjectURL(file);
            $("#foto-pratinjau").attr("src", urlPratinjau);
            $("#foto-nama").text(file.name);
            $("#btn-simpan").prop("disabled", false);
            $("#btn-batal").prop("hidden", false);
        });

        $("#btn-batal").click(resetPilihan);

        $("#btn-simpan").click(function(){
            var file = $("#foto")[0].files[0];
            if (!file) { return; }

            var formData = new FormData();
            formData.append("foto", file);
            var $btn = $(this).prop("disabled", true);

            $.ajax({
                url: "../proses/proses_upload_foto_profil.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response){
                    var jdata = JSON.parse(response);
                    alert(jdata.msg);
                    if (jdata.isSuccessful == true) {
                        terapkanFoto(jdata.data.url, true);
                    } else {
                        $btn.prop("disabled", false);
                    }
                },
                error: function(){ $btn.prop("disabled", false); }
            });
        });

        $("#btn-hapus").click(function(){
            if (!confirm("Hapus foto profil dan kembali ke foto bawaan?")) { return; }
            $.ajax({
                url: "../proses/proses_hapus_foto_profil.php",
                type: "POST",
                success: function(response){
                    var jdata = JSON.parse(response);
                    alert(jdata.msg);
                    if (jdata.isSuccessful == true) {
                        terapkanFoto(jdata.data.url, false);
                    }
                }
            });
        });

        $("#btn-tutup").click(function(){
            window.location.href = "../dashboard";
        });
    });

    // Kembalikan pratinjau ke foto yang tersimpan.
    function resetPilihan()
    {
        if (urlPratinjau) { URL.revokeObjectURL(urlPratinjau); urlPratinjau = null; }
        $("#foto").val("");
        $("#foto-pratinjau").attr("src", FOTO_SAAT_INI);
        $("#foto-nama").text("Pilih foto…");
        $("#btn-simpan").prop("disabled", true);
        $("#btn-batal").prop("hidden", true);
    }

    // Foto baru tersimpan / dihapus: perbarui pratinjau dan foto di header tanpa memuat ulang halaman.
    function terapkanFoto(url, punyaFoto)
    {
        FOTO_SAAT_INI = url;
        resetPilihan();
        $(".er-foto-akun").attr("src", url);
        $("#btn-hapus").prop("hidden", !punyaFoto);
    }
  </script>
</html>
