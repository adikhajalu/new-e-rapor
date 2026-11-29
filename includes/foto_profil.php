<?php
/*
 * Foto profil akun.
 * Disimpan sebagai profileimage/{NIP}.jpeg (satu file per akun, nama dari NIP sesi; bukan dari request).
 * Bila ekstensi GD aktif, foto dipotong persegi di tengah, diperkecil, lalu disimpan ulang sebagai JPEG
 * (metadata/EXIF dan isi tersembunyi ikut terbuang). Tanpa GD, file asli disimpan setelah divalidasi ketat.
 */

const FOTO_PROFIL_DIR       = __DIR__ . '/../profileimage/';
const FOTO_PROFIL_DEFAULT   = '../assets/images/user/avatar-2.jpg';
const FOTO_PROFIL_MAKS_BYTE = 2 * 1024 * 1024;  // 2 MB
const FOTO_PROFIL_MAKS_SISI = 5000;             // piksel, cegah gambar raksasa menghabiskan memori
const FOTO_PROFIL_UKURAN    = 400;              // sisi hasil akhir (px) bila GD tersedia

/** Path file foto milik NIP, atau null bila NIP tidak aman dipakai sebagai nama file. */
function foto_profil_path(string $nip): ?string
{
    if (!preg_match('/^[A-Za-z0-9._-]{1,50}$/', $nip) || $nip[0] === '.') {
        return null;
    }
    return FOTO_PROFIL_DIR . $nip . '.jpeg';
}

/** URL foto untuk <img> (relatif dari feature/ atau dashboard/), dengan penanda versi agar cache browser diperbarui. */
function foto_profil_url(string $nip): string
{
    $path = foto_profil_path($nip);
    if ($path === null || !is_file($path)) {
        return FOTO_PROFIL_DEFAULT;
    }
    return '../profileimage/' . rawurlencode($nip) . '.jpeg?v=' . filemtime($path);
}

/**
 * Validasi & simpan file upload ($_FILES['foto']) sebagai foto profil NIP.
 * @return string|null  pesan kesalahan untuk pengguna, atau null bila berhasil.
 */
function foto_profil_simpan(array $file, string $nip): ?string
{
    $path = foto_profil_path($nip);
    if ($path === null) {
        return 'Akun ini tidak dapat menyimpan foto profil.';
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_INI_SIZE || ($file['error'] ?? 0) === UPLOAD_ERR_FORM_SIZE) {
        return 'Ukuran foto maksimal 2 MB.';
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
        return 'Foto belum dipilih atau gagal diunggah.';
    }
    if ($file['size'] > FOTO_PROFIL_MAKS_BYTE) {
        return 'Ukuran foto maksimal 2 MB.';
    }

    // Tipe ditentukan dari isi file, bukan dari nama/ekstensi atau header browser.
    $info = @getimagesize($file['tmp_name']);
    $tipe = $info[2] ?? 0;
    if (!in_array($tipe, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
        return 'Format foto harus JPG, PNG, atau WEBP.';
    }
    [$lebar, $tinggi] = $info;
    if ($lebar < 1 || $tinggi < 1 || $lebar > FOTO_PROFIL_MAKS_SISI || $tinggi > FOTO_PROFIL_MAKS_SISI) {
        return 'Dimensi foto maksimal ' . FOTO_PROFIL_MAKS_SISI . ' x ' . FOTO_PROFIL_MAKS_SISI . ' piksel.';
    }

    if (!is_dir(FOTO_PROFIL_DIR) || !is_writable(FOTO_PROFIL_DIR)) {
        error_log('Folder profileimage tidak ada / tidak bisa ditulis: ' . FOTO_PROFIL_DIR);
        return 'Gagal menyimpan foto, silakan coba beberapa saat lagi.';
    }

    $tmpTujuan = $path . '.tmp' . bin2hex(random_bytes(4));
    if (extension_loaded('gd')) {
        $ok = foto_profil_olah_gd($file['tmp_name'], $tipe, $lebar, $tinggi, $tmpTujuan);
        if (!$ok) {
            @unlink($tmpTujuan);
            return 'Foto tidak dapat dibaca. Pastikan file gambar tidak rusak.';
        }
    } else {
        // Tanpa GD: hanya JPEG yang disimpan apa adanya agar nama .jpeg sesuai isinya.
        if ($tipe !== IMAGETYPE_JPEG) {
            return 'Saat ini hanya foto berformat JPG yang dapat diunggah.';
        }
        if (!move_uploaded_file($file['tmp_name'], $tmpTujuan)) {
            error_log('move_uploaded_file gagal untuk foto profil ' . $nip);
            return 'Gagal menyimpan foto, silakan coba beberapa saat lagi.';
        }
    }

    // Ganti file lama secara atomik (pengguna tidak pernah melihat file setengah jadi).
    if (!@rename($tmpTujuan, $path)) {
        @unlink($path);
        if (!@rename($tmpTujuan, $path)) {
            @unlink($tmpTujuan);
            error_log('Gagal mengganti foto profil ' . $nip);
            return 'Gagal menyimpan foto, silakan coba beberapa saat lagi.';
        }
    }
    @chmod($path, 0644);
    return null;
}

/** Potong persegi di tengah, perkecil ke FOTO_PROFIL_UKURAN, simpan sebagai JPEG. */
function foto_profil_olah_gd(string $sumber, int $tipe, int $lebar, int $tinggi, string $tujuan): bool
{
    switch ($tipe) {
        case IMAGETYPE_JPEG: $img = @imagecreatefromjpeg($sumber); break;
        case IMAGETYPE_PNG:  $img = @imagecreatefrompng($sumber);  break;
        case IMAGETYPE_WEBP: $img = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sumber) : false; break;
        default:             $img = false;
    }
    if (!$img) {
        return false;
    }

    // Foto ponsel sering tersimpan miring; ikuti orientasi EXIF bila ada.
    if ($tipe === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $exif = @exif_read_data($sumber);
        $putar = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
        if ($putar !== 0 && ($hasil = imagerotate($img, $putar, 0))) {
            imagedestroy($img);
            $img = $hasil;
        }
    }
    $lebar = imagesx($img);
    $tinggi = imagesy($img);

    $sisi = min($lebar, $tinggi);
    $x = intdiv($lebar - $sisi, 2);
    $y = intdiv($tinggi - $sisi, 2);
    $ukuran = min(FOTO_PROFIL_UKURAN, $sisi);

    $kanvas = imagecreatetruecolor($ukuran, $ukuran);
    // Latar putih untuk gambar transparan (PNG/WEBP) karena JPEG tidak mendukung transparansi.
    imagefill($kanvas, 0, 0, imagecolorallocate($kanvas, 255, 255, 255));
    imagecopyresampled($kanvas, $img, 0, 0, $x, $y, $ukuran, $ukuran, $sisi, $sisi);
    $ok = imagejpeg($kanvas, $tujuan, 85);

    imagedestroy($img);
    imagedestroy($kanvas);
    return $ok;
}

/** Hapus foto profil NIP (kembali ke avatar bawaan). */
function foto_profil_hapus(string $nip): void
{
    $path = foto_profil_path($nip);
    if ($path !== null && is_file($path)) {
        @unlink($path);
    }
}
