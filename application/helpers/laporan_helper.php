<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('lap_fmt_tgl')) {
    function lap_fmt_tgl($t) {
        if (empty($t)) return '—';
        $d = new DateTime($t);
        $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return $d->format('d') . ' ' . $bulan[(int) $d->format('m')] . ' ' . $d->format('Y');
    }
}

if (!function_exists('lap_fmt_rp')) {
    function lap_fmt_rp($n) {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }
}

if (!function_exists('lap_jenis_label')) {
    function lap_jenis_label($jenis) {
        $map = [
            'transaksi' => 'Laporan Transaksi Penjualan',
            'member'    => 'Laporan Daftar Member',
            'absensi'   => 'Laporan Absensi Member',
        ];
        return $map[$jenis] ?? 'Laporan';
    }
}

if (!function_exists('lap_tipe_map')) {
    function lap_tipe_map($tipe) {
        $map = [
            'penjualan'      => 'Produk',
            'layanan_harian' => 'Kartu Harian',
            'member_baru'    => 'Member Baru',
            'perpanjang'     => 'Perpanjang',
        ];
        return $map[$tipe] ?? $tipe;
    }
}