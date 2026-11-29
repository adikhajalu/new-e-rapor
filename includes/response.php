<?php
/*
 * Format respons JSON standar untuk endpoint proses/.
 *
 *   { "isSuccessful": bool, "ret": "1" | "-1" | "-2" | "-401" | "-403" | "-419", "msg": string, "data": ... }
 *
 *   ret  "1"   = sukses
 *        "-1"  = gagal (validasi / error)
 *        "-2"  = sukses tetapi data kosong
 *        "-401"/"-403"/"-419" = sesi habis (HTTP 401) / tidak berhak (HTTP 403) / token CSRF tidak valid (HTTP 403)
 *
 * Pemakaian di endpoint baru:
 *   json_success($rows);                              // ret "1"
 *   json_success($rows, 'Sukses.', ['jml_page' => 3]); // dengan field tambahan
 *   json_empty();                                     // ret "-2", data []
 *   json_fail('NIS harus diisi.');                    // ret "-1"
 * Semua fungsi ini mencetak JSON lalu menghentikan eksekusi.
 */

function json_send(array $payload, int $httpCode = 200): void
{
    if (!headers_sent() && $httpCode !== 200) {
        http_response_code($httpCode);
    }
    echo json_encode($payload);
    exit();
}

function json_success($data = null, string $msg = 'Sukses.', array $extra = []): void
{
    $payload = ['isSuccessful' => true, 'ret' => '1', 'msg' => $msg];
    if ($data !== null) {
        $payload['data'] = $data;
    }
    json_send($payload + $extra);
}

function json_empty(string $msg = 'Tidak ada data yang ditemukan.', array $extra = []): void
{
    json_send(['isSuccessful' => true, 'ret' => '-2', 'msg' => $msg, 'data' => []] + $extra);
}

function json_fail(string $msg = 'Gagal memproses data, silakan coba beberapa saat lagi.', string $ret = '-1', array $extra = []): void
{
    json_send(['isSuccessful' => false, 'ret' => $ret, 'msg' => $msg] + $extra);
}
