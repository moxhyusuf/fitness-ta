<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transaksi — Nazriell.A Fitness</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/main.css') . '?v=' . time() ?>">
<style>
/* ── Alert ── */
.alert-sukses,.alert-error{display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:10px;font-weight:600;font-size:14px;margin-bottom:16px;animation:fadeInDown .35s ease,fadeOut .5s ease 3.5s forwards;}
.alert-sukses{background:#e8f5e9;color:#2e7d32;border:1px solid #a5d6a7;}
.alert-error{background:#fdecea;color:#c62828;border:1px solid #ef9a9a;}
@keyframes fadeInDown{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeOut{from{opacity:1;max-height:80px;margin-bottom:16px;padding:12px 16px}to{opacity:0;max-height:0;margin-bottom:0;padding:0;overflow:hidden}}

/* ── Tabel badges ── */
.kd-trx{font-family:'Courier New',monospace;font-size:12px;color:var(--muted);}
.badge-harian{background:var(--blue-dim);color:var(--blue);border-radius:20px;padding:2px 10px;font-size:11px;font-weight:800;}
.badge-member-baru{background:#e8f5e9;color:#2e7d32;border-radius:20px;padding:2px 10px;font-size:11px;font-weight:800;}
.badge-perpanjang{background:#fff3e0;color:#e65100;border-radius:20px;padding:2px 10px;font-size:11px;font-weight:800;}
.badge-produk{background:var(--gold-dim);color:var(--gold);border-radius:20px;padding:2px 10px;font-size:11px;font-weight:800;}
.badge-gabungan{background:#f3e8ff;color:#7e22ce;border-radius:20px;padding:2px 10px;font-size:11px;font-weight:800;}
.badge-kode-member{background:var(--gold-dim);color:var(--gold);border-radius:20px;padding:2px 10px;font-size:11px;font-weight:700;}

/* ══ TAB (fullpage style seperti halaman member) ══ */
/* tab-bar dihapus */

/* ══ PANEL FULLPAGE (tab gaya member) ══ */
.halaman{display:none;}
.halaman.tampil{display:block;}

/* ── Pilih item ── */
.seksi-label{font-size:10px;font-weight:900;letter-spacing:2px;color:var(--muted);text-transform:uppercase;margin:16px 0 10px;padding-bottom:6px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:8px;}
.badge-seksi{padding:2px 10px;border-radius:20px;font-size:10px;font-weight:800;}
.badge-seksi.layanan{background:#1e293b;color:#f1f5f9;}
.badge-seksi.produk{background:#1e293b;color:#f1f5f9;}

/* Grid layanan */
.layanan-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px;margin-bottom:8px;}
.layanan-card{border:2px solid var(--border);border-radius:12px;padding:0;cursor:pointer;transition:all .18s;background:var(--bg);text-align:center;user-select:none;position:relative;overflow:hidden;max-width:220px;}
.layanan-card:hover{border-color:var(--blue);transform:translateY(-2px);box-shadow:0 4px 12px rgba(37,99,235,0.15);}
.layanan-card.terpilih{border-color:var(--blue);box-shadow:0 4px 12px rgba(37,99,235,0.2);}
/* area foto layanan — pakai height tetap agar tidak stretch */
.layanan-card .lc-foto-wrap{width:100%;height:130px;overflow:hidden;background:#f0f0f0;display:flex;align-items:center;justify-content:center;}
.layanan-card .lc-foto{width:100%;height:100%;object-fit:contain;display:block;transition:transform .25s;}
.layanan-card:hover .lc-foto{transform:scale(1.04);}
/* info bawah */
.layanan-card .lc-info{padding:8px 10px 10px;}
.layanan-card .lc-nama{font-weight:800;font-size:12px;color:var(--text);margin-bottom:3px;}
.layanan-card .lc-harga{font-size:12px;font-weight:900;color:#dc2626;}
.lc-check{position:absolute;top:7px;right:8px;background:var(--blue);color:#fff;border-radius:10px;font-size:10px;font-weight:900;padding:1px 7px;display:none;}
.layanan-card.terpilih .lc-check{display:block;}

/* Grid produk */
.produk-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:10px;}
.produk-card{
    border:2px solid var(--border);border-radius:10px;padding:0;
    transition:all .18s;background:var(--bg);text-align:center;
    user-select:none;position:relative;overflow:hidden;
}
.produk-card:not(.terpilih){cursor:pointer;}
.produk-card:not(.terpilih):hover{border-color:var(--gold);transform:translateY(-2px);box-shadow:0 4px 12px rgba(201,168,76,0.15);}
.produk-card.terpilih{border-color:var(--gold);box-shadow:0 4px 12px rgba(201,168,76,0.2);cursor:default;}
/* area foto — ambil hampir seluruh card */
.produk-card .pc-foto-wrap{
    width:100%;aspect-ratio:1/1;overflow:hidden;
    background:#f0f0f0;display:flex;align-items:center;justify-content:center;
}
.produk-card .pc-foto{width:100%;height:100%;object-fit:cover;display:block;transition:transform .25s;}
.produk-card:not(.terpilih):hover .pc-foto{transform:scale(1.06);}
/* info bawah — tipis saja */
.produk-card .pc-info{padding:6px 8px 7px;}
.produk-card .pc-nama{font-weight:800;font-size:11px;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.produk-card .pc-harga{font-size:11px;font-weight:900;color:#dc2626;margin-top:1px;}



/* Kontrol +/- di bawah card */
.pc-qty-ctrl{
    display:none;align-items:center;justify-content:center;
    margin-top:8px;border-radius:8px;overflow:hidden;
    border:1.5px solid var(--gold);
}
.produk-card.terpilih .pc-qty-ctrl{display:flex;}
.pc-qty-ctrl .btn-min,.pc-qty-ctrl .btn-plus{
    width:30px;height:26px;border:none;cursor:pointer;
    font-size:17px;font-weight:900;line-height:1;
    display:flex;align-items:center;justify-content:center;
    transition:background .15s;flex-shrink:0;
}
.pc-qty-ctrl .btn-min{background:#fdecea;color:var(--red);}
.pc-qty-ctrl .btn-min:hover{background:var(--red);color:#fff;}
.pc-qty-ctrl .btn-plus{background:var(--gold);color:#000;}
.pc-qty-ctrl .btn-plus:hover{filter:brightness(1.1);}
.pc-qty-num{font-weight:900;font-size:13px;min-width:28px;text-align:center;color:var(--text);background:#fff;line-height:26px;}

/* Cari member */
.cari-member-wrap{position:relative;margin-bottom:8px;}
.cari-member-input{width:100%;padding:10px 14px 10px 36px;border:1.5px solid var(--border);border-radius:8px;font-family:'Nunito',sans-serif;font-size:14px;color:var(--text);outline:none;transition:border-color .2s;}
.cari-member-input:focus{border-color:#dc2626;}
.cari-member-wrap .ico{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--muted);}
.cari-hasil{position:absolute;top:calc(100% + 4px);left:0;right:0;background:var(--card);border:1px solid var(--border);border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.12);z-index:10;max-height:220px;overflow-y:auto;display:none;}
.cari-hasil.tampil{display:block;}
.hasil-item{padding:10px 14px;cursor:pointer;font-size:13px;border-bottom:1px solid var(--border);}
.hasil-item:last-child{border-bottom:none;}
.hasil-item:hover{background:var(--blue-dim);}
.hasil-item .hi-nama{font-weight:800;color:var(--text);}
.hasil-item .hi-info{font-size:11px;color:var(--muted);margin-top:2px;}
.member-terpilih-box{background:var(--blue-dim);border:1.5px solid var(--blue);border-radius:8px;padding:10px 14px;display:flex;align-items:center;gap:10px;margin-bottom:8px;}
.mt-info{flex:1;}
.mt-nama{font-weight:800;font-size:13px;color:var(--text);}
.mt-kode{font-size:11px;color:var(--blue);font-weight:700;margin-top:2px;}
.btn-hapus-member{background:none;border:none;color:var(--red);cursor:pointer;font-size:16px;}

/* ── Footer aksi (sticky) ── */
.footer-aksi{position:sticky;bottom:0;background:var(--card);border-top:1px solid var(--border);padding:14px 22px;display:flex;align-items:center;justify-content:space-between;gap:12px;z-index:5;}
.footer-total-label{font-size:12px;color:var(--muted);font-weight:600;}
.footer-total-val{font-size:20px;font-weight:900;color:#111827;}
.btn-lanjut{padding:11px 28px;background:var(--gold);color:#000;border:none;border-radius:10px;font-family:'Nunito',sans-serif;font-weight:900;font-size:15px;cursor:pointer;transition:all .2s;}
.btn-lanjut:hover{background:var(--gold-light);}
.btn-lanjut:disabled{background:var(--border);color:var(--muted);cursor:not-allowed;}
.btn-kembali{padding:11px 20px;background:none;border:1.5px solid var(--border);border-radius:10px;font-family:'Nunito',sans-serif;font-weight:700;font-size:14px;cursor:pointer;color:var(--muted);transition:all .2s;}
.btn-kembali:hover{border-color:var(--text);color:var(--text);}

/* ── Halaman bayar ── */
.bayar-wrap{display:grid;grid-template-columns:1fr 320px;gap:20px;padding:20px 22px;}
@media(max-width:700px){.bayar-wrap{grid-template-columns:1fr;}}
.rincian-list{background:var(--bg);border-radius:10px;padding:12px;margin-bottom:14px;}
.rincian-item{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);font-size:13px;gap:10px;}
.rincian-item:last-child{border-bottom:none;}
.ri-thumb{width:44px;height:44px;border-radius:8px;object-fit:cover;border:1px solid var(--border);background:#f5f5f5;flex-shrink:0;}
.ri-thumb-icon{width:44px;height:44px;border-radius:8px;background:var(--blue-dim);border:1px solid rgba(37,99,235,0.2);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
.ri-thumb-layanan{width:44px;height:44px;border-radius:8px;background:var(--gold-dim);border:1px solid var(--gold-border);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;color:var(--gold);}
.ri-info{flex:1;min-width:0;}
.ri-nama{font-weight:700;color:var(--text);}
.ri-detail{font-size:11px;color:var(--muted);}
.ri-sub{font-weight:900;color:var(--text);white-space:nowrap;}
.total-box{background:var(--text);color:#fff;border-radius:10px;padding:14px 18px;display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;}
.tb-label{font-size:13px;font-weight:700;opacity:.7;}
.tb-val{font-size:22px;font-weight:900;color:var(--gold);}
.input-bayar{width:100%;padding:12px 14px;border:1.5px solid var(--border);border-radius:8px;font-family:'Nunito',sans-serif;font-size:16px;font-weight:800;color:var(--text);outline:none;transition:border-color .2s;margin-bottom:8px;}
.input-bayar:focus{border-color:var(--gold);}
.kembalian-box{border-radius:8px;padding:10px 14px;font-weight:800;font-size:14px;display:flex;justify-content:space-between;margin-bottom:12px;}
.kembalian-box.oke{background:#e8f5e9;color:#2e7d32;border:1px solid #a5d6a7;}
.kembalian-box.kurang{background:#fdecea;color:#c62828;border:1px solid #ef9a9a;}
.btn-bayar{width:100%;padding:14px;background:var(--gold);color:#000;border:none;border-radius:10px;font-family:'Nunito',sans-serif;font-size:16px;font-weight:900;cursor:pointer;transition:all .2s;}
.btn-bayar:hover{background:var(--gold-light);}
.btn-bayar:disabled{background:var(--border);color:var(--muted);cursor:not-allowed;}
.form-member-baru{background:var(--bg);border:1.5px solid var(--blue);border-radius:10px;padding:14px;margin-bottom:14px;}
.fm-title{font-size:11px;font-weight:900;color:var(--blue);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;display:flex;align-items:center;gap:6px;}
.form-member-baru .grup input,.form-member-baru .grup select{background:#fff;}
.info-perpanjang{background:var(--bg);border:1.5px solid #e65100;border-radius:10px;padding:14px;margin-bottom:14px;}
.ip-title{font-size:11px;font-weight:900;color:#e65100;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;}
.ip-row{display:flex;justify-content:space-between;font-size:13px;padding:3px 0;}
.ip-row span:first-child{color:var(--muted);}
.ip-row span:last-child{font-weight:800;color:var(--text);}
.ip-row.new span:last-child{color:#2e7d32;font-weight:900;}

/* Detail modal */
.detail-tbl{width:100%;border-collapse:collapse;font-size:13px;}
.detail-tbl th{background:var(--bg);padding:7px 10px;font-size:11px;font-weight:800;color:var(--muted);text-transform:uppercase;border-bottom:1px solid var(--border);}
.detail-tbl td{padding:8px 10px;border-bottom:1px solid var(--border);}
.detail-tbl tr:last-child td{border-bottom:none;}
.detail-tbl .total-row td{font-weight:900;background:var(--bg);color:#111827;}
</style>
</head>
<body>

<?php $this->load->view('templates/sidebar') ?>


<div class="konten">

    <?php if ($this->session->flashdata('sukses')): ?>
    <div class="alert-sukses" id="alertSukses">
        <i class="fas fa-check-circle"></i>
        <?= htmlspecialchars($this->session->flashdata('sukses')) ?>
        <?php if ($this->session->flashdata('id_trx_baru')): ?>
        &nbsp;—
        <a href="<?= base_url('index.php/Transaksi/struk/'.$this->session->flashdata('id_trx_baru')) ?>"
           target="_blank" style="color:inherit;text-decoration:underline;">
            <i class="fas fa-print"></i> Cetak Struk
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert-error" id="alertError">
        <i class="fas fa-exclamation-circle"></i>
        <?= htmlspecialchars($this->session->flashdata('error')) ?>
    </div>
    <?php endif; ?>

    <!-- ══ TAB 1: RIWAYAT HARI INI ══ -->
    <div class="halaman tampil" id="tabRiwayat">
        <div class="kartu">
            <div class="kartu-head">
                <h3><i class="fas fa-history"></i>
                    Transaksi Hari Ini &nbsp;
                    <span style="font-size:12px;color:var(--muted);font-weight:600;">
                        <?= date('d M Y') ?> · Kasir: <?= htmlspecialchars($username) ?>
                    </span>
                </h3>
                <div class="kartu-head-kanan">
                    <div class="search-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text" class="input-search" id="cariTrx"
                            placeholder="Cari transaksi..." onkeyup="cariData()">
                    </div>
                    <button class="btn-tambah" onclick="gantiTab('tambah')">
                        <i class="fas fa-plus"></i> Tambah Transaksi
                    </button>
                </div>
            </div>

            <div class="info-halaman">
                <span id="infoData"></span>
            </div>

            <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Tipe</th>
                        <th>Member</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="isiTabel"></tbody>
            </table>
            </div>

            <div class="pagination-wrap">
                <div class="pagination-info" id="paginasiInfo"></div>
                <div class="pagination-tombol" id="paginasiTombol"></div>
            </div>
        </div>
    </div>

    <!-- ══ TAB 2: TAMBAH TRANSAKSI ══ -->
    <div class="halaman" id="tabTambah">
        <div class="kartu">
            <div class="kartu-head">
                <h3><i class="fas fa-cash-register" style="color:var(--gold);"></i> Tambah Transaksi</h3>
                <div class="kartu-head-kanan">
                    <button class="btn-kembali" onclick="gantiTab('riwayat')">
                        <i class="fas fa-arrow-left"></i> Kembali ke Riwayat
                    </button>
                </div>
            </div>

            <div style="padding:16px 22px 0;">

                <!-- LAYANAN -->
                <div class="seksi-label">
                    <span class="badge-seksi layanan"><i class="fas fa-id-card"></i> Layanan</span>
                    Pilih Layanan
                </div>

                <!-- Cari member perpanjang (muncul saat pilih perpanjang) -->
                <div id="wrapCariMember" style="display:none;margin-bottom:14px;max-width:460px;">
                    <div style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:6px;">
                        <i class="fas fa-search"></i> Cari member yang akan diperpanjang
                        <span style="font-weight:600;"> (nama atau kode, aktif maupun nonaktif)</span>
                    </div>
                    <div id="memberTerpilihWrap" style="display:none;">
                        <div class="member-terpilih-box">
                            <div class="mt-info">
                                <div class="mt-nama" id="mtNama">—</div>
                                <div class="mt-kode" id="mtKode">—</div>
                            </div>
                            <button class="btn-hapus-member" onclick="hapusMemberTerpilih()" title="Ganti">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </div>
                    </div>
                    <div id="cariMemberInputWrap">
                        <div class="cari-member-wrap">
                            <i class="fas fa-search ico"></i>
                            <input type="text" class="cari-member-input" id="inputCariMember"
                                placeholder="Ketik nama atau kode member..." autocomplete="off"
                                oninput="cariMemberPerpanjang(this.value)">
                            <div class="cari-hasil" id="hasilCariMember"></div>
                        </div>
                    </div>
                </div>

                <div class="layanan-grid">
                    <?php foreach ($layanan as $lyr): ?>
                    <?php
                        /*
                         * Tipe layanan ditentukan dari kode_item & nama secara berurutan:
                         *  - L-001 (atau nama mengandung "harian"/"kartu") → layanan_harian
                         *  - nama mengandung "perpanjang"                   → perpanjang
                         *  - selain itu                                     → member_baru
                         *
                         * Kode L-001 dst dibuat otomatis oleh sistem saat owner tambah layanan
                         * di Master Produk. Penentuan tipe berdasarkan nama tetap sebagai
                         * fallback agar layanan lama yang namanya sudah ada tetap jalan.
                         */
                        $nm_lower = strtolower($lyr->nm_produk);
                        if (strpos($nm_lower, 'harian') !== false || strpos($nm_lower, 'kartu') !== false) {
                            $tipe_lyr   = 'layanan_harian';
                            $durasi_lyr = 0;
                            $icon_lyr   = '🎫';
                        } elseif (strpos($nm_lower, 'perpanjang') !== false) {
                            $tipe_lyr   = 'perpanjang';
                            $durasi_lyr = 0;
                            $icon_lyr   = '🔄';
                        } else {
                            // Layanan paket member baru — hitung durasi dari nama (misal "1 Bulan", "2 Bulan")
                            $tipe_lyr   = 'member_baru';
                            preg_match('/(\d+)\s*bulan/i', $lyr->nm_produk, $m);
                            $durasi_lyr = isset($m[1]) ? intval($m[1]) : 1;
                            $icon_lyr   = '<i class="fas fa-id-card" style="font-size:26px;color:#2563eb;"></i>';
                        }
                        $is_perpanjang = ($tipe_lyr === 'perpanjang');
                        $foto_lyr      = ($lyr->foto && $lyr->foto !== 'default.png')
                                       ? base_url('assets/img/produk/' . $lyr->foto)
                                       : base_url('assets/img/produk/default.png');
                    ?>
                    <div class="layanan-card"
                         data-id="<?= $lyr->kode_item ?>"
                         data-nama="<?= htmlspecialchars($lyr->nm_produk) ?>"
                         data-harga="<?= $lyr->harga_jual ?>"
                         data-tipe="<?= $tipe_lyr ?>"
                         data-durasi="<?= $durasi_lyr ?>"
                         data-jenis="layanan"
                         data-foto="<?= $foto_lyr ?>"
                         onclick="pilihLayanan(this)">
                        <div class="lc-foto-wrap">
                            <img src="<?= $foto_lyr ?>" class="lc-foto"
                                 onerror="this.onerror=null;this.src='<?= base_url('assets/img/produk/default.png') ?>'">
                        </div>
                        <div class="lc-info">
                            <div class="lc-nama"><?= htmlspecialchars($lyr->nm_produk) ?></div>
                            <div class="lc-harga" <?= $is_perpanjang ? 'id="hargaPerpanjang"' : '' ?>>
                                <?= $is_perpanjang ? 'Pilih member dulu' : 'Rp '.number_format($lyr->harga_jual,0,',','.') ?>
                            </div>
                        </div>
                        <div class="lc-check">✓</div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($layanan)): ?>
                    <div style="grid-column:1/-1;padding:16px;text-align:center;color:var(--muted);font-size:13px;">
                        Belum ada layanan. Tambahkan di Master Produk & Layanan.
                    </div>
                    <?php endif; ?>

                    <!-- ══ CARD PERPANJANG MEMBER — selalu di posisi PALING AKHIR ══ -->
                    <div class="layanan-card" id="cardPerpanjangMember"
                         data-id="PERPANJANG"
                         data-tipe="perpanjang_manual"
                         onclick="klikCardPerpanjang(this)"
                         style="border-color:var(--border);">
                        <div class="lc-foto-wrap" style="background:#0d0d0d;align-items:center;justify-content:center;">
                            <i class="fas fa-redo-alt" style="font-size:42px;color:#c9a84c;filter:drop-shadow(0 0 6px rgba(201,168,76,0.4));"></i>
                        </div>
                        <div class="lc-info">
                            <div class="lc-nama">Perpanjang Member</div>
                            <div class="lc-harga" style="color:var(--muted);font-size:11px;font-weight:700;">Pilih member &amp; durasi</div>
                        </div>
                        <div class="lc-check">✓</div>
                    </div>
                </div><!-- /layanan-grid -->

                <!-- Pilih durasi perpanjang (muncul setelah member dipilih) -->
                <div id="wrapDurasiPerpanjang" style="display:none;margin:10px 0 0;max-width:460px;">
                    <div style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:6px;">Pilih durasi perpanjang:</div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <?php foreach ($paket_perpanjang as $pkt): ?>
                        <button class="durasi-btn"
                            data-durasi="<?= $pkt['durasi'] ?>"
                            data-harga="<?= $pkt['harga'] ?>"
                            data-label="<?= $pkt['label'] ?>"
                            onclick="pilihDurasiPerpanjang(this)"
                            style="flex:1;min-width:100px;padding:10px;border:2px solid var(--border);border-radius:8px;
                            background:var(--bg);font-family:'Nunito',sans-serif;font-weight:800;
                            font-size:13px;cursor:pointer;transition:all .15s;">
                            <?= $pkt['label'] ?><br><span style="color:var(--gold);">Rp <?= number_format($pkt['harga'],0,',','.') ?></span>
                        </button>
                        <?php endforeach; ?>
                        <?php if (empty($paket_perpanjang)): ?>
                        <div style="font-size:12px;color:var(--muted);padding:8px;">
                            Belum ada paket perpanjang. Tambahkan di Master Produk &amp; Layanan.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- PRODUK -->
                <div class="seksi-label" style="margin-top:20px;">
                    <span class="badge-seksi produk"><i class="fas fa-box"></i> Produk</span>
                    Pilih Produk
                </div>
                <div class="search-wrap" style="margin-bottom:12px;max-width:320px;">
                    <i class="fas fa-search"></i>
                    <input type="text" class="input-search" placeholder="Cari produk..."
                        oninput="filterProduk(this.value)">
                </div>
                <div class="produk-grid" id="produkGrid">
                    <?php foreach ($produk as $p): ?>
                    <?php $foto = ($p->foto && $p->foto !== 'default.png')
                        ? base_url('assets/img/produk/'.$p->foto)
                        : base_url('assets/img/produk/default.png'); ?>
                    <div class="produk-card" id="card_<?= $p->id_produk ?>"
                         data-id="<?= $p->id_produk ?>" data-nama="<?= htmlspecialchars($p->nm_produk) ?>"
                         data-harga="<?= $p->harga_jual ?>" data-satuan="<?= $p->satuan ?>"
                         data-foto="<?= $foto ?>"
                         onclick="klikProdukCard(event,'<?= $p->id_produk ?>')">
                        <div class="pc-foto-wrap">
                            <img src="<?= $foto ?>" class="pc-foto"
                                 onerror="this.onerror=null;this.src='<?= base_url('assets/img/produk/default.png') ?>'">
                        </div>
                        <div class="pc-info">
                        <div class="pc-nama"><?= htmlspecialchars($p->nm_produk) ?></div>
                        <div class="pc-harga">Rp <?= number_format($p->harga_jual,0,',','.') ?></div>
                        </div>
                        <!-- Kontrol qty -->
                        <div class="pc-qty-ctrl" id="qtyCtrl_<?= $p->id_produk ?>">
                            <button class="btn-min" onclick="ubahQtyProduk(event,'<?= $p->id_produk ?>',-1)">−</button>
                            <span class="pc-qty-num" id="qtyNum_<?= $p->id_produk ?>">1</span>
                            <button class="btn-plus" onclick="ubahQtyProduk(event,'<?= $p->id_produk ?>',1)">+</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if(empty($produk)): ?>
                    <div style="grid-column:1/-1;padding:20px;text-align:center;color:var(--muted);font-size:13px;">
                        Belum ada produk.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Footer sticky -->
            <div class="footer-aksi">
                <div>
                    <div class="footer-total-label">Total Pembelian</div>
                    <div class="footer-total-val" id="footerTotal">Rp 0</div>
                </div>
                <button class="btn-lanjut" id="btnLanjut" onclick="keHalamanBayar()" disabled>
                    Lanjut ke Pembayaran <i class="fas fa-arrow-right"></i>
                </button>
                <div id="hintDurasi" style="display:none;font-size:11px;font-weight:700;color:#e65100;margin-top:6px;text-align:right;">
                    <i class="fas fa-exclamation-circle"></i> Pilih durasi perpanjang terlebih dahulu
                </div>
            </div>
        </div>
    </div>

    <!-- ══ TAB 3: PEMBAYARAN ══ -->
    <div class="halaman" id="tabBayar">
        <div class="kartu">
            <div class="kartu-head">
                <h3><i class="fas fa-receipt" style="color:var(--gold);"></i> Proses Pembayaran</h3>
            </div>

            <div class="bayar-wrap">
                <!-- Kiri: Rincian -->
                <div>
                    <div style="font-size:12px;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">
                        Rincian Pembelian
                    </div>
                    <div class="rincian-list" id="rincianList"></div>

                    <!-- Form member baru -->
                    <div class="form-member-baru" id="formMemberBaru" style="display:none;">
                        <div class="fm-title"><i class="fas fa-user-plus"></i> Data Member Baru</div>
                        <div class="grup">
                            <label>Nama Lengkap *</label>
                            <input type="text" id="fnm_member" placeholder="Nama lengkap member">
                        </div>
                        <div class="grup-row">
                            <div class="grup">
                                <label>Jenis Kelamin *</label>
                                <select id="fjns_kelamin">
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="grup">
                                <label>No. HP *</label>
                                <input type="text" id="fno_hp" placeholder="08xxxxxxxx">
                            </div>
                        </div>
                        <div class="grup">
                            <label>Alamat</label>
                            <input type="text" id="falamat" placeholder="Alamat lengkap">
                        </div>
                    </div>

                    <!-- Info perpanjang -->
                    <div class="info-perpanjang" id="infoMemberPerpanjang" style="display:none;">
                        <div class="ip-title"><i class="fas fa-id-card"></i> Data Member Perpanjang</div>
                        <div class="ip-row"><span>Kode</span><span id="impKode">—</span></div>
                        <div class="ip-row"><span>Nama</span><span id="impNama">—</span></div>
                        <div class="ip-row"><span>Status Saat Ini</span><span id="impStatus">—</span></div>
                        <div class="ip-row"><span>Jatuh Tempo Lama</span><span id="impTempo">—</span></div>
                        <div class="ip-row new"><span>Jatuh Tempo Baru</span><span id="impTempoBaru">—</span></div>
                    </div>
                </div>

                <!-- Kanan: Bayar -->
                <div>
                    <div class="total-box">
                        <div class="tb-label">Total Pembayaran</div>
                        <div class="tb-val" id="totalBayarVal">Rp 0</div>
                    </div>

                    <div style="font-size:11px;font-weight:800;color:var(--muted);letter-spacing:1px;text-transform:uppercase;margin-bottom:6px;">
                        Uang Diterima
                    </div>
                    <input type="number" class="input-bayar" id="inputBayar"
                        placeholder="Masukkan nominal..." min="0" oninput="hitungKembalian()">

                    <div id="kembalianBox" style="display:none;" class="kembalian-box oke">
                        <span id="kembalianLabel">Kembalian</span>
                        <span id="kembalianVal">Rp 0</span>
                    </div>

                    <!-- Nominal cepat -->
                    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:14px;" id="nominalCepat"></div>

                    <button class="btn-bayar" id="btnBayar" onclick="prosesTransaksi()" disabled>
                        <i class="fas fa-check-circle"></i> PROSES PEMBAYARAN
                    </button>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer-aksi">
                <div></div>
                <button class="btn-kembali" onclick="gantiTab('tambah')">
                    <i class="fas fa-arrow-left"></i> Kembali Pilih Item
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Form submit -->
<form id="formTransaksi" action="<?= base_url('index.php/Transaksi/simpan') ?>" method="POST" style="display:none;">
    <input type="hidden" name="items"         id="fItems">
    <input type="hidden" name="tipe_transaksi" id="fTipe">
    <input type="hidden" name="kd_member"     id="fKdMember">
    <input type="hidden" name="id_member"     id="fIdMember">
    <input type="hidden" name="durasi_bulan"  id="fDurasi">
    <input type="hidden" name="nm_member"     id="fNmMember">
    <input type="hidden" name="jns_kelamin"   id="fJnsKelamin">
    <input type="hidden" name="no_hp"         id="fNoHp">
    <input type="hidden" name="alamat"        id="fAlamat">
</form>

<!-- Modal detail transaksi -->
<div class="overlay" id="overlayDetail" onclick="if(event.target===this)tutupModal('overlayDetail')">
    <div class="modal" style="max-width:520px;">
        <button class="modal-tutup" onclick="tutupModal('overlayDetail')">✕</button>
        <div class="modal-judul">Detail <em>Transaksi</em></div>
        <div class="modal-sub" id="detailKode">—</div>
        <div class="modal-garis"></div>
        <div id="detailMeta" style="font-size:12px;color:var(--muted);margin-bottom:10px;"></div>
        <div class="table-responsive"><table class="detail-tbl">
            <thead>
                <tr>
                    <th style="text-align:left;">Item</th>
                    <th style="text-align:center;">Qty</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody id="detailTbody"></tbody>
        </table></div>
        <div style="margin-top:14px;text-align:right;">
            <a id="btnStruk" href="#" target="_blank"
               style="padding:9px 18px;background:var(--gold);color:#000;border-radius:8px;
               font-weight:800;font-size:13px;text-decoration:none;">
                <i class="fas fa-print"></i> Cetak Struk
            </a>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     MODAL PERPANJANG MEMBER
     ══════════════════════════════════════════════════════════ -->
<div class="overlay-modal" id="overlayPerpanjang" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:100;align-items:center;justify-content:center;padding:16px;">
    <div style="background:var(--card);border-radius:16px;width:100%;max-width:480px;box-shadow:0 20px 60px rgba(0,0,0,.3);overflow:hidden;">
        <!-- Header modal -->
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-weight:900;font-size:15px;color:var(--text);">🔄 Perpanjang Member</div>
                <div style="font-size:11px;color:var(--muted);margin-top:2px;">Cari nama atau kode member (aktif, nonaktif, dan arsip)</div>
            </div>
            <button onclick="tutupModalPerpanjang()" style="background:none;border:none;font-size:20px;color:var(--muted);cursor:pointer;line-height:1;">✕</button>
        </div>

        <!-- Step 1: Cari member -->
        <div id="pmStep1" style="padding:16px 20px 4px;">
            <div style="position:relative;margin-bottom:6px;">
                <i class="fas fa-search" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--muted);pointer-events:none;"></i>
                <input type="text" class="cari-member-input" id="pmInputCari"
                    placeholder="Ketik nama atau kode member..."
                    autocomplete="off"
                    style="padding-left:36px;width:100%;box-sizing:border-box;"
                    oninput="pmCariMember(this.value)">
            </div>
            <!-- Hasil cari inline di bawah input -->
            <div id="pmHasilCari"
                style="display:none;border:1px solid var(--border);border-radius:8px;
                overflow-y:auto;max-height:240px;background:var(--card);margin-bottom:8px;">
            </div>
        </div>

        <!-- Step 2: Member terpilih + pilih durasi -->
        <div id="pmStep2" style="display:none;padding:0 20px 20px;">
            <!-- Info member terpilih -->
            <div style="background:var(--blue-dim);border:1.5px solid var(--blue);border-radius:8px;padding:10px 14px;display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                <div style="flex:1;">
                    <div style="font-weight:800;font-size:13px;color:var(--text);" id="pmNama">—</div>
                    <div style="font-size:11px;color:var(--blue);font-weight:700;margin-top:2px;" id="pmKodeStatus">—</div>
                </div>
                <button onclick="pmGantiMember()" style="background:none;border:none;color:var(--muted);cursor:pointer;font-size:12px;font-weight:700;text-decoration:underline;">
                    Ganti
                </button>
            </div>

            <!-- Pilih durasi -->
            <div style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:8px;">Pilih paket perpanjangan:</div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;" id="pmDurasiList">
                <?php foreach ($paket_perpanjang as $pkt): ?>
                <button class="pm-durasi-btn"
                    data-durasi="<?= $pkt['durasi'] ?>"
                    data-harga="<?= $pkt['harga'] ?>"
                    data-label="<?= $pkt['label'] ?>"
                    onclick="pmPilihDurasi(this)"
                    style="flex:1;min-width:100px;padding:12px;border:2px solid var(--border);border-radius:10px;
                    background:var(--bg);font-family:'Nunito',sans-serif;font-weight:800;
                    font-size:13px;cursor:pointer;transition:all .15s;text-align:center;">
                    <?= $pkt['label'] ?><br>
                    <span style="color:var(--gold);font-size:14px;">Rp <?= number_format($pkt['harga'],0,',','.') ?></span>
                </button>
                <?php endforeach; ?>
                <?php if (empty($paket_perpanjang)): ?>
                <div style="font-size:12px;color:var(--muted);padding:8px;">
                    Belum ada paket. Tambahkan di Master Produk.
                </div>
                <?php endif; ?>
            </div>

            <!-- Tombol konfirmasi -->
            <button id="pmBtnKonfirmasi" onclick="pmKonfirmasi()"
                style="margin-top:14px;width:100%;padding:13px;background:var(--gold);color:#000;border:none;
                border-radius:10px;font-family:'Nunito',sans-serif;font-weight:900;font-size:15px;cursor:pointer;
                opacity:.5;pointer-events:none;transition:all .2s;">
                Tambahkan ke Keranjang
            </button>
        </div>
    </div>
</div>

<?php $this->load->view('templates/scripts') ?>

<script>
/* ═══ DATA ═══ */
var semuaTrx   = <?= json_encode(array_values($transaksi)) ?>;
var BASE_URL   = '<?= base_url('index.php/Transaksi') ?>';
var IMG_DEF    = '<?= base_url('assets/img/produk/default.png') ?>';
var PER_HAL    = 15, halAktif = 1, dataFilter = semuaTrx.slice();

/* State keranjang */
var keranjang        = [];
var layananCard      = null;  // el card layanan yang dipilih
var memberDipilih    = null;  // obj member untuk perpanjang
var durasiPerpanjang = 0;     // 1 atau 2

/* ══ STATE MODAL PERPANJANG MEMBER ══ */
var pm_memberDipilih = null;   // member yang dipilih di modal
var pm_durasiDipilih = null;   // {durasi, harga, label}

function klikCardPerpanjang(el){
    // Toggle: jika sudah terpilih, buka modal lagi buat ganti
    bukaModalPerpanjang();
}

function bukaModalPerpanjang(){
    var overlay = document.getElementById('overlayPerpanjang');
    overlay.style.display = 'flex';
    // Reset ke step 1
    if(!pm_memberDipilih){
        pmResetKeStep1();
    }
    // Auto-focus ke input
    setTimeout(function(){ document.getElementById('pmInputCari').focus(); }, 120);
}

function tutupModalPerpanjang(){
    document.getElementById('overlayPerpanjang').style.display = 'none';
    // Jika belum ada konfirmasi (keranjang belum ada perpanjang_manual), un-select card
    var adaPerpanjangDiKeranjang = keranjang.some(function(k){ return k.tipe==='perpanjang_manual'; });
    if(!adaPerpanjangDiKeranjang){
        var card = document.getElementById('cardPerpanjangMember');
        if(card) card.classList.remove('terpilih');
        // Juga un-select dari layananCard jika itu card perpanjang
        if(layananCard && layananCard.id === 'cardPerpanjangMember'){
            layananCard = null;
        }
    }
    updateFooter();
}

function pmResetKeStep1(){
    pm_memberDipilih = null;
    pm_durasiDipilih = null;
    document.getElementById('pmInputCari').value = '';
    document.getElementById('pmHasilCari').innerHTML = '';
    document.getElementById('pmHasilCari').style.display = 'none';
    document.getElementById('pmStep1').style.display = 'block';
    document.getElementById('pmStep2').style.display = 'none';
    document.getElementById('pmBtnKonfirmasi').style.opacity = '.5';
    document.getElementById('pmBtnKonfirmasi').style.pointerEvents = 'none';
    document.querySelectorAll('.pm-durasi-btn').forEach(function(b){
        b.style.borderColor = 'var(--border)';
        b.style.background = 'var(--bg)';
    });
    setTimeout(function(){ document.getElementById('pmInputCari').focus(); }, 80);
}

function pmGantiMember(){
    pmResetKeStep1();
}

var pmCariTimer = null;
function pmCariMember(val){
    clearTimeout(pmCariTimer);
    var box = document.getElementById('pmHasilCari');
    if(!val || val.length < 2){ box.style.display='none'; return; }
    // Tampilkan loading
    box.innerHTML = '<div style="padding:12px 14px;color:var(--muted);font-size:13px;"><i class="fas fa-spinner fa-spin"></i> Mencari...</div>';
    box.style.display = 'block';
    pmCariTimer = setTimeout(function(){
        var url = BASE_URL + '/cari_member_perpanjang?q=' + encodeURIComponent(val);
        fetch(url)
            .then(function(r){
                if(!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(function(data){
                if(!data || !data.length){
                    box.innerHTML = '<div class="hasil-item" style="color:var(--muted);padding:12px 14px;">Member tidak ditemukan</div>';
                } else {
                    box.innerHTML = data.map(function(m){
                        var statusBadge = m.status === 'aktif'
                            ? '<span style="background:#e8f5e9;color:#2e7d32;border-radius:10px;padding:1px 7px;font-size:10px;font-weight:800;">Aktif</span>'
                            : '<span style="background:#fdecea;color:#c62828;border-radius:10px;padding:1px 7px;font-size:10px;font-weight:800;">Nonaktif</span>';
                        var safeM = JSON.stringify(m).replace(/\\/g,'\\\\').replace(/'/g,"\\'");
                        return '<div class="hasil-item" onclick=\'pmPilihMember('+safeM+')\'>'
                            + '<div class="hi-nama">' + m.nm_member + ' ' + statusBadge + '</div>'
                            + '<div class="hi-info">' + m.kd_member + ' · s/d ' + formatTgl(m.jatuh_tempo) + '</div>'
                            + '</div>';
                    }).join('');
                }
                box.style.display = 'block';
            })
            .catch(function(err){
                box.innerHTML = '<div style="padding:12px 14px;color:#c62828;font-size:13px;">Gagal: ' + err.message + '</div>';
                box.style.display = 'block';
                console.error('pmCariMember error:', err);
            });
    }, 300);
}

function pmPilihMember(m){
    pm_memberDipilih = m;
    pm_durasiDipilih = null;
    // Tampilkan info member
    document.getElementById('pmNama').textContent = m.nm_member;
    var diarsipkan = m.deleted_at && m.deleted_at !== null && m.deleted_at !== '';
    var statusTeks = diarsipkan ? '(Arsip)' : (m.status === 'aktif' ? '(Aktif)' : '(Nonaktif)');
    document.getElementById('pmKodeStatus').textContent = m.kd_member + ' · s/d ' + formatTgl(m.jatuh_tempo) + ' ' + statusTeks;
    // Pindah ke step 2
    document.getElementById('pmStep1').style.display = 'none';
    document.getElementById('pmStep2').style.display = 'block';
    // Reset pilihan durasi
    document.querySelectorAll('.pm-durasi-btn').forEach(function(b){
        b.style.borderColor = 'var(--border)';
        b.style.background = 'var(--bg)';
    });
    document.getElementById('pmBtnKonfirmasi').style.opacity = '.5';
    document.getElementById('pmBtnKonfirmasi').style.pointerEvents = 'none';
}

function pmPilihDurasi(el){
    pm_durasiDipilih = {
        durasi: parseInt(el.dataset.durasi),
        harga:  parseInt(el.dataset.harga),
        label:  el.dataset.label
    };
    document.querySelectorAll('.pm-durasi-btn').forEach(function(b){
        b.style.borderColor = 'var(--border)';
        b.style.background = 'var(--bg)';
    });
    el.style.borderColor = 'var(--gold)';
    el.style.background = 'var(--gold-dim)';
    document.getElementById('pmBtnKonfirmasi').style.opacity = '1';
    document.getElementById('pmBtnKonfirmasi').style.pointerEvents = 'auto';
}

function pmKonfirmasi(){
    if(!pm_memberDipilih || !pm_durasiDipilih) return;
    // Simpan ke state global (dipakai oleh proses transaksi)
    memberDipilih    = pm_memberDipilih;
    durasiPerpanjang = pm_durasiDipilih.durasi;
    // Tandai card sebagai terpilih
    var card = document.getElementById('cardPerpanjangMember');
    if(card){ card.classList.add('terpilih'); layananCard = card; }
    // Hapus perpanjang lama dari keranjang, ganti dengan yang baru
    keranjang = keranjang.filter(function(k){ return k.tipe !== 'perpanjang_manual'; });
    // Update label harga di card
    var hargaEl = card ? card.querySelector('.lc-harga') : null;
    if(hargaEl) hargaEl.textContent = 'Perpanjang ' + pm_durasiDipilih.label + ' · ' + formatRp(pm_durasiDipilih.harga);
    // Push ke keranjang
    keranjang.push({
        id:     'perpanjang_manual',
        nama:   'Perpanjang Member ' + pm_durasiDipilih.label,
        harga:  pm_durasiDipilih.harga,
        jumlah: 1,
        tipe:   'perpanjang_manual',
        durasi: pm_durasiDipilih.durasi,
        icon:   '🔄',
        jenis:  'layanan',
        foto:   ''
    });
    // Tutup modal
    document.getElementById('overlayPerpanjang').style.display = 'none';
    updateFooter();
}

// Tutup modal perpanjang jika klik overlay (bukan konten)
document.getElementById('overlayPerpanjang').addEventListener('click', function(e){
    if(e.target === this) tutupModalPerpanjang();
});
// Tutup dengan ESC
document.addEventListener('keydown', function(e){
    if(e.key === 'Escape'){
        tutupModal('overlayDetail');
        tutupModalPerpanjang();
    }
});

/* ═══ AUTO HIDE ALERT ═══ */
(function(){
    ['alertSukses','alertError'].forEach(function(id){
        var el=document.getElementById(id);
        if(!el) return;
        setTimeout(function(){ if(el.parentNode) el.parentNode.removeChild(el); },4000);
    });
})();

/* ═══ TAB ═══ */
function gantiTab(tab){
    ['riwayat','tambah','bayar'].forEach(function(t){
        var el=document.getElementById('tab'+t.charAt(0).toUpperCase()+t.slice(1));
        if(el) el.className='halaman'+(t===tab?' tampil':'');
    });
    // Selalu reset saat kembali ke riwayat atau membuka tambah transaksi baru
    if(tab==='riwayat' || tab==='tambah') resetPilihItem();
    window.scrollTo(0,0);
}

/* ═══ TABEL RIWAYAT ═══ */
function formatRp(n){ return 'Rp '+parseInt(n).toLocaleString('id-ID'); }
function formatTgl(t){ var d=new Date(t),b=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; return d.getDate()+' '+b[d.getMonth()]+' '+d.getFullYear(); }
function tipeBadge(t){
    var m={'penjualan':'<span class="badge-produk">Produk</span>','layanan_harian':'<span class="badge-harian">Harian</span>','member_baru':'<span class="badge-member-baru">Member Baru</span>','perpanjang':'<span class="badge-perpanjang">Perpanjang</span>','gabungan':'<span class="badge-gabungan">Gabungan</span>'};
    return m[t]||'<span class="badge-produk">'+t+'</span>';
}
function renderTabel(){
    var mulai=(halAktif-1)*PER_HAL,selesai=mulai+PER_HAL,halIni=dataFilter.slice(mulai,selesai),total=dataFilter.length,totalHal=Math.ceil(total/PER_HAL)||1;
    var tbody=document.getElementById('isiTabel');
    if(!halIni.length){
        tbody.innerHTML='<tr><td colspan="6" class="kosong"><i class="fas fa-receipt"></i> '+(semuaTrx.length===0?'Belum ada transaksi hari ini. Klik "Tambah Transaksi" untuk mulai.':'Tidak ditemukan.')+'</td></tr>';
    } else {
        tbody.innerHTML=halIni.map(function(t,i){
            var mem=(t.kd_member&&t.kd_member!=='-')?'<span class="badge-kode-member">'+t.kd_member+'</span>':'<span style="color:var(--muted);font-size:12px;">Umum</span>';
            return '<tr><td class="no-col">'+(mulai+i+1)+'</td><td><span class="kd-trx">'+(t.kd_transaksi||'-')+'</span></td><td>'+tipeBadge(t.tipe_transaksi)+'</td><td>'+mem+'</td><td style="font-weight:900;">'+formatRp(t.total)+'</td><td><button class="btn-edit" onclick="lihatDetail('+t.id_transaksi+')"><i class="fas fa-eye"></i> Detail</button></td></tr>';
        }).join('');
    }
    document.getElementById('infoData').textContent=total>0?'Menampilkan '+(mulai+1)+'–'+Math.min(selesai,total)+' dari '+total+' transaksi':'Belum ada transaksi hari ini';
    renderPaginasi(totalHal);
}
function renderPaginasi(tot){
    var info=document.getElementById('paginasiInfo'),tom=document.getElementById('paginasiTombol');
    info.textContent='Total '+dataFilter.length+' transaksi';
    if(tot<=1){tom.innerHTML='';return;}
    var h='<button class="btn-page-nav" onclick="gantHal('+(halAktif-1)+')"'+(halAktif===1?' disabled':'')+'><i class="fas fa-chevron-left"></i> Prev</button>';
    for(var i=1;i<=tot;i++) h+='<button class="btn-page'+(i===halAktif?' aktif':'')+'" onclick="gantHal('+i+')">'+i+'</button>';
    h+='<button class="btn-page-nav" onclick="gantHal('+(halAktif+1)+')"'+(halAktif===tot?' disabled':'')+'>Next <i class="fas fa-chevron-right"></i></button>';
    tom.innerHTML=h;
}
function gantHal(h){ var tot=Math.ceil(dataFilter.length/PER_HAL)||1; if(h<1||h>tot)return; halAktif=h; renderTabel(); }
function cariData(){
    var kata=document.getElementById('cariTrx').value.toLowerCase();
    dataFilter=semuaTrx.filter(function(t){ return (t.kd_transaksi||'').toLowerCase().indexOf(kata)!==-1||(t.kd_member||'').toLowerCase().indexOf(kata)!==-1||(t.tipe_transaksi||'').toLowerCase().indexOf(kata)!==-1; });
    halAktif=1; renderTabel();
}

/* ═══ RESET PILIH ITEM ═══ */
function resetPilihItem(){
    keranjang=[]; layananCard=null; memberDipilih=null; durasiPerpanjang=0;
    pm_memberDipilih=null; pm_durasiDipilih=null;
    document.querySelectorAll('.layanan-card').forEach(function(c){ c.classList.remove('terpilih'); });
    document.querySelectorAll('.produk-card').forEach(function(c){
        c.classList.remove('terpilih');
        var id = c.dataset.id;
        var qtyEl  = document.getElementById('qtyNum_'+id);
        if(qtyEl)  qtyEl.textContent  = '1';
    });
    // Reset label card perpanjang
    var pmCard = document.getElementById('cardPerpanjangMember');
    if(pmCard){ var h=pmCard.querySelector('.lc-harga'); if(h) h.textContent='Pilih member & durasi'; }
    document.getElementById('wrapCariMember').style.display='none';
    document.getElementById('wrapDurasiPerpanjang').style.display='none';
    document.getElementById('memberTerpilihWrap').style.display='none';
    document.getElementById('cariMemberInputWrap').style.display='block';
    document.getElementById('inputCariMember').value='';
    document.getElementById('hasilCariMember').innerHTML='';
    document.getElementById('hasilCariMember').classList.remove('tampil');
    var hpEl = document.getElementById('hargaPerpanjang');
    if(hpEl) hpEl.textContent='Pilih member dulu';
    document.querySelectorAll('.durasi-btn').forEach(function(b){ b.style.borderColor='var(--border)'; b.style.background='var(--bg)'; });
    updateFooter();
}

/* ═══ PILIH LAYANAN ═══ */
function pilihLayanan(el){
    var tipe=el.dataset.tipe;
    // Toggle
    if(layananCard===el){
        el.classList.remove('terpilih');
        layananCard=null;
        keranjang=keranjang.filter(function(k){ return k.tipe==='produk'; });
        document.getElementById('wrapCariMember').style.display='none';
        document.getElementById('wrapDurasiPerpanjang').style.display='none';
        memberDipilih=null; durasiPerpanjang=0;
        updateFooter(); return;
    }
    // Hapus layanan lama
    if(layananCard){ layananCard.classList.remove('terpilih'); }
    keranjang=keranjang.filter(function(k){ return k.tipe==='produk'; });
    el.classList.add('terpilih');
    layananCard=el;

    if(tipe==='perpanjang'){
        document.getElementById('wrapCariMember').style.display='block';
        document.getElementById('wrapDurasiPerpanjang').style.display='none';
        memberDipilih=null; durasiPerpanjang=0;
        document.getElementById('memberTerpilihWrap').style.display='none';
        document.getElementById('cariMemberInputWrap').style.display='block';
        document.getElementById('inputCariMember').value='';
        // Auto-focus ke input pencarian member
        setTimeout(function(){ document.getElementById('inputCariMember').focus(); }, 80);
        // Jangan push keranjang dulu, tunggu member & durasi dipilih
    } else {
        document.getElementById('wrapCariMember').style.display='none';
        document.getElementById('wrapDurasiPerpanjang').style.display='none';
        var iconMap = {'layanan_harian':'🎫','member_baru':'member','perpanjang':'🔄'};
        keranjang.push({ id:el.dataset.id, nama:el.dataset.nama, harga:parseInt(el.dataset.harga), jumlah:1, tipe:tipe, durasi:el.dataset.durasi||0, icon:iconMap[tipe]||'📋', jenis:'layanan', foto:el.dataset.foto||'' });
    }
    updateFooter();
}

/* ═══ CARI MEMBER PERPANJANG ═══ */
var cariTimer=null;
function cariMemberPerpanjang(val){
    clearTimeout(cariTimer);
    var box=document.getElementById('hasilCariMember');
    if(!val||val.length<2){ box.classList.remove('tampil'); return; }
    cariTimer=setTimeout(function(){
        fetch(BASE_URL+'/cari_member_perpanjang?q='+encodeURIComponent(val))
            .then(function(r){ return r.json(); })
            .then(function(data){
                if(!data||!data.length){
                    box.innerHTML='<div class="hasil-item" style="color:var(--muted);">Member tidak ditemukan</div>';
                } else {
                    box.innerHTML=data.map(function(m){
                        var statusBadge=m.status==='aktif'
                            ?'<span style="background:#e8f5e9;color:#2e7d32;border-radius:10px;padding:1px 7px;font-size:10px;font-weight:800;">Aktif</span>'
                            :'<span style="background:#fdecea;color:#c62828;border-radius:10px;padding:1px 7px;font-size:10px;font-weight:800;">Nonaktif</span>';
                        var safeM=JSON.stringify(m).replace(/\\/g,'\\\\').replace(/'/g,"\\'");
                        return '<div class="hasil-item" onclick=\'pilihMemberPerpanjang('+safeM+')\'>'
                            +'<div class="hi-nama">'+m.nm_member+' '+statusBadge+'</div>'
                            +'<div class="hi-info">'+m.kd_member+' · s/d '+formatTgl(m.jatuh_tempo)+'</div>'
                            +'</div>';
                    }).join('');
                }
                box.classList.add('tampil');
            });
    },300);
}

function pilihMemberPerpanjang(m){
    memberDipilih=m;
    document.getElementById('mtNama').textContent=m.nm_member;
    document.getElementById('mtKode').textContent=m.kd_member+' · s/d '+formatTgl(m.jatuh_tempo)+(m.status==='nonaktif'?' (nonaktif)':'');
    document.getElementById('memberTerpilihWrap').style.display='block';
    document.getElementById('cariMemberInputWrap').style.display='none';
    document.getElementById('hasilCariMember').classList.remove('tampil');
    // Tampilkan pilih durasi
    document.getElementById('wrapDurasiPerpanjang').style.display='block';
    durasiPerpanjang=0;
    document.querySelectorAll('.durasi-btn').forEach(function(b){ b.style.borderColor='var(--border)'; b.style.background='var(--bg)'; });
    // Hapus perpanjang lama dari keranjang
    keranjang=keranjang.filter(function(k){ return k.tipe!=='perpanjang'; });
    updateFooter();
}

function hapusMemberTerpilih(){
    memberDipilih=null; durasiPerpanjang=0;
    document.getElementById('memberTerpilihWrap').style.display='none';
    document.getElementById('cariMemberInputWrap').style.display='block';
    document.getElementById('inputCariMember').value='';
    document.getElementById('wrapDurasiPerpanjang').style.display='none';
    document.getElementById('hargaPerpanjang').textContent='Pilih member dulu';
    keranjang=keranjang.filter(function(k){ return k.tipe!=='perpanjang'; });
    document.querySelectorAll('.durasi-btn').forEach(function(b){ b.style.borderColor='var(--border)'; b.style.background='var(--bg)'; });
    updateFooter();
}

function pilihDurasiPerpanjang(el){
    durasiPerpanjang=parseInt(el.dataset.durasi);
    var harga=parseInt(el.dataset.harga);
    document.querySelectorAll('.durasi-btn').forEach(function(b){ b.style.borderColor='var(--border)'; b.style.background='var(--bg)'; });
    el.style.borderColor='var(--gold)'; el.style.background='var(--gold-dim)';
    document.getElementById('hargaPerpanjang').textContent=formatRp(harga);
    // Update keranjang perpanjang
    keranjang=keranjang.filter(function(k){ return k.tipe!=='perpanjang'; });
    var fotoLayanan = layananCard ? (layananCard.dataset.foto||'') : '';
    keranjang.push({ id:'perpanjang', nama:'Perpanjang Member '+(durasiPerpanjang===1?'1 Bulan':'2 Bulan'), harga:harga, jumlah:1, tipe:'perpanjang', durasi:durasiPerpanjang, icon:'🔄', jenis:'layanan', foto:fotoLayanan });
    updateFooter();
}

/* ═══ PILIH PRODUK ═══ */
/* ── Klik card produk (area luar tombol +/-) = tambah 1 ── */
function klikProdukCard(e, id){
    // Jika klik tombol +/- di dalam card, biarkan handler mereka yang jalan
    if(e.target.classList.contains('btn-min')||e.target.classList.contains('btn-plus')) return;
    ubahQtyProduk(e, id, 1);
}

function ubahQtyProduk(e, id, delta){
    e.stopPropagation();
    var idx   = keranjang.findIndex(function(k){ return k.id===id && k.tipe==='produk'; });
    var card  = document.getElementById('card_'+id);
    var qtyEl = document.getElementById('qtyNum_'+id);

    if(idx === -1 && delta > 0){
        /* ── Pertama kali dipilih: masuk keranjang qty=1 ── */
        var nm = card.dataset.nama, hr = parseInt(card.dataset.harga), foto = card.dataset.foto||'';
        keranjang.push({ id:id, nama:nm, harga:hr, jumlah:1, tipe:'produk', durasi:0, foto:foto, jenis:'produk' });
        card.classList.add('terpilih');
        qtyEl.textContent = '1';
    } else if(idx !== -1){
        keranjang[idx].jumlah += delta;
        if(keranjang[idx].jumlah <= 0){
            /* ── Qty jadi 0: batalkan pilihan ── */
            keranjang.splice(idx, 1);
            card.classList.remove('terpilih');
            qtyEl.textContent  = '1';
            badge.textContent  = '1';
            updateFooter();
            return;
        }
        /* ── Update qty ── */
        qtyEl.textContent  = keranjang[idx].jumlah;
    }
    updateFooter();
}

function filterProduk(kata){
    kata=kata.toLowerCase();
    document.querySelectorAll('.produk-card').forEach(function(c){
        c.style.display=(c.dataset.nama||'').toLowerCase().indexOf(kata)!==-1?'':'none';
    });
}

/* ═══ TOTAL & BTN LANJUT ═══ */
function hitungTotal(){ return keranjang.reduce(function(s,k){ return s+k.jumlah*k.harga; },0); }
function updateFooter(){
    var total=hitungTotal();
    document.getElementById('footerTotal').textContent=formatRp(total);
    var boleh=keranjang.length>0;
    var perluDurasi=false;
    // Jika ada perpanjang (dari lama atau manual), wajib sudah pilih member & durasi
    if(keranjang.some(function(k){return k.tipe==='perpanjang'||k.tipe==='perpanjang_manual';}) && (!memberDipilih||!durasiPerpanjang)) { boleh=false; }
    // Jika layanan perpanjang card dipilih tapi belum ada di keranjang (belum pilih durasi), blok
    if(layananCard&&layananCard.dataset.tipe==='perpanjang'&&!keranjang.some(function(k){return k.tipe==='perpanjang';})) {
        boleh=false;
        if(memberDipilih && !durasiPerpanjang) perluDurasi=true;
    }
    // Card perpanjang manual dipilih tapi belum ada di keranjang
    if(layananCard&&layananCard.id==='cardPerpanjangMember'&&!keranjang.some(function(k){return k.tipe==='perpanjang_manual';})){
        boleh=false;
    }
    document.getElementById('btnLanjut').disabled=!boleh;
    var hintEl=document.getElementById('hintDurasi');
    if(hintEl) hintEl.style.display=perluDurasi?'block':'none';
}

/* ═══ KE HALAMAN BAYAR ═══ */
function keHalamanBayar(){
    if(!keranjang.length){ alert('Pilih minimal satu item!'); return; }
    renderHalamanBayar();
    gantiTab('bayar');
}

function tambahBulan(tgl,n){
    var d=new Date(tgl); d.setMonth(d.getMonth()+n); return d.toISOString().slice(0,10);
}

function renderHalamanBayar(){
    // Rincian
    var html='';
    keranjang.forEach(function(k){
        var thumbHtml='';
        if(k.foto && k.foto !== ''){
            // Semua item yang punya foto (produk maupun layanan) — tampilkan fotonya
            thumbHtml='<img class="ri-thumb" src="'+k.foto+'" onerror="this.onerror=null;this.style.display=\'none\'">';
        } else if(k.tipe==='perpanjang'){
            thumbHtml='<div class="ri-thumb-layanan">🔄</div>';
        } else {
            thumbHtml='<div class="ri-thumb-layanan">📋</div>';
        }
        html+='<div class="rincian-item">'+thumbHtml+'<div class="ri-info"><div class="ri-nama">'+k.nama+'</div>'+(k.jumlah>1?'<div class="ri-detail">'+k.jumlah+' × '+formatRp(k.harga)+'</div>':'')+'</div><div class="ri-sub">'+formatRp(k.jumlah*k.harga)+'</div></div>';
    });
    document.getElementById('rincianList').innerHTML=html;

    var total=hitungTotal();
    document.getElementById('totalBayarVal').textContent=formatRp(total);

    var adaMemberBaru=keranjang.some(function(k){return k.tipe==='member_baru';});
    var adaPerpanjang=keranjang.some(function(k){return k.tipe==='perpanjang'||k.tipe==='perpanjang_manual';});
    document.getElementById('formMemberBaru').style.display=adaMemberBaru?'block':'none';
    document.getElementById('infoMemberPerpanjang').style.display=adaPerpanjang?'block':'none';

    if(adaPerpanjang&&memberDipilih){
        var mulai=(memberDipilih.jatuh_tempo>=new Date().toISOString().slice(0,10))?memberDipilih.jatuh_tempo:new Date().toISOString().slice(0,10);
        document.getElementById('impKode').textContent=memberDipilih.kd_member;
        document.getElementById('impNama').textContent=memberDipilih.nm_member;
        document.getElementById('impStatus').textContent=memberDipilih.status==='aktif'?'Aktif':'Nonaktif';
        document.getElementById('impTempo').textContent=formatTgl(memberDipilih.jatuh_tempo);
        document.getElementById('impTempoBaru').textContent=formatTgl(tambahBulan(mulai,durasiPerpanjang));
    }

    // Nominal cepat
    var nominals=[total];
    [10000,50000,100000].forEach(function(n){ var v=Math.ceil(total/n)*n; if(v>total) nominals.push(v); });
    nominals=nominals.filter(function(n,i,a){return a.indexOf(n)===i;}).slice(0,4);
    document.getElementById('nominalCepat').innerHTML=nominals.map(function(n){
        return '<button onclick="setNominal('+n+')" style="padding:6px 12px;border:1px solid var(--border);border-radius:6px;background:var(--bg);font-family:Nunito,sans-serif;font-size:12px;font-weight:700;cursor:pointer;color:var(--text);">'+formatRp(n)+'</button>';
    }).join('');

    document.getElementById('inputBayar').value='';
    document.getElementById('kembalianBox').style.display='none';
    document.getElementById('btnBayar').disabled=true;
}

function setNominal(n){ document.getElementById('inputBayar').value=n; hitungKembalian(); }

function hitungKembalian(){
    var total=hitungTotal(), bayar=parseInt(document.getElementById('inputBayar').value)||0;
    var box=document.getElementById('kembalianBox'), btn=document.getElementById('btnBayar');
    if(!bayar){ box.style.display='none'; btn.disabled=true; return; }
    var kem=bayar-total;
    box.style.display='flex';
    if(kem<0){
        box.className='kembalian-box kurang';
        document.getElementById('kembalianLabel').textContent='Kurang';
        document.getElementById('kembalianVal').textContent='− '+formatRp(Math.abs(kem));
        btn.disabled=true;
    } else {
        box.className='kembalian-box oke';
        document.getElementById('kembalianLabel').textContent='Kembalian';
        document.getElementById('kembalianVal').textContent=formatRp(kem);
        btn.disabled=false;
    }
}

/* ═══ PROSES TRANSAKSI ═══ */
function prosesTransaksi(){
    var adaMemberBaru=keranjang.some(function(k){return k.tipe==='member_baru';});
    if(adaMemberBaru){
        var nm=document.getElementById('fnm_member').value.trim();
        var jk=document.getElementById('fjns_kelamin').value;
        var hp=document.getElementById('fno_hp').value.trim();
        if(!nm||!jk||!hp){ alert('Lengkapi data member baru (nama, jenis kelamin, dan no HP)!'); return; }
        document.getElementById('fNmMember').value=nm;
        document.getElementById('fJnsKelamin').value=jk;
        document.getElementById('fNoHp').value=hp;
        document.getElementById('fAlamat').value=document.getElementById('falamat').value;
    }
    var adaPerpanjang=keranjang.some(function(k){return k.tipe==='perpanjang'||k.tipe==='perpanjang_manual';});
    if(adaPerpanjang&&memberDipilih){
        document.getElementById('fIdMember').value=memberDipilih.id_member;
        document.getElementById('fKdMember').value=memberDipilih.kd_member;
    }
    // Kalau keranjang berisi PRODUK sekaligus LAYANAN, tipe transaksinya
    // "Gabungan" -- bukan ikut tipe layanan yang kebetulan ada duluan.
    var adaProdukDiKeranjang  = keranjang.some(function(k){ return k.jenis==='produk'; });
    var adaLayananDiKeranjang = keranjang.some(function(k){ return k.jenis==='layanan'; });
    var tipeUtama='penjualan';
    if(adaProdukDiKeranjang && adaLayananDiKeranjang) tipeUtama='gabungan';
    else if(keranjang.some(function(k){return k.tipe==='member_baru';})) tipeUtama='member_baru';
    else if(keranjang.some(function(k){return k.tipe==='perpanjang'||k.tipe==='perpanjang_manual';})) tipeUtama='perpanjang';
    else if(keranjang.some(function(k){return k.tipe==='layanan_harian';})) tipeUtama='layanan_harian';
    var layananItem=keranjang.find(function(k){return k.tipe==='member_baru'||k.tipe==='perpanjang'||k.tipe==='perpanjang_manual';});
    if(layananItem) document.getElementById('fDurasi').value=layananItem.durasi;
    document.getElementById('fItems').value=JSON.stringify(keranjang);
    document.getElementById('fTipe').value=tipeUtama;
    document.getElementById('formTransaksi').submit();
}

/* ═══ MODAL DETAIL ═══ */
function lihatDetail(id){
    fetch(BASE_URL+'/detail/'+id)
        .then(function(r){return r.json();})
        .then(function(data){
            var h=data.header;
            document.getElementById('detailKode').textContent=h.kd_transaksi||'-';
            document.getElementById('btnStruk').href=BASE_URL+'/struk/'+id;
            document.getElementById('detailMeta').innerHTML=
                formatTgl(h.tgl_transaksi)+' · '+tipeBadge(h.tipe_transaksi)+
                ' · Kasir: <strong>'+h.username+'</strong>'+
                (h.kd_member&&h.kd_member!=='-'?' · Member: <strong>'+h.kd_member+'</strong>':'')+
                (h.jatuh_tempo&&(h.tipe_transaksi==='perpanjang'||h.tipe_transaksi==='member_baru')
                    ? ' · Aktif s/d: <strong style="color:#16a34a;">'+formatTgl(h.jatuh_tempo)+'</strong>'
                    : '');
            var rows='';
            data.detail.forEach(function(d){
                rows+='<tr><td>'+d.nm_item+'</td><td style="text-align:center;">'+d.jumlah+'</td><td style="text-align:right;font-weight:800;">'+formatRp(d.total)+'</td></tr>';
            });
            rows+='<tr class="total-row"><td colspan="2">TOTAL</td><td style="text-align:right;">'+formatRp(h.total)+'</td></tr>';
            document.getElementById('detailTbody').innerHTML=rows;
            bukaModal('overlayDetail');
        });
}
function bukaModal(id){ document.getElementById(id).classList.add('tampil'); }
function tutupModal(id){ document.getElementById(id).classList.remove('tampil'); }

/* Tutup dropdown cari jika klik luar */
document.addEventListener('click',function(e){
    var box=document.getElementById('hasilCariMember');
    if(box&&!box.contains(e.target)&&e.target.id!=='inputCariMember') box.classList.remove('tampil');
});

renderTabel();
</script>

<script src="<?= base_url('assets/js/transaksi.js') ?>"></script>
</body>
</html>