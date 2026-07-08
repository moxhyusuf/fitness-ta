<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan — Nazriell.A Fitness</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/main.css') . '?v=' . time() ?>">
<style>
/* ── Toolbar ── */
.toolbar {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
}
.toolbar-group { display: flex; align-items: center; gap: 8px; }
.toolbar label { font-size: 12px; font-weight: 700; color: var(--muted); white-space: nowrap; }
.inp {
    padding: 8px 11px; border-radius: 7px;
    border: 1px solid var(--border); font-family: 'Nunito', sans-serif;
    font-size: 13px; color: var(--text); background: var(--bg);
    outline: none; transition: border-color .2s;
}
.inp:focus { border-color: var(--gold); }
select.inp { padding-right: 28px; appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%23999' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 8px center; }

/* ── Field tanggal format dd/mm/yyyy ── */
.date-field {
    position: relative; display: inline-block;
    background: var(--bg); border-radius: 7px;
}
.date-field .date-native {
    color: transparent; position: relative; z-index: 2;
    background: transparent;
}
.date-field .date-native::-webkit-datetime-edit,
.date-field .date-native::-webkit-datetime-edit-fields-wrapper,
.date-field .date-native::-webkit-datetime-edit-text,
.date-field .date-native::-webkit-datetime-edit-month-field,
.date-field .date-native::-webkit-datetime-edit-day-field,
.date-field .date-native::-webkit-datetime-edit-year-field { color: transparent; }
.date-field .date-display {
    position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
    pointer-events: none; z-index: 1; font-size: 13px; color: var(--text);
    font-family: 'Nunito', sans-serif;
}
.btn-show {
    padding: 8px 16px; background: var(--gold); color: #000;
    border: none; border-radius: 7px; font-family: 'Nunito', sans-serif;
    font-weight: 800; font-size: 13px; cursor: pointer;
}
.btn-show:hover { filter: brightness(1.08); }
.toolbar-actions { display: flex; align-items: center; gap: 8px; margin-left: auto; }
.btn-print {
    padding: 8px 14px; background: #1a1a1a; color: #fff;
    border: none; border-radius: 7px; font-family: 'Nunito', sans-serif;
    font-weight: 700; font-size: 13px; cursor: pointer;
}
.btn-print:hover { background: #333; }
.divider { width: 1px; height: 28px; background: var(--border); }

/* ── Tabel ── */
.tbl-wrap { overflow-x: auto; }
.lap-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
.lap-tbl thead th {
    padding: 10px 14px; background: #1a1a1a; color: #fff;
    text-align: center; font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .5px;
    white-space: nowrap; position: sticky; top: 0; z-index: 2;
}
.lap-tbl thead th.r { text-align: center; }
.lap-tbl tbody td { padding: 9px 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
.lap-tbl tbody tr:last-child td { border-bottom: none; }
.lap-tbl tbody tr:hover { background: var(--bg); }

/* Baris total */
.lap-tbl .total-row td {
    background: var(--gold-dim); font-weight: 900;
    color: var(--text); border-top: 2px solid var(--gold);
}

/* Badges */
.bdg { border-radius: 20px; padding: 2px 9px; font-size: 11px; font-weight: 800; display: inline-block; }
.bdg-harian    { background: var(--blue-dim); color: var(--blue); }
.bdg-mbaru     { background: #e8f5e9; color: #2e7d32; }
.bdg-perpanjang{ background: #fff3e0; color: #e65100; }
.bdg-produk    { background: #fef9c3; color: #854d0e; }
.bdg-layanan   { background: #e8eaf6; color: #3949ab; }
.bdg-aktif     { background: #e8f5e9; color: #2e7d32; }
.bdg-nonaktif  { background: #fdecea; color: #c62828; }
.bdg-gabungan  { background: #f3e8ff; color: #7e22ce; }

.kd { font-family: 'Courier New', monospace; font-size: 12px; color: #374151; font-weight: 600; letter-spacing: .2px; }
.fw7 { font-weight: 700; }
.muted { color: #4b5563; font-size: 12px; }

/* Kolom alamat member */
.alamat-col { max-width: 160px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #4b5563; font-size: 12px; }

/* Kosong */
.kosong-lap { text-align: center; padding: 60px 20px; color: var(--muted); }
.kosong-lap i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .25; }
.kosong-lap p { font-size: 14px; }

/* ── Print ── */
.print-head { display: none; }

@media print {
    @page {
        margin: 15mm 12mm;
        size: A4 landscape;
    }

    /* Sembunyikan semua elemen UI */
    .navbar, .page-header, .mobile-menu, .mobile-overlay,
    .sidebar, .topbar, .toolbar, .btn-print, .toolbar-actions, .divider,
    .kartu-head, .pagination-wrap, #lapPaginasi,
    .filter-bar, .filter-wrap { display: none !important; }

    /* Reset layout */
    body, .konten {
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: 'Arial', sans-serif !important;
    }
    .kartu {
        box-shadow: none !important;
        border: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .tbl-wrap { overflow: visible !important; }

    /* Tampilkan semua baris (override paginasi JS) */
    .lap-tbl tbody tr[data-grp] { display: table-row !important; }

    /* ── Print Header ── */
    .print-head {
        display: block !important;
        text-align: center;
        padding-bottom: 14px;
        margin-bottom: 18px;
        border-bottom: 2px solid #1a1a1a;
    }
    .print-head-judul {
        font-size: 16px;
        font-weight: 900;
        letter-spacing: .5px;
        text-transform: uppercase;
        color: #000 !important;
        margin: 0 0 6px;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .print-head-periode {
        font-size: 11.5px;
        font-weight: 700;
        color: #1a1a1a !important;
        margin: 0;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .print-head-meta {
        font-size: 10.5px;
        font-weight: 500;
        color: #444 !important;
        margin: 6px 0 0;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* ── Tabel Print ── */
    .lap-tbl {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 10px !important;
        table-layout: auto !important;
        page-break-inside: auto;
    }
    .lap-tbl thead {
        display: table-header-group;
    }
    .lap-tbl thead th {
        background: #1a1a1a !important;
        color: #fff !important;
        padding: 7px 8px !important;
        font-size: 9px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: .4px !important;
        border: 1px solid #1a1a1a !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .lap-tbl tbody td {
        padding: 5px 8px !important;
        border: 1px solid #ddd !important;
        font-size: 10px !important;
        color: #1f2937 !important;
        vertical-align: middle !important;
    }
    .lap-tbl tbody tr:nth-child(even) {
        background: #f9f9f9 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .lap-tbl tr { page-break-inside: avoid; }
    .lap-tbl .total-row td {
        background: #f0f0f0 !important;
        font-weight: 900 !important;
        color: #111827 !important;
        border-top: 2px solid #1a1a1a !important;
        font-size: 10.5px !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* Badge tetap berwarna */
    .bdg {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        font-size: 8px !important;
        padding: 1px 6px !important;
    }
    .bdg-harian     { background: #dbeafe !important; color: #1d4ed8 !important; }
    .bdg-mbaru      { background: #dcfce7 !important; color: #166534 !important; }
    .bdg-perpanjang { background: #fff7ed !important; color: #c2410c !important; }
    .bdg-produk     { background: #fef9c3 !important; color: #854d0e !important; }
    .bdg-layanan    { background: #e8eaf6 !important; color: #3949ab !important; }
    .bdg-aktif      { background: #dcfce7 !important; color: #166534 !important; }
    .bdg-nonaktif   { background: #fee2e2 !important; color: #991b1b !important; }
    .bdg-gabungan   { background: #f3e8ff !important; color: #7e22ce !important; }

    .kd { font-family: 'Courier New', monospace !important; font-size: 9px !important; color: #374151 !important; font-weight: 600 !important; }
    .alamat-col { max-width: none !important; white-space: normal !important; overflow: visible !important; text-overflow: unset !important; font-size: 9px !important; }
}
</style>
</head>
<body>

<?php $this->load->view('templates/sidebar') ?>


<?php
function fmt_tgl($t) {
    $d = new DateTime($t);
    $bulan = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    return $d->format('d') . ' ' . $bulan[(int)$d->format('m')] . ' ' . $d->format('Y');
}
function fmt_rp($n) { return 'Rp ' . number_format($n, 0, ',', '.'); }

$jenis_label = [
    'transaksi' => 'Transaksi Penjualan',
    'member'    => 'Daftar Member',
    'absensi'   => 'Absensi Member',
];
$judul = $jenis_label[$jenis] ?? 'Laporan';

$tipe_map = [
    'penjualan'      => ['Produk',       'bdg-produk'],
    'layanan_harian' => ['Kartu Harian', 'bdg-harian'],
    'member_baru'    => ['Member Baru',  'bdg-mbaru'],
    'perpanjang'     => ['Perpanjang',   'bdg-perpanjang'],
];
?>

<div class="konten">
<div class="kartu" style="padding:0;">

    <!-- Print header -->
    <div class="print-head">
        <div class="print-head-judul">Laporan <?= $judul ?> Nazriell.A Fitness</div>
        <div class="print-head-periode">Periode: <?= fmt_tgl($dari) ?> &ndash; <?= fmt_tgl($sampai) ?>
        <?php if ($jenis === 'transaksi' && !empty($jenis_item)): ?>
         &nbsp;|&nbsp; Filter Item: <?= $jenis_item === 'produk' ? 'Produk' : 'Layanan' ?>
        <?php endif; ?>
        </div>
        <div class="print-head-meta">
            Dicetak oleh: <b><?= htmlspecialchars($username) ?><?php if (!empty($nama_lengkap)): ?> (<?= htmlspecialchars($nama_lengkap) ?>)<?php endif; ?></b>
            &nbsp;|&nbsp; Tanggal Cetak: <b><?= date('d/m/Y') ?></b>
            &nbsp;|&nbsp; Jam Cetak: <b><?= date('H:i') ?> WIB</b>
        </div>
    </div>

    <!-- Kartu head -->
    <div class="kartu-head">
        <h3><i class="fas fa-file-alt"></i> Laporan <?= $judul ?></h3>
    </div>

    <!-- Toolbar -->
    <form method="GET" action="<?= base_url('index.php/Laporan') ?>">
        <div class="toolbar">

            <!-- Jenis laporan -->
            <div class="toolbar-group">
                <label>Jenis</label>
                <select name="jenis" class="inp" onchange="this.form.submit()">
                    <option value="transaksi" <?= $jenis==='transaksi'?'selected':'' ?>>Transaksi Penjualan</option>
                    <option value="member"    <?= $jenis==='member'?'selected':'' ?>>Daftar Member</option>
                    <option value="absensi"   <?= $jenis==='absensi'?'selected':'' ?>>Absensi Member</option>
                </select>
            </div>

            <div class="divider"></div>

            <!-- Filter tambahan -->
            <?php if ($jenis === 'transaksi'): ?>
            <div class="toolbar-group">
                <label>Kasir</label>
                <select name="kasir" class="inp">
                    <option value="">Semua Kasir</option>
                    <?php foreach ($kasir_list as $k): ?>
                    <option value="<?= $k->username ?>" <?= $kasir===$k->username?'selected':'' ?>>
                        <?= htmlspecialchars($k->username) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <!-- Filter Jenis Item (Produk / Layanan) -->
            <div class="toolbar-group">
                <label>Item</label>
                <select name="jenis_item" class="inp">
                    <option value="">Semua Item</option>
                    <option value="produk"  <?= $jenis_item==='produk'?'selected':'' ?>>Produk</option>
                    <option value="layanan" <?= $jenis_item==='layanan'?'selected':'' ?>>Layanan</option>
                </select>
            </div>
            <div class="divider"></div>
            <?php elseif ($jenis === 'member'): ?>
            <div class="toolbar-group">
                <label>Status</label>
                <select name="filter" class="inp">
                    <option value="">Semua</option>
                    <option value="aktif"    <?= $filter==='aktif'?'selected':'' ?>>Aktif</option>
                    <option value="nonaktif" <?= $filter==='nonaktif'?'selected':'' ?>>Nonaktif</option>
                </select>
            </div>
            <div class="divider"></div>
            <?php endif; ?>

            <!-- Tanggal -->
            <div class="toolbar-group">
                <label>Dari</label>
                <div class="date-field">
                    <input type="date" name="dari" class="inp date-native" value="<?= $dari ?>" onchange="formatTanggal(this)">
                    <span class="date-display"></span>
                </div>
            </div>
            <div class="toolbar-group">
                <label>Sampai</label>
                <div class="date-field">
                    <input type="date" name="sampai" class="inp date-native" value="<?= $sampai ?>" onchange="formatTanggal(this)">
                    <span class="date-display"></span>
                </div>
            </div>

            <button type="submit" class="btn-show"><i class="fas fa-search"></i> Tampilkan</button>

            <div class="toolbar-actions">
                <button type="button" class="btn-print" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
        </div>
    </form>

    <?php if (!empty($rows)): ?>

    <!-- Tabel -->
    <div class="tbl-wrap">

    <?php if ($jenis === 'transaksi'):
        // Hitung jumlah kolom untuk colspan grand total
        // Semua item  : No + Kode + Tgl + Kasir + Tipe + Jenis + Item + Qty + HrgSat + Subtotal = 10
        // Filter item : No + Kode + Tgl + Kasir         + Jenis + Item + Qty               + Subtotal = 8  (Tipe & HrgSat disembunyikan)
        // (kolom Jenis selalu ada, tapi Tipe & Harga Satuan hilang saat filter aktif)
        $ada_filter  = !empty($jenis_item);   // true = filter produk/layanan aktif
        $total_col   = $ada_filter ? 7 : 9;   // kolom sebelum Subtotal
    ?>
        <div class="table-responsive"><table class="lap-tbl">
            <thead><tr>
                <th style="width:40px;">No</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <?php if (!$ada_filter): ?><th>Tipe</th><?php endif; ?>
                <th>Item</th>
                <th style="text-align:center;">Jenis</th>
                <th style="text-align:center;">Qty</th>
                <?php if (!$ada_filter): ?><th style="text-align:center;">Harga Satuan</th><?php endif; ?>
                <th style="text-align:center;">Subtotal</th>
            </tr></thead>
            <tbody>
            <?php
            $grouped = [];
            foreach ($rows as $r) {
                $grouped[$r->id_transaksi][] = $r;
            }
            $no = 1;
            foreach ($grouped as $id_trx => $items):
                $first    = $items[0];
                $last_idx = count($items) - 1;

                // Kalau 1 transaksi berisi PRODUK sekaligus LAYANAN, tipe-nya
                // harus ditampilkan sebagai "Gabungan" -- jangan cuma ikut
                // tipe item pertama yang tersimpan (bisa salah, misalnya
                // kebetulan item pertamanya "Kartu Harian" padahal keranjang
                // aslinya juga ada produk lain).
                $ada_produk = false; $ada_layanan = false;
                foreach ($items as $it) {
                    if (($it->jenis_item ?? '') === 'produk')  $ada_produk = true;
                    if (($it->jenis_item ?? '') === 'layanan') $ada_layanan = true;
                }
                if ($ada_produk && $ada_layanan) {
                    $ti = ['Gabungan', 'bdg-gabungan'];
                } else {
                    $ti = $tipe_map[$first->tipe_transaksi] ?? [$first->tipe_transaksi, 'bdg-produk'];
                }
                // Subtotal struk = total asli dari transaksi (bukan sum item yang difilter)
                $total_struk = $first->total ?? 0;
                $no_trx = $no++;
                foreach ($items as $idx => $r):
                    $is_first = ($idx === 0);
                    $is_last  = ($idx === $last_idx);
            ?>
            <tr data-grp="<?= $no_trx ?>">
                <td class="muted" style="text-align:center; border-right:1px solid var(--border); <?= !$is_first ? 'border-top:none;' : '' ?>">
                    <?= $is_first ? $no_trx : '' ?>
                </td>
                <td style="border-right:1px solid var(--border); <?= !$is_first ? 'border-top:none;' : '' ?>">
                    <?php if ($is_first): ?><span class="kd"><?= $first->kd_transaksi ?></span><?php endif; ?>
                </td>
                <td class="muted" style="text-align:center; border-right:1px solid var(--border); <?= !$is_first ? 'border-top:none;' : '' ?>">
                    <?= $is_first ? fmt_tgl($first->tgl_transaksi) : '' ?>
                </td>
                <td style="text-align:center; border-right:1px solid var(--border); <?= !$is_first ? 'border-top:none;' : '' ?>">
                    <?= $is_first ? htmlspecialchars($first->username) : '' ?>
                </td>
                <?php if (!$ada_filter): ?>
                <td style="text-align:center; border-right:1px solid var(--border); <?= !$is_first ? 'border-top:none;' : '' ?>">
                    <?php if ($is_first): ?><span class="bdg <?= $ti[1] ?>"><?= $ti[0] ?></span><?php endif; ?>
                </td>
                <?php endif; ?>
                <td class="fw7"><?= htmlspecialchars($r->nm_item ?? '—') ?></td>
                <td style="text-align:center;">
                    <span class="bdg <?= ($r->jenis_item ?? '') === 'layanan' ? 'bdg-layanan' : 'bdg-produk' ?>">
                        <?= ($r->jenis_item ?? '') === 'layanan' ? 'Layanan' : 'Produk' ?>
                    </span>
                </td>
                <td style="text-align:center;" class="muted"><?= $r->jumlah ?? '—' ?></td>
                <?php if (!$ada_filter): ?>
                <td style="text-align:center;" class="muted"><?= fmt_rp($r->harga_satuan ?? 0) ?></td>
                <?php endif; ?>
                <!-- Subtotal = total 1 struk, tampil hanya di baris terakhir -->
                <td style="text-align:center;" class="fw7">
                    <?php if ($is_last): ?>
                        <span style="display:block; padding-top:4px; border-top:1px dashed var(--border); font-weight:900;">
                            <?= fmt_rp($total_struk) ?>
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; endforeach; ?>
            <tr class="total-row">
                <td colspan="<?= $total_col ?>" style="text-align:right; font-weight:900; letter-spacing:.3px;">GRAND TOTAL</td>
                <td style="text-align:center; font-weight:900;" colspan="2"><?= fmt_rp($summary->total_omzet) ?></td>
            </tr>
            </tbody>
        </table></div>

    <?php elseif ($jenis === 'member'): ?>
        <div class="table-responsive"><table class="lap-tbl">
            <thead><tr>
                <th style="width:40px;">No</th>
                <th>Kode</th>
                <th>Nama Member</th>
                <th>Jenis Kelamin</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Tgl Daftar</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
            </tr></thead>
            <tbody>
            <?php foreach ($rows as $i => $m): ?>
            <tr data-grp="<?= $i + 1 ?>">
                <td class="muted" style="text-align:center;"><?= $i + 1 ?></td>
                <td style="text-align:center;"><span class="kd"><?= $m->kd_member ?></span></td>
                <td class="fw7"><?= htmlspecialchars($m->nm_member) ?></td>
                <td style="text-align:center;"><?= $m->jns_kelamin ?></td>
                <td class="muted" style="text-align:center;"><?= $m->no_hp ?></td>
                <td class="alamat-col" title="<?= htmlspecialchars($m->alamat ?? '') ?>"><?= htmlspecialchars($m->alamat ?? '—') ?></td>
                <td class="muted" style="text-align:center;"><?= fmt_tgl($m->tgl_daftar) ?></td>
                <td class="muted" style="text-align:center;"><?= fmt_tgl($m->jatuh_tempo) ?></td>
                <td style="text-align:center;"><span class="bdg <?= $m->status === 'aktif' ? 'bdg-aktif' : 'bdg-nonaktif' ?>">
                    <?= ucfirst($m->status) ?></span></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="9" style="text-align:center; font-weight:900;">Total: <?= count($rows) ?> Member</td>
            </tr>
            </tbody>
        </table></div>

    <?php elseif ($jenis === 'absensi'): ?>
        <div class="table-responsive"><table class="lap-tbl">
            <thead><tr>
                <th style="width:55px;">No</th>
                <th style="width:150px;">Tanggal</th>
                <th style="width:150px;">Kode Member</th>
                <th>Nama Member</th>
                <th style="width:130px;">Jam Masuk</th>
            </tr></thead>
            <tbody>
            <?php
            $no = 1;
            foreach ($rows as $r):
            ?>
            <tr data-grp="<?= $no ?>">
                <td style="text-align:center;" class="muted"><?= $no++ ?></td>
                <td style="text-align:center;" class="muted"><?= fmt_tgl($r->tgl_masuk) ?></td>
                <td style="text-align:center;"><span class="kd"><?= $r->kd_member ?></span></td>
                <td class="fw7"><?= htmlspecialchars($r->nm_member) ?: '<span class="muted" style="font-weight:400;">—</span>' ?></td>
                <td style="text-align:center;"><?= substr($r->jam_masuk, 0, 5) ?> WIB</td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="5" style="text-align:center; font-weight:900; letter-spacing:.3px;">Total Kehadiran: <?= count($rows) ?></td>
            </tr>
            </tbody>
        </table></div>
    <?php endif; ?>

    </div><!-- tbl-wrap -->

    <div class="pagination-wrap" id="lapPaginasi">
        <div class="pagination-info" id="lapPaginasiInfo"></div>
        <div class="pagination-tombol" id="lapPaginasiTombol"></div>
    </div>

    <?php else: ?>
    <div class="kosong-lap">
        <i class="fas fa-<?= $jenis==='transaksi'?'receipt':($jenis==='member'?'users':'clipboard-list') ?>"></i>
        <p>Tidak ada data untuk periode <strong><?= fmt_tgl($dari) ?> – <?= fmt_tgl($sampai) ?></strong></p>
    </div>
    <?php endif; ?>

</div><!-- kartu -->
</div><!-- konten -->

<script>
// Format tampilan input tanggal jadi dd/mm/yyyy (kalender picker tetap jalan normal)
function formatTanggal(el) {
    var span = el.nextElementSibling;
    if (!el.value) { span.textContent = ''; return; }
    var bagian = el.value.split('-'); // yyyy-mm-dd
    span.textContent = bagian[2] + '/' + bagian[1] + '/' + bagian[0];
}
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.date-native').forEach(formatTanggal);
});

// ══ PAGINASI TABEL LAPORAN (10 baris/transaksi per halaman) ══
(function () {
    const PER_PAGE = 10;
    const tbody = document.querySelector('.lap-tbl tbody');
    if (!tbody) return;

    const allRows = Array.from(tbody.querySelectorAll('tr[data-grp]'));
    const totalRow = tbody.querySelector('tr.total-row');
    if (allRows.length === 0) return;

    // Kelompokkan baris berdasarkan data-grp
    const groups = {};
    const groupOrder = [];
    allRows.forEach(tr => {
        const g = tr.getAttribute('data-grp');
        if (!groups[g]) { groups[g] = []; groupOrder.push(g); }
        groups[g].push(tr);
    });

    const totalGroups = groupOrder.length;
    const totalPages = Math.max(1, Math.ceil(totalGroups / PER_PAGE));
    let halaman = 1;

    const infoEl   = document.getElementById('lapPaginasiInfo');
    const tombolEl = document.getElementById('lapPaginasiTombol');
    const wrapEl   = document.getElementById('lapPaginasi');

    if (totalGroups <= PER_PAGE) {
        wrapEl.style.display = 'none';
        return;
    }

    function tampilkanHalaman(h) {
        halaman = h;
        const start = (h - 1) * PER_PAGE;
        const end   = start + PER_PAGE;
        groupOrder.forEach((g, idx) => {
            const tampil = idx >= start && idx < end;
            groups[g].forEach(tr => tr.style.display = tampil ? '' : 'none');
        });
        renderInfo();
        renderTombol();
    }

    function renderInfo() {
        const start = (halaman - 1) * PER_PAGE + 1;
        const end   = Math.min(halaman * PER_PAGE, totalGroups);
        infoEl.textContent = `Menampilkan ${start}–${end} dari ${totalGroups} data`;
    }

    function renderTombol() {
        tombolEl.innerHTML = '';

        const btnPrev = document.createElement('button');
        btnPrev.className = 'btn-page-nav';
        btnPrev.innerHTML = '<i class="fas fa-chevron-left"></i> Prev';
        btnPrev.disabled = (halaman === 1);
        btnPrev.onclick = () => tampilkanHalaman(halaman - 1);
        tombolEl.appendChild(btnPrev);

        let startP = Math.max(1, halaman - 2);
        let endP   = Math.min(totalPages, startP + 4);
        startP = Math.max(1, endP - 4);

        for (let i = startP; i <= endP; i++) {
            const b = document.createElement('button');
            b.className = 'btn-page' + (i === halaman ? ' aktif' : '');
            b.textContent = i;
            b.onclick = () => tampilkanHalaman(i);
            tombolEl.appendChild(b);
        }

        const btnNext = document.createElement('button');
        btnNext.className = 'btn-page-nav';
        btnNext.innerHTML = 'Next <i class="fas fa-chevron-right"></i>';
        btnNext.disabled = (halaman === totalPages);
        btnNext.onclick = () => tampilkanHalaman(halaman + 1);
        tombolEl.appendChild(btnNext);
    }

    tampilkanHalaman(1);

    // ── Saat print: tampilkan semua baris, setelah selesai kembalikan ──
    window.addEventListener('beforeprint', function() {
        groupOrder.forEach(g => {
            groups[g].forEach(tr => tr.style.display = '');
        });
        if (totalRow) totalRow.style.display = '';
    });
    window.addEventListener('afterprint', function() {
        tampilkanHalaman(halaman);
    });
})();
</script>
<?php $this->load->view('templates/scripts') ?>
</body>
</html>