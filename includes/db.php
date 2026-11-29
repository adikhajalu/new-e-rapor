<?php
/*
 * Helper query berbasis prepared statement.
 *
 * Contoh:
 *   $stmt = db_exec($db_connect, "DELETE FROM tb_siswa WHERE NIS = ? AND KELAS = ?", [$nis, $kelas]);
 *   $rows = db_fetch_all($db_connect, "SELECT * FROM tb_user WHERE NIP = ?", [$nip]);
 *   $row  = db_fetch_one($db_connect, "SELECT * FROM tb_user WHERE NIP = ?", [$nip]);
 *
 * Semua parameter dikirim sebagai string (MySQL akan mengonversi otomatis).
 */

/*
 * Untuk endpoint AJAX (proses/), exception yang tidak tertangkap (mis. error database)
 * dikembalikan sebagai JSON standar dan detailnya hanya dicatat di log server.
 */
if (strpos(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? ''), '/proses/') !== false) {
    // Warning/notice PHP tidak boleh tercetak di depan JSON (merusak JSON.parse di browser);
    // cukup dicatat di log server.
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');

    set_exception_handler(static function (Throwable $e): void {
        error_log((string) $e);
        if (!headers_sent()) {
            http_response_code(500);
        }
        echo json_encode([
            'isSuccessful' => false,
            'ret'          => '-1',
            'msg'          => 'Terjadi kesalahan pada server, silakan coba beberapa saat lagi.',
        ]);
    });
}

if (!function_exists('db_exec')) {

    function db_exec(mysqli $db, string $sql, array $params = []): mysqli_stmt
    {
        $stmt = $db->prepare($sql);
        if ($stmt === false) {
            throw new mysqli_sql_exception($db->error, $db->errno);
        }
        $values = array_map(
            static fn($v) => $v === null ? null : (string) $v,
            array_values($params)
        );
        $stmt->execute($values ?: null);
        return $stmt;
    }

    /**
     * Pengganti mysqli_query() berbasis prepared statement.
     * Mengembalikan mysqli_result untuk SELECT (sehingga mysqli_num_rows / mysqli_fetch_array
     * tetap bisa dipakai) dan true untuk INSERT/UPDATE/DELETE.
     */
    function db_query(mysqli $db, string $sql, array $params = [])
    {
        $stmt   = db_exec($db, $sql, $params);
        $result = $stmt->get_result();
        return $result === false ? true : $result;
    }

    function db_fetch_all(mysqli $db, string $sql, array $params = [], int $mode = MYSQLI_BOTH): array
    {
        $result = db_exec($db, $sql, $params)->get_result();
        return $result ? $result->fetch_all($mode) : [];
    }

    function db_fetch_one(mysqli $db, string $sql, array $params = [], int $mode = MYSQLI_BOTH): ?array
    {
        $result = db_exec($db, $sql, $params)->get_result();
        if (!$result) {
            return null;
        }
        $row = $result->fetch_array($mode);
        return $row ?: null;
    }

    function db_count(mysqli $db, string $sql, array $params = []): int
    {
        $row = db_fetch_one($db, $sql, $params, MYSQLI_NUM);
        return $row ? (int) $row[0] : 0;
    }

    /** Escape untuk query lama yang masih disusun dengan string. */
    function db_esc(mysqli $db, $value): string
    {
        return mysqli_real_escape_string($db, (string) ($value ?? ''));
    }

    /** Ambil $_POST yang sudah di-escape (untuk query lama berbasis string). */
    function post_esc(mysqli $db, string $key, string $default = ''): string
    {
        return db_esc($db, $_POST[$key] ?? $default);
    }

    /** Ambil $_GET yang sudah di-escape (untuk query lama berbasis string). */
    function get_esc(mysqli $db, string $key, string $default = ''): string
    {
        return db_esc($db, $_GET[$key] ?? $default);
    }
}
