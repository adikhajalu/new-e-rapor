 <!-- [ Header Topbar ] start -->
<header class="pc-header">
  <div class="header-wrapper flex max-sm:px-[15px] px-[25px] grow"><!-- [Mobile Media Block] start -->
<div class="me-auto pc-mob-drp">
  <ul class="inline-flex *:min-h-header-height *:inline-flex *:items-center">
    <!-- ======= Menu collapse Icon ===== -->
    <li class="pc-h-item pc-sidebar-collapse max-lg:hidden lg:inline-flex">
      <a href="#" class="pc-head-link ltr:!ml-0 rtl:!mr-0" id="sidebar-hide">
        <i data-feather="menu"></i>
      </a>
    </li>
    <li class="pc-h-item pc-sidebar-popup lg:hidden">
      <a href="#" class="pc-head-link ltr:!ml-0 rtl:!mr-0" id="mobile-collapse">
        <i data-feather="menu"></i>
      </a>
    </li>
    <!-- <li class="dropdown pc-h-item">
      <a class="pc-head-link dropdown-toggle me-0" data-pc-toggle="dropdown" href="#" role="button"
        aria-haspopup="false" aria-expanded="false">
        <i data-feather="search"></i>
      </a>
      <div class="dropdown-menu pc-h-dropdown drp-search">
        <form class="px-2 py-1">
          <input type="search" class="form-control !border-0 !shadow-none" placeholder="Search here. . ." />
        </form>
      </div>
    </li> -->
  </ul>
</div>
<!-- [Mobile Media Block end] -->
<div class="ms-auto">
  <ul class="inline-flex *:min-h-header-height *:inline-flex *:items-center">
    <li class="dropdown pc-h-item">
      <a class="pc-head-link dropdown-toggle me-0" data-pc-toggle="dropdown" href="#" role="button"
        aria-haspopup="false" aria-expanded="false">
        <i data-feather="sun"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
        <a href="#!" class="dropdown-item" onclick="layout_change('dark');icon_color_change('dark')">
          <i data-feather="moon"></i>
          <span>Dark</span>
        </a>
        <a href="#!" class="dropdown-item" onclick="layout_change('light');icon_color_change('light')">
          <i data-feather="sun"></i>
          <span>Light</span>
        </a>
        <a href="#!" class="dropdown-item" onclick="layout_change_default()">
          <i data-feather="settings"></i>
          <span>Default</span>
        </a>
      </div>
    </li>
    <li class="dropdown pc-h-item header-user-profile">
      <div class="er-user-chip pc-head-link dropdown-toggle arrow-none me-0" data-pc-toggle="dropdown" role="button" aria-haspopup="false" data-pc-auto-close="outside" aria-expanded="false">
        <a href="#" class="er-user-chip__foto">
          <img class="er-foto-akun" src="<?= htmlspecialchars($img_profile) ?>" alt="" />
        </a>
        <h6><?= htmlspecialchars($session_nama) ?></h6>
      </div>
      <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown p-2 overflow-hidden">
        <div class="dropdown-header flex items-center justify-between py-4 px-5 bg-primary-500">
          <div class="flex mb-1 items-center">
            <div class="shrink-0">
              <img src="<?= htmlspecialchars($img_profile) ?>" alt="user-image" class="er-avatar er-avatar--sm er-foto-akun" />
            </div>
            <div class="grow ms-3">
              <h6 class="mb-1 text-white"><?= htmlspecialchars($session_nama) ?></h6>
              <span class="text-white"><?= htmlspecialchars($session_user_id) ?></span><br>
              <span class="text-white"><?= htmlspecialchars($session_posisi_jabatan) ?></span>
            </div>
          </div>
        </div>
        <div class="dropdown-body py-4 px-5">
          <div class="profile-notification-scroll position-relative" style="max-height: calc(100vh - 225px)">
            <a id="change-pwd" class="dropdown-item">
              <span>
                <svg class="pc-icon text-muted me-2 inline-block">
                  <use xlink:href="#custom-lock-outline"></use>
                </svg>
                <span>Ubah Kata Sandi</span>
              </span>
            </a>
            <a href="../feature/ubah_foto_profil" class="dropdown-item">
              <span>
                <i class="ti ti-camera text-muted me-2 inline-block"></i>
                <span>Ubah Foto Profil</span>
              </span>
            </a>
            <div class="grid my-3">
              <button id="btn-logout" class="btn btn-primary flex items-center justify-center">
                <svg class="pc-icon me-2 w-[22px] h-[22px]">
                  <use xlink:href="#custom-logout-1-outline"></use>
                </svg>
                Logout
              </button>
            </div>
          </div>
        </div>
      </div>
    </li>
  </ul>
</div></div>
</header>

<script src="../assets/js/secure-encrypt.js"></script>
<!-- [ Header ] end -->
<script type="text/javascript">
  $(document).ready(function(){
    $("#change-pwd").click(function(e){
      window.location.href = "../feature/ubah_password?datasent=" + encodeURIComponent(encryptJSON({nip: <?= json_encode($session_user_id, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>}, '<?=$session_key?>'));  
    });
    $("#btn-logout").click(function(){
        $.ajax({
            url: "../proses/proses_logout.php",
            type: "POST",
            data: {
                action : 'logout'
            },
            success: function(response){
            var jdata = JSON.parse(response);
            if(jdata.isSuccessful == true){
                window.location.href = "../";
            } else {
                alert("Gagal logout, coba beberapa saat lagi.");
            }
            }
        });
    });
  });

  
  // Ikon aksi kini berupa ikon font (.er-act) yang mengikuti warna tema lewat CSS,
  // jadi penukaran gambar terang/gelap hanya berlaku untuk sisa ikon <img> lama (jika ada).
  function icon_color_change(theme)
  {
    if(theme == 'light')
    {
      $("img[id^='icon-act-edit']").attr({src: '../assets/images/edit-orange.png',width:'30px'});
      $("img[id^='icon-act-delete']").attr({src: '../assets/images/delete-red.png',width:'30px'});
    } else {
      $("img[id^='icon-act-edit']").attr({src: '../assets/images/edit-white.png',width:'30px'});
      $("img[id^='icon-act-delete']").attr({src: '../assets/images/delete-white.png',width:'30px'});
    }
  }

</script>
