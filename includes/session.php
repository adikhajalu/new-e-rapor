<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    require_once __DIR__ . '/auth.php';

    if (!isset($_SESSION['user_id'])) {
        auth_deny_unauthenticated();
    }

    // Tolak request AJAX tanpa token CSRF yang valid (sebelum aksi apa pun dijalankan).
    csrf_verify_api_request();

    auth_enforce_password_change();

    $session_csrf_token     = csrf_token();

    $session_user_id        = $_SESSION['user_id'];
    $session_nama           = $_SESSION['nama'] ?? '';
    $session_posisi_jabatan = $_SESSION['POSISI_JABATAN'] ?? '';
    // Key acak per sesi, hanya dipakai untuk menyamarkan parameter URL (?datasent=) di browser.
    $session_key            = $_SESSION['key_value'] ?? '';
    $session_st_kepsek      = $_SESSION['STATUS_KEPALA_SEKOLAH'] ?? 'T';
    $session_st_admin       = $_SESSION['STATUS_ADMIN'] ?? 'T';
    $session_st_guru        = $_SESSION['STATUS_GURU'] ?? 'T';
    $session_st_kesiswaan   = $_SESSION['STATUS_KESISWAAN'] ?? 'T';
    $session_st_kurikulum   = $_SESSION['STATUS_KURIKULUM'] ?? 'T';
    $default_img            = "../assets/images/user/avatar-2.jpg";
    $img_profile            = file_exists("../profileimage/" . basename($session_user_id) . ".jpeg") ? "../profileimage/" . rawurlencode(basename($session_user_id)) . ".jpeg" : $default_img;
?>
