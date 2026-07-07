<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper untuk memproses gambar hasil upload (foto produk/layanan).
 *
 * Foto yang diambil langsung dari kamera HP biasanya berukuran besar
 * (bisa 3-10 MB dan resolusi 12+ MP), sehingga sering ditolak oleh batas
 * upload server maupun batas ukuran di aplikasi. Fungsi di bawah ini
 * mengubah ukuran (resize) dan mengompres gambar tersebut SETELAH berhasil
 * diupload, supaya file yang akhirnya disimpan di server jauh lebih kecil,
 * tanpa membuat pengguna harus mengompres foto secara manual dulu.
 */

/**
 * Resize + kompres file gambar di tempat (menimpa file aslinya).
 *
 * @param string $path      Path lengkap ke file gambar di server
 * @param int    $max_width Lebar maksimum hasil akhir (px)
 * @param int    $quality   Kualitas kompresi 0-100 (untuk JPEG/WEBP)
 * @return bool  TRUE jika berhasil diproses, FALSE jika gagal (file asli tetap dipakai)
 */
if (!function_exists('kompres_gambar')) {
    function kompres_gambar($path, $max_width = 1000, $quality = 80)
    {
        if (!extension_loaded('gd') || !file_exists($path)) {
            return false;
        }

        $info = @getimagesize($path);
        if ($info === false) {
            return false;
        }

        list($width, $height, $type) = $info;

        $src = null;
        switch ($type) {
            case IMAGETYPE_JPEG:
                $src = @imagecreatefromjpeg($path);
                break;
            case IMAGETYPE_PNG:
                $src = @imagecreatefrompng($path);
                break;
            case IMAGETYPE_GIF:
                $src = @imagecreatefromgif($path);
                break;
            case IMAGETYPE_WEBP:
                if (function_exists('imagecreatefromwebp')) {
                    $src = @imagecreatefromwebp($path);
                }
                break;
        }

        if (!$src) {
            return false;
        }

        // Perbaiki orientasi foto (banyak kamera HP menyimpan foto
        // "miring" dan mengandalkan data EXIF untuk memutarnya saat ditampilkan)
        if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($path);
            if (!empty($exif['Orientation'])) {
                switch ($exif['Orientation']) {
                    case 3:
                        $src = imagerotate($src, 180, 0);
                        break;
                    case 6:
                        $src = imagerotate($src, -90, 0);
                        break;
                    case 8:
                        $src = imagerotate($src, 90, 0);
                        break;
                }
                $width  = imagesx($src);
                $height = imagesy($src);
            }
        }

        // Hanya perkecil jika memang lebih besar dari batas maksimum
        if ($width > $max_width) {
            $new_width  = $max_width;
            $new_height = (int) round($height * ($max_width / $width));
        } else {
            $new_width  = $width;
            $new_height = $height;
        }

        $dst = imagecreatetruecolor($new_width, $new_height);

        // Pertahankan transparansi untuk PNG & GIF
        if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_GIF) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparan = imagecolorallocatealpha($dst, 255, 255, 255, 127);
            imagefilledrectangle($dst, 0, 0, $new_width, $new_height, $transparan);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

        $berhasil = false;
        switch ($type) {
            case IMAGETYPE_JPEG:
                $berhasil = imagejpeg($dst, $path, $quality);
                break;
            case IMAGETYPE_PNG:
                // Skala kualitas PNG kebalikan dari JPEG: 0 (terbaik) - 9 (paling kecil)
                $png_quality = (int) round((100 - $quality) / 100 * 9);
                $berhasil    = imagepng($dst, $path, $png_quality);
                break;
            case IMAGETYPE_GIF:
                $berhasil = imagegif($dst, $path);
                break;
            case IMAGETYPE_WEBP:
                if (function_exists('imagewebp')) {
                    $berhasil = imagewebp($dst, $path, $quality);
                }
                break;
        }

        imagedestroy($src);
        imagedestroy($dst);

        return $berhasil;
    }
}

/**
 * Cek apakah request upload ditolak oleh PHP sendiri sebelum sempat
 * diproses oleh library upload CodeIgniter (misalnya karena melebihi
 * upload_max_filesize / post_max_size di server).
 *
 * @param string $field_name Nama field input file, misal 'foto'
 * @return string|null  Pesan error ramah pengguna, atau NULL jika tidak ada masalah di level PHP
 */
if (!function_exists('cek_error_upload_php')) {
    function cek_error_upload_php($field_name)
    {
        // Jika POST kosong padahal Content-Length besar -> file melebihi post_max_size,
        // sehingga PHP membuang seluruh data $_POST dan $_FILES.
        if (empty($_FILES) && empty($_POST) && !empty($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
            return 'Ukuran foto terlalu besar untuk diterima server. Silakan gunakan foto dengan ukuran lebih kecil (di bawah ' . ini_get('post_max_size') . ').';
        }

        if (!isset($_FILES[$field_name])) {
            return null;
        }

        $error = $_FILES[$field_name]['error'];

        switch ($error) {
            case UPLOAD_ERR_OK:
            case UPLOAD_ERR_NO_FILE:
                return null;
            case UPLOAD_ERR_INI_SIZE:
                return 'Ukuran foto melebihi batas maksimum server (' . ini_get('upload_max_filesize') . '). Silakan gunakan foto yang lebih kecil.';
            case UPLOAD_ERR_FORM_SIZE:
                return 'Ukuran foto melebihi batas maksimum formulir. Silakan gunakan foto yang lebih kecil.';
            case UPLOAD_ERR_PARTIAL:
                return 'Foto hanya terupload sebagian, kemungkinan koneksi terputus. Silakan coba lagi.';
            default:
                return null;
        }
    }
}