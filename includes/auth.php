<?php
/*
 * Helper autentikasi & otorisasi (sisi server).
 *
 * Role yang dikenal (flag Y/T di tb_user):
 *   ADMIN      -> STATUS_ADMIN        (selalu lolos semua pengecekan role)
 *   GURU       -> STATUS_GURU         (guru mapel & wali kelas)
 *   KESISWAAN  -> STATUS_KESISWAAN
 *   KURIKULUM  -> STATUS_KURIKULUM
 *   KEPSEK     -> STATUS_KEPALA_SEKOLAH
 *
 * Pemakaian di endpoint / halaman (setelah include session.php):
 *   require_role('KURIKULUM');            // hanya Admin & Kurikulum
 *   require_role('GURU', 'KURIKULUM');    // Admin, Guru, atau Kurikulum
 *   if (is_admin()) { ... }
 */

const AUTH_ROLE_SESSION_KEYS = [
    'ADMIN'     => 'STATUS_ADMIN',
    'GURU'      => 'STATUS_GURU',
    'KESISWAAN' => 'STATUS_KESISWAAN',
    'KURIKULUM' => 'STATUS_KURIKULUM',
    'KEPSEK'    => 'STATUS_KEPALA_SEKOLAH',
];

/** True jika request ini adalah endpoint AJAX di folder proses/. */
function auth_is_api_request(): bool
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
    return strpos($script, '/proses/') !== false;
}

function auth_current_script(): string
{
    return basename(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? ''));
}

function auth_json_exit(int $httpCode, string $ret, string $msg): void
{
    http_response_code($httpCode);
    echo json_encode([
        'isSuccessful' => false,
        'ret'          => $ret,
        'msg'          => $msg,
    ]);
    exit();
}

function auth_deny_unauthenticated(): void
{
    if (auth_is_api_request()) {
        auth_json_exit(401, '-401', 'Sesi anda telah berakhir, silakan login kembali.');
    }
    header('Location: ../index.php');
    exit();
}

function auth_deny_forbidden(): void
{
    if (auth_is_api_request()) {
        auth_json_exit(403, '-403', 'Anda tidak memiliki hak akses untuk melakukan aksi ini.');
    }
    http_response_code(403);
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Akses ditolak</title></head>'
       . '<body style="font-family:sans-serif;text-align:center;padding-top:80px">'
       . '<h2>403 - Akses ditolak</h2><p>Anda tidak memiliki hak akses ke halaman ini.</p>'
       . '<p><a href="../dashboard/">Kembali ke beranda</a></p></body></html>';
    exit();
}

function has_role(string ...$roles): bool
{
    if (($_SESSION['STATUS_ADMIN'] ?? '') === 'Y') {
        return true;
    }
    foreach ($roles as $role) {
        $key = AUTH_ROLE_SESSION_KEYS[strtoupper($role)] ?? null;
        if ($key !== null && ($_SESSION[$key] ?? '') === 'Y') {
            return true;
        }
    }
    return false;
}

function is_admin(): bool
{
    return ($_SESSION['STATUS_ADMIN'] ?? '') === 'Y';
}

/** Hentikan request jika user tidak memiliki salah satu role. Admin selalu lolos. */
function require_role(string ...$roles): void
{
    if (!has_role(...$roles)) {
        auth_deny_forbidden();
    }
}

/** Hanya admin. */
function require_admin(): void
{
    if (!is_admin()) {
        auth_deny_forbidden();
    }
}

/**
 * True jika user adalah wali kelas untuk kelas & tahun pelajaran tsb,
 * atau Admin / Kurikulum (yang boleh melihat semua kelas).
 */
function can_access_kelas(mysqli $db, string $kelas, string $tahunPelajaran): bool
{
    if (has_role('KURIKULUM')) {
        return true;
    }
    $nip = $_SESSION['user_id'] ?? '';
    return db_count(
        $db,
        "SELECT COUNT(1) FROM tb_wali_kelas WHERE NIP = ? AND KELAS = ? AND TAHUN_PELAJARAN = ?",
        [$nip, $kelas, $tahunPelajaran]
    ) > 0;
}

function require_kelas_access(mysqli $db, string $kelas, string $tahunPelajaran): void
{
    if (!can_access_kelas($db, $kelas, $tahunPelajaran)) {
        auth_deny_forbidden();
    }
}

/**
 * Hak atas nilai mata pelajaran satu kelas (lihat/ubah/hapus): admin, guru pengampu mapel
 * tersebut di kelas itu, atau wali kelasnya. Sama dengan cakupan daftar nilai (proses_get_score).
 */
function can_access_nilai_mapel(mysqli $db, string $idMapel, string $kelas, string $tahunPelajaran, string $semester): bool
{
    if (is_admin()) {
        return true;
    }
    $nip = $_SESSION['user_id'] ?? '';
    $idMapelSemester = $idMapel . (strcasecmp($semester, 'GENAP') === 0 ? '.2' : '.1');
    return db_count(
        $db,
        "SELECT (SELECT COUNT(1) FROM tb_guru_mapel
                  WHERE NIP = ? AND ID_MAPEL_SEMESTER = ? AND KELAS = ? AND TAHUN_PELAJARAN = ?)
              + (SELECT COUNT(1) FROM tb_wali_kelas
                  WHERE NIP = ? AND KELAS = ? AND TAHUN_PELAJARAN = ?)",
        [$nip, $idMapelSemester, $kelas, $tahunPelajaran, $nip, $kelas, $tahunPelajaran]
    ) > 0;
}

function require_nilai_mapel_access(mysqli $db, string $idMapel, string $kelas, string $tahunPelajaran, string $semester): void
{
    if (!can_access_nilai_mapel($db, $idMapel, $kelas, $tahunPelajaran, $semester)) {
        auth_deny_forbidden();
    }
}

/** Password default saat reset. User wajib menggantinya saat login berikutnya. */
const AUTH_DEFAULT_RESET_PASSWORD = 'Smakpa123!';

/** Script yang tetap boleh diakses ketika user diwajibkan mengganti password. */
const AUTH_FORCE_CHANGE_ALLOWED = [
    'change_password.php',
    'proses_ganti_password.php',
    'proses_logout.php',
    'logout.php',
];

function auth_enforce_password_change(): void
{
    if (empty($_SESSION['wajib_ganti_password'])) {
        return;
    }
    if (in_array(auth_current_script(), AUTH_FORCE_CHANGE_ALLOWED, true)) {
        return;
    }
    if (auth_is_api_request()) {
        auth_json_exit(403, '-403', 'Anda wajib mengganti password terlebih dahulu.');
    }
    header('Location: ../feature/ubah_password');
    exit();
}

/* ================= CSRF ================= */

/** Token CSRF milik sesi ini (dibuat bila belum ada). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Semua request ke endpoint proses/ wajib membawa token CSRF yang cocok,
 * lewat header X-CSRF-Token (dikirim otomatis oleh include_script.js) atau field POST _csrf.
 */
function csrf_verify_api_request(): void
{
    if (!auth_is_api_request()) {
        return;
    }
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['_csrf'] ?? '');
    if (!is_string($sent) || $sent === '' || !hash_equals(csrf_token(), $sent)) {
        // HTTP 403 (419 bukan kode standar; Apache mengubahnya menjadi 500). Dibedakan lewat ret "-419".
        auth_json_exit(403, '-419', 'Sesi halaman sudah kedaluwarsa (token keamanan tidak valid). Silakan muat ulang halaman.');
    }
}
