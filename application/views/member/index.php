<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keanggotaan Member — Nazriell.A Fitness</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/main.css') . '?v=' . time() ?>">
<style>
.nama-col  { text-align:left !important; font-weight:700; }
.kode-col  { font-weight:800; color:var(--gold); font-size:13px; }
.alamat-col { text-align:left !important; color:var(--muted); font-size:12px; max-width:140px; }

.badge-aktif {
    background:var(--green-dim); color:var(--green);
    border:1px solid rgba(22,163,74,0.2);
    padding:4px 10px; border-radius:5px;
    font-size:11px; font-weight:700;
    display:inline-flex; align-items:center; gap:4px;
}
.badge-nonaktif {
    background:var(--red-dim); color:var(--red);
    border:1px solid rgba(220,38,38,0.2);
    padding:4px 10px; border-radius:5px;
    font-size:11px; font-weight:700;
    display:inline-flex; align-items:center; gap:4px;
}
.badge-arsip {
    background:#f3f4f6; color:#6b7280;
    border:1px solid #e5e7eb;
    padding:4px 10px; border-radius:5px;
    font-size:11px; font-weight:700;
    display:inline-flex; align-items:center; gap:4px;
}
.badge-hadir {
    background:var(--green-dim); color:var(--green);
    border:1px solid rgba(22,163,74,0.2);
    padding:4px 10px; border-radius:5px;
    font-size:11px; font-weight:700;
    display:inline-flex; align-items:center; gap:4px;
}

/* Tab */
.tab-bar {
    display:flex; gap:8px; margin-bottom:20px;
    width:fit-content;
}
.tab-btn {
    padding:9px 22px; border-radius:8px;
    border:2px solid var(--border);
    cursor:pointer; font-size:13px; font-weight:700;
    font-family:'Nunito',sans-serif;
    background:var(--card); color:var(--muted);
    transition:all 0.2s;
    display:flex; align-items:center; gap:7px;
    box-shadow:0 1px 3px rgba(0,0,0,0.06);
}
.tab-btn:hover:not(.aktif) {
    border-color:var(--gold-border);
    color:var(--gold);
    background:#fffdf5;
    transform:translateY(-1px);
    box-shadow:0 4px 10px rgba(201,168,76,0.15);
}
.tab-btn.aktif {
    background:var(--dark,#1a1200);
    color:var(--gold);
    border-color:var(--gold-border);
    box-shadow:0 4px 12px rgba(201,168,76,0.2);
    transform:translateY(-1px);
}
.tab-btn i { font-size:14px; }

/* Badge counter di tab */
.tab-count {
    background:rgba(255,255,255,0.15); color:inherit;
    padding:1px 7px; border-radius:20px; font-size:11px;
}
.tab-btn:not(.aktif) .tab-count {
    background:var(--bg); color:var(--muted);
}

/* Tombol ikon kecil */
.btn-ikon {
    width:30px; height:30px; border-radius:6px;
    display:inline-flex; align-items:center; justify-content:center;
    cursor:pointer; font-size:13px; transition:all 0.2s;
    border:1px solid; font-family:'Nunito',sans-serif;
}
.btn-ikon-edit   { background:var(--gold-dim); color:var(--gold); border-color:var(--gold-border); }
.btn-ikon-arsip  { background:#fee2e2; color:#dc2626; border-color:#fca5a5; }
.btn-ikon-pulih  { background:var(--green-dim); color:var(--green); border-color:rgba(22,163,74,0.2); }
.btn-ikon-absen  { background:var(--green-dim); color:var(--green); border-color:rgba(22,163,74,0.2); }
.btn-ikon-riwayat { background:var(--blue-dim); color:var(--blue); border-color:rgba(37,99,235,0.2); }
.btn-ikon-perpanjang { background:var(--gold-dim); color:var(--gold); border-color:var(--gold-border); }
.btn-ikon-edit:hover      { background:var(--gold); color:#000; }
.btn-ikon-arsip:hover     { background:#dc2626; color:#fff; }
.btn-ikon-pulih:hover     { background:var(--green); color:#fff; }
.btn-ikon-absen:hover     { background:var(--green); color:#fff; }
.btn-ikon-riwayat:hover   { background:var(--blue); color:#fff; }
.btn-ikon-perpanjang:hover{ background:var(--gold); color:#000; }
.btn-ikon:disabled        { background:#f0f0f0; color:#ccc; border-color:#e0e0e0; cursor:not-allowed; }

/* Tombol batal absen — merah dengan efek pulse */
.btn-ikon-batal-absen {
    background:var(--red-dim); color:var(--red);
    border-color:rgba(220,38,38,0.3);
    position:relative;
    animation: pulse-red 1.8s infinite;
}
.btn-ikon-batal-absen:hover { background:var(--red); color:#fff; }
@keyframes pulse-red {
    0%, 100% { box-shadow: 0 0 0 0 rgba(220,38,38,0.3); }
    50%       { box-shadow: 0 0 0 5px rgba(220,38,38,0); }
}
.aksi-wrap { display:flex; align-items:center; gap:4px; justify-content:center; }

/* Jam */
.jam-badge {
    background:var(--green-dim); color:var(--green);
    border:1px solid rgba(22,163,74,0.2);
    padding:4px 10px; border-radius:5px;
    font-size:12px; font-weight:700;
    display:inline-flex; align-items:center; gap:5px;
}

/* Stat box */
.stat-box {
    flex:1; background:var(--bg); border:1px solid var(--border);
    border-radius:10px; padding:12px 16px; text-align:center; min-width:100px;
}
.stat-box .angka {
    font-size:24px; font-weight:900; color:var(--gold);
    font-family:'Nunito', sans-serif; line-height:1;
}
.stat-box .ket { font-size:11px; color:var(--muted); margin-top:4px; font-weight:600; }

/* Kalender riwayat */
.riwayat-scroll { max-height:340px; overflow-y:auto; padding-right:4px; }
.riwayat-bulan-label {
    font-size:11px; font-weight:800; color:var(--muted);
    text-transform:uppercase; letter-spacing:1.5px;
    padding:8px 0 6px; border-bottom:1px solid var(--border);
    margin-bottom:4px; display:flex; align-items:center; gap:6px;
}
.riwayat-bulan-label i { color:var(--gold); }
.riwayat-item {
    display:flex; align-items:center; gap:12px;
    padding:9px 10px; border-radius:8px;
    margin-bottom:4px; transition:background 0.15s;
}
.riwayat-item:hover { background:var(--bg); }
.riwayat-tanggal-kotak {
    width:42px; height:42px; border-radius:8px; flex-shrink:0;
    background:var(--gold-dim); border:1px solid var(--gold-border);
    display:flex; flex-direction:column;
    align-items:center; justify-content:center;
}
.riwayat-tanggal-kotak .tgl-angka {
    font-size:16px; font-weight:900; color:var(--gold); line-height:1;
    font-family:'Nunito', sans-serif;
}
.riwayat-tanggal-kotak .tgl-hari {
    font-size:9px; color:var(--muted); font-weight:700;
    text-transform:uppercase; letter-spacing:0.5px;
}
.riwayat-info { flex:1; }
.riwayat-info .tgl-lengkap {
    font-size:13px; font-weight:700; color:var(--text);
}
.riwayat-jam-badge {
    display:inline-flex; align-items:center; gap:5px;
    background:var(--green-dim); color:var(--green);
    border:1px solid rgba(22,163,74,0.2);
    padding:3px 10px; border-radius:5px;
    font-size:12px; font-weight:700; margin-top:3px;
}
.riwayat-kosong {
    text-align:center; padding:32px; color:var(--muted); font-size:13px;
}
.riwayat-kosong i {
    font-size:32px; display:block; margin-bottom:10px;
    opacity:0.2; color:var(--gold);
}

/* Info box arsip — compact */
.info-arsip-box {
    background:#fffbeb; border:1px solid #fde68a;
    border-radius:8px; padding:9px 14px; margin-bottom:14px;
    display:flex; align-items:center; gap:10px; font-size:12px;
    color:#92400e;
}
.info-arsip-box i { color:#d97706; font-size:14px; flex-shrink:0; }

/* Tanda tanggal arsip */
.arsip-date-badge {
    display:inline-flex; align-items:center; gap:5px;
    background:#f3f4f6; color:#6b7280;
    border:1px solid #e5e7eb;
    padding:3px 9px; border-radius:5px;
    font-size:11px; font-weight:700;
}

/* ══ TABEL → KARTU DI HP ══ */
@media (max-width:640px){
    .tabel-mobile-card{ min-width:0; width:100%; }
    .tabel-mobile-card thead{ display:none; }
    .tabel-mobile-card, .tabel-mobile-card tbody{ display:block; width:100%; }
    .tabel-mobile-card td{ display:block; width:100%; border:none; padding:0; text-align:left; }
    .tabel-mobile-card td.kosong{
        text-align:center !important; padding:30px 10px !important;
        grid-column:1 / -1 !important; font-size:14px !important;
        font-weight:400 !important; color:var(--muted) !important;
        border:none !important; margin:0 !important;
    }

    .tabel-mobile-card tr{
        display:block; width:100%;
        background:var(--card); border:1px solid var(--border);
        border-radius:12px; padding:14px 16px; margin-bottom:12px;
        box-shadow:0 1px 4px rgba(0,0,0,0.05);
        box-sizing:border-box;
    }
    /* Baris kosong ("Belum ada data") tetap 1 kolom biasa, bukan grid */
    .tabel-mobile-card tr:has(td.kosong){ display:block; }

    /* ── Kartu Daftar Member (9 kolom) ──
       Pakai CSS grid supaya kode member & badge status bisa sejajar
       di satu baris tanpa risiko numpuk (sebelumnya pakai position:absolute
       yang gampang menabrak teks lain). */
    .tabel-member-card tr{
        display:grid; width:100%; box-sizing:border-box;
        grid-template-columns: 1fr auto;
        column-gap:10px;
    }
    .tabel-member-card td:nth-child(1){ /* kode */
        grid-column:1; font-size:12px; font-weight:800; color:var(--gold);
        padding-bottom:8px; margin-bottom:8px; border-bottom:1px solid var(--border);
        align-self:end;
    }
    .tabel-member-card td:nth-child(8){ /* status badge — sebaris dengan kode, rata kanan */
        grid-column:2; padding-bottom:8px; margin-bottom:8px;
        border-bottom:1px solid var(--border);
        display:flex; align-items:start; justify-content:flex-end;
    }
    .tabel-member-card td:nth-child(2){ /* nama */
        grid-column:1 / -1;
        font-size:16px; font-weight:800; color:var(--text); padding-bottom:12px;
    }
    .tabel-member-card td:nth-child(3),
    .tabel-member-card td:nth-child(4),
    .tabel-member-card td:nth-child(6){
        grid-column:1 / -1;
        display:flex; justify-content:space-between; align-items:center;
        padding:7px 0; border-bottom:1px dashed var(--border); font-size:13px;
    }
    .tabel-member-card td:nth-child(7){
        grid-column:1 / -1;
        display:flex; justify-content:space-between; align-items:center;
        padding:7px 0 12px; font-size:13px;
    }
    .tabel-member-card td:nth-child(5){ /* alamat */
        grid-column:1 / -1;
        display:flex; flex-direction:column; gap:3px;
        padding:7px 0 10px; border-bottom:1px dashed var(--border);
        font-size:13px; color:var(--muted); max-width:none;
    }
    .tabel-member-card td:nth-child(3)::before{ content:'Jenis Kelamin'; }
    .tabel-member-card td:nth-child(4)::before{ content:'No. HP'; }
    .tabel-member-card td:nth-child(5)::before{ content:'Alamat'; }
    .tabel-member-card td:nth-child(6)::before{ content:'Tgl Daftar'; }
    .tabel-member-card td:nth-child(7)::before{ content:'Jatuh Tempo'; }
    .tabel-member-card td:nth-child(3)::before,
    .tabel-member-card td:nth-child(4)::before,
    .tabel-member-card td:nth-child(5)::before,
    .tabel-member-card td:nth-child(6)::before,
    .tabel-member-card td:nth-child(7)::before{
        font-weight:700; color:var(--muted); font-size:11px;
        text-transform:uppercase; letter-spacing:.4px;
    }
    .tabel-member-card td:nth-child(9){ /* aksi */
        grid-column:1 / -1;
        padding-top:12px; border-top:1px solid var(--border); margin-top:2px;
    }
    /* Tombol aksi (ikon) tetap sejajar horizontal — jangan sampai ketumpuk
       vertikal oleh aturan global ".aksi-wrap{flex-direction:column}" di main.css */
    .tabel-member-card td:nth-child(9) .aksi-wrap{
        flex-direction:row; flex-wrap:wrap; justify-content:flex-start; gap:8px;
    }
    .tabel-member-card td:nth-child(9) .btn-ikon{ width:34px; height:34px; }
}

/* ══ Tabel Arsip Member — dibuat SAMA seperti tabel Absensi ══
   (tabel biasa, scroll horizontal di HP, tidak dipecah jadi kartu) */
@media (max-width:640px){
    .tabel-arsip-plain{ min-width:560px; }
    .tabel-arsip-plain .aksi-wrap{ flex-direction:row; justify-content:center; }
}
</style>
</head>
<body>

<?php $this->load->view('templates/sidebar') ?>


<div class="konten">

    <?php if ($this->session->flashdata('sukses')): ?>
    <div class="alert-sukses" id="flashMsg">
        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('sukses') ?>
    </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert-error" id="flashMsg">
        <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
    </div>
    <?php endif; ?>

    <!-- Tab Bar -->
    <div class="tab-bar">
        <button class="tab-btn aktif" id="btnTabDaftar" onclick="gantiTab('daftar')">
            <i class="fas fa-id-card"></i> Daftar Member
            <span class="tab-count" id="countDaftar"><?= count($members) ?></span>
        </button>
        <button class="tab-btn" id="btnTabAbsensi" onclick="gantiTab('absensi')">
            <i class="fas fa-clipboard-check"></i> Absensi Hari Ini
        </button>
        <button class="tab-btn" id="btnTabArsip" onclick="gantiTab('arsip')">
            <i class="fas fa-archive"></i> Arsip Member
            <?php if (count($arsip) > 0): ?>
            <span class="tab-count" id="countArsip"><?= count($arsip) ?></span>
            <?php endif; ?>
        </button>
    </div>

    <!-- TAB DAFTAR MEMBER -->
    <div id="tabDaftar">
        <div class="kartu">
            <div class="kartu-head">
                <h3><i class="fas fa-users"></i> Daftar Member</h3>
                <div class="kartu-head-kanan">
                    <div class="search-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text" class="input-search" id="cariMember"
                            placeholder="Cari nama / kode..." onkeyup="cariData()">
                    </div>
                </div>
            </div>
            <div class="info-halaman">
                <span id="infoData">Menampilkan data member</span>
                <span id="infoHalaman"></span>
            </div>
            <div class="table-responsive">
            <table class="tabel-mobile-card tabel-member-card">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Tgl Daftar</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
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

    <!-- TAB ABSENSI -->
    <div id="tabAbsensi" style="display:none">
        <div class="kartu">
            <div class="kartu-head">
                <h3><i class="fas fa-clipboard-check"></i> Absensi Hari Ini — <?= date('d M Y') ?></h3>
                <span class="badge badge-gold">
                    <i class="fas fa-users"></i> <?= count($absensi_hari_ini) ?> Hadir
                </span>
            </div>
            <div class="info-halaman">
                <span>Daftar kehadiran member hari ini</span>
            </div>
            <div class="table-responsive"><table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Member</th>
                        <th>Jam Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($absensi_hari_ini)): ?>
                    <tr>
                        <td colspan="4" class="kosong">
                            <i class="fas fa-clipboard"></i> Belum ada absensi hari ini
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($absensi_hari_ini as $i => $a): ?>
                    <tr>
                        <td class="no-col"><?= $i + 1 ?></td>
                        <td class="kode-col"><?= $a->kd_member ?></td>
                        <td class="nama-col"><?= $a->nm_member ?></td>
                        <td>
                            <span class="jam-badge">
                                <i class="fas fa-clock"></i>
                                <?= substr($a->jam_masuk, 0, 5) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table></div>
        </div>
    </div>

    <!-- TAB ARSIP MEMBER -->
    <div id="tabArsip" style="display:none">
        <div class="kartu">
            <div class="kartu-head">
                <h3><i class="fas fa-archive"></i> Arsip Member</h3>
                <div class="kartu-head-kanan">
                    <div class="search-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text" class="input-search" id="cariArsip"
                            placeholder="Cari nama / kode..." onkeyup="cariArsipData()">
                    </div>
                </div>
            </div>

            <div class="info-arsip-box">
                <i class="fas fa-info-circle"></i>
                <span>Data diarsipkan <strong>tidak dihapus</strong> — klik <strong>Pulihkan</strong> jika member ingin bergabung kembali.</span>
            </div>

            <div class="table-responsive"><table class="tabel-arsip-plain">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Member</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Tanggal Arsip</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="isiTabelArsip"></tbody>
            </table></div>
            <div class="pagination-wrap">
                <div class="pagination-info" id="paginasiArsipInfo"></div>
                <div class="pagination-tombol" id="paginasiArsipTombol"></div>
            </div>
        </div>
    </div>

<!-- MODAL TAMBAH -->
<div class="overlay" id="overlayTambah" onclick="tutupLuar(event,'overlayTambah')">
    <div class="modal" style="max-width:500px;">
        <button class="modal-tutup" onclick="tutupModal('overlayTambah')">✕</button>
        <div class="modal-judul">Tambah <em>Member Baru</em></div>
        <div class="modal-sub">Daftarkan member baru ke gym</div>
        <div class="modal-garis"></div>
        <form action="<?= base_url('index.php/Member/tambah') ?>" method="POST">
            <div class="grup-row">
                <div class="grup">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nm_member" placeholder="Nama lengkap" required>
                </div>
                <div class="grup">
                    <label>Jenis Kelamin</label>
                    <select name="jns_kelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="grup-row">
                <div class="grup">
                    <label>No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" required>
                </div>
                <div class="grup">
                    <label>Tanggal Daftar</label>
                    <input type="date" name="tgl_daftar" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            <div class="grup">
                <label>Alamat</label>
                <input type="text" name="alamat" placeholder="Alamat tinggal">
            </div>
            <div class="grup">
                <label>Durasi Keanggotaan</label>
                <select name="durasi" required>
                    <option value="1">1 Bulan</option>
                    <option value="2">2 Bulan</option>
                    <option value="3">3 Bulan</option>
                    <option value="6">6 Bulan</option>
                    <option value="12">1 Tahun</option>
                </select>
            </div>
            <button type="submit" class="btn-simpan">DAFTARKAN MEMBER</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="overlay" id="overlayEdit" onclick="tutupLuar(event,'overlayEdit')">
    <div class="modal" style="max-width:500px;">
        <button class="modal-tutup" onclick="tutupModal('overlayEdit')">✕</button>
        <div class="modal-judul">Edit <em>Data Member</em></div>
        <div class="modal-sub">Ubah informasi member</div>
        <div class="modal-garis"></div>
        <form action="<?= base_url('index.php/Member/edit') ?>" method="POST">
            <input type="hidden" name="id_member" id="editId">
            <div class="grup">
                <label>Kode Member</label>
                <input type="text" id="editKode" disabled
                    style="width:100%;padding:10px 14px;border:1.5px solid var(--border);
                    border-radius:8px;font-size:14px;background:var(--bg);color:var(--muted);">
            </div>
            <div class="grup-row">
                <div class="grup">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nm_member" id="editNama" required>
                </div>
                <div class="grup">
                    <label>Jenis Kelamin</label>
                    <select name="jns_kelamin" id="editJK">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="grup">
                <label>No. HP</label>
                <input type="text" name="no_hp" id="editHP">
            </div>
            <div class="grup">
                <label>Alamat</label>
                <input type="text" name="alamat" id="editAlamat">
            </div>
            <button type="submit" class="btn-simpan">SIMPAN PERUBAHAN</button>
        </form>
    </div>
</div>

<!-- MODAL PERPANJANG -->
<div class="overlay" id="overlayPerpanjang" onclick="tutupLuar(event,'overlayPerpanjang')">
    <div class="modal" style="max-width:400px;">
        <button class="modal-tutup" onclick="tutupModal('overlayPerpanjang')">✕</button>
        <div class="modal-judul">Perpanjang <em>Keanggotaan</em></div>
        <div class="modal-sub">Member: <strong id="perpanjangNama"></strong></div>
        <div class="modal-garis"></div>
        <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">
            Jatuh tempo saat ini: <strong id="perpanjangJatuhTempo" style="color:var(--text)"></strong>
        </p>
        <form action="<?= base_url('index.php/Member/perpanjang') ?>" method="POST">
            <input type="hidden" name="id_member" id="perpanjangId">
            <div class="grup">
                <label>Perpanjang Selama</label>
                <select name="durasi" required>
                    <option value="1">1 Bulan</option>
                    <option value="2">2 Bulan</option>
                    <option value="3">3 Bulan</option>
                    <option value="6">6 Bulan</option>
                    <option value="12">1 Tahun</option>
                </select>
            </div>
            <button type="submit" class="btn-simpan">PERPANJANG SEKARANG</button>
        </form>
    </div>
</div>

<!-- MODAL ARSIPKAN -->
<div class="overlay" id="overlayArsip" onclick="tutupLuar(event,'overlayArsip')">
    <div class="modal" style="max-width:400px; text-align:center;">
        <button class="modal-tutup" onclick="tutupModal('overlayArsip')">✕</button>
        <div style="font-size:40px; margin-bottom:12px;">🗑️</div>
        <div class="modal-judul" style="color:#dc2626;">Hapus <em>Member?</em></div>
        <p style="color:var(--muted); font-size:14px; margin:8px 0 6px;">
            Member <strong id="namaArsip"></strong> akan dihapus dari daftar aktif.
        </p>
        <p style="color:var(--muted); font-size:12px; margin:0 0 20px;">
            Data <strong>tidak dihapus permanen</strong> — tersimpan di tab Arsip dan bisa dipulihkan kapan saja jika member ingin bergabung kembali.
        </p>
        <div style="display:flex; gap:10px;">
            <button onclick="tutupModal('overlayArsip')"
                style="flex:1;padding:11px;border:1px solid var(--border);border-radius:8px;
                background:#fff;font-family:'Nunito',sans-serif;font-weight:700;cursor:pointer;">
                Batal
            </button>
            <a id="linkArsip" href="#"
                style="flex:1;padding:11px;background:#dc2626;color:#fff;border-radius:8px;
                font-weight:700;text-align:center;text-decoration:none;font-size:14px;
                display:flex;align-items:center;justify-content:center;gap:6px;">
                <i class="fas fa-trash"></i> Ya, Hapus
            </a>
        </div>
    </div>
</div>

<!-- MODAL PULIHKAN -->
<div class="overlay" id="overlayPulihkan" onclick="tutupLuar(event,'overlayPulihkan')">
    <div class="modal" style="max-width:400px; text-align:center;">
        <button class="modal-tutup" onclick="tutupModal('overlayPulihkan')">✕</button>
        <div style="font-size:40px; margin-bottom:12px;">🔄</div>
        <div class="modal-judul">Pulihkan <em>Member?</em></div>
        <p style="color:var(--muted); font-size:14px; margin:8px 0 20px;">
            Member <strong id="namaPulihkan"></strong> akan dipindahkan kembali ke Daftar Member.
        </p>
        <div style="display:flex; gap:10px;">
            <button onclick="tutupModal('overlayPulihkan')"
                style="flex:1;padding:11px;border:1px solid var(--border);border-radius:8px;
                background:#fff;font-family:'Nunito',sans-serif;font-weight:700;cursor:pointer;">
                Batal
            </button>
            <a id="linkPulihkan" href="#"
                style="flex:1;padding:11px;background:var(--green);color:#fff;border-radius:8px;
                font-weight:700;text-align:center;text-decoration:none;font-size:14px;
                display:flex;align-items:center;justify-content:center;gap:6px;">
                <i class="fas fa-rotate-left"></i> Ya, Pulihkan
            </a>
        </div>
    </div>
</div>

<!-- MODAL RIWAYAT ABSENSI -->
<div class="overlay" id="overlayRiwayat" onclick="tutupLuar(event,'overlayRiwayat')">
    <div class="modal" style="max-width:520px;">
        <button class="modal-tutup" onclick="tutupModal('overlayRiwayat')">✕</button>
        <div class="modal-riwayat-header">
            <div class="kode" id="riwayatKode"></div>
            <div class="nama" id="riwayatNama"></div>
            <div class="sub">Riwayat kehadiran selama masa aktif</div>
        </div>
        <div id="riwayatStat" style="display:flex; gap:12px; margin-bottom:16px; flex-wrap:wrap;"></div>
        <div class="riwayat-scroll" id="riwayatIsi">
            <div class="riwayat-kosong">
                <i class="fas fa-spinner fa-spin"></i> Memuat...
            </div>
        </div>
    </div>
</div>

<!-- MODAL BATAL ABSEN -->
<div class="overlay" id="overlayBatalAbsen" onclick="tutupLuar(event,'overlayBatalAbsen')">
    <div class="modal" style="max-width:380px; text-align:center;">
        <button class="modal-tutup" onclick="tutupModal('overlayBatalAbsen')">✕</button>
        <div style="font-size:40px; margin-bottom:12px;">⚠️</div>
        <div class="modal-judul">Batalkan <em>Absensi?</em></div>
        <p style="color:var(--muted); font-size:14px; margin:8px 0 4px;">
            Member <strong id="namaBatalAbsen"></strong>
        </p>
        <p style="color:var(--muted); font-size:12px; margin:0 0 20px;">
            (<span id="kdBatalAbsen" style="color:var(--gold);font-weight:700;"></span>)
            sudah tercatat hadir hari ini.<br>
            Data absensi hari ini akan <strong style="color:var(--red)">dihapus permanen</strong>.
        </p>
        <div style="display:flex; gap:10px;">
            <button onclick="tutupModal('overlayBatalAbsen')"
                style="flex:1;padding:11px;border:1px solid var(--border);border-radius:8px;
                background:#fff;font-family:'Nunito',sans-serif;font-weight:700;cursor:pointer;">
                Tidak, Kembali
            </button>
            <a id="linkBatalAbsen" href="#"
                style="flex:1;padding:11px;background:var(--red);color:#fff;border-radius:8px;
                font-weight:700;text-align:center;text-decoration:none;font-size:14px;
                display:flex;align-items:center;justify-content:center;gap:6px;">
                <i class="fas fa-times-circle"></i> Ya, Batalkan
            </a>
        </div>
    </div>
</div>

<script>
const semuaMember = <?= json_encode(array_values($members)) ?>;
const sudahAbsen  = <?= json_encode(array_column($absensi_hari_ini, 'kd_member')) ?>;
const BASE_URL    = '<?= base_url('index.php/Member') ?>';
const PER_HAL     = 10;
let halamanAktif  = 1;
let dataFilter    = [...semuaMember];

// Auto-hide flash
const flash = document.getElementById('flashMsg');
if (flash) setTimeout(() => {
    flash.style.transition = 'opacity 0.5s';
    flash.style.opacity = '0';
    setTimeout(() => flash.remove(), 500);
}, 3000);

function formatTgl(tgl) {
    if (!tgl) return '-';
    const [y, m, d] = tgl.split('-');
    const bln = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
    return d + ' ' + bln[parseInt(m)] + ' ' + y;
}

function renderTabel() {
    const mulai    = (halamanAktif - 1) * PER_HAL;
    const selesai  = mulai + PER_HAL;
    const halIni   = dataFilter.slice(mulai, selesai);
    const total    = dataFilter.length;
    const totalHal = Math.ceil(total / PER_HAL);
    const tbody    = document.getElementById('isiTabel');

    if (halIni.length === 0) {
        tbody.innerHTML = `<tr><td colspan="9" class="kosong">
            <i class="fas fa-users"></i>
            ${semuaMember.length === 0 ? 'Belum ada data member.' : 'Tidak ditemukan.'}
        </td></tr>`;
    } else {
        tbody.innerHTML = halIni.map(m => {
            const badge = m.status === 'aktif'
                ? `<span class="badge-aktif"><i class="fas fa-circle" style="font-size:7px"></i> Aktif</span>`
                : `<span class="badge-nonaktif"><i class="fas fa-circle" style="font-size:7px"></i> Nonaktif</span>`;

            const nama   = m.nm_member.replace(/'/g, "\\'");
            const alamat = (m.alamat||'').replace(/'/g, "\\'");
            const jt     = m.jatuh_tempo || '';

            let btnAbsen = '';
            if (m.status !== 'aktif') {
                btnAbsen = `<button class="btn-ikon btn-ikon-absen" disabled title="Member tidak aktif">
                    <i class="fas fa-times"></i></button>`;
            } else if (sudahAbsen.includes(m.kd_member)) {
                btnAbsen = `<button class="btn-ikon btn-ikon-batal-absen"
                    title="Klik untuk BATALKAN absensi hari ini"
                    onclick="konfirmasiBatalAbsen('${m.kd_member}', '${nama}')">
                    <i class="fas fa-fingerprint"></i>
                </button>`;
            } else {
                btnAbsen = `<a href="${BASE_URL}/absen_get/${m.kd_member}"
                    class="btn-ikon btn-ikon-absen" title="Catat absensi">
                    <i class="fas fa-fingerprint"></i></a>`;
            }

            // Tombol arsipkan: hanya aktif saat nonaktif
            const btnArsip = m.status === 'aktif'
                ? `<button class="btn-ikon" title="Tidak bisa diarsipkan — member masih aktif" disabled
                    style="background:#f3f4f6;color:#d1d5db;border-color:#e5e7eb;cursor:not-allowed;">
                    <i class="fas fa-trash"></i></button>`
                : `<button class="btn-ikon btn-ikon-arsip" title="Arsipkan member (data tidak dihapus)"
                    onclick="konfirmasiArsip(${m.id_member}, '${nama}')">
                    <i class="fas fa-trash"></i></button>`;

            return `<tr>
                <td class="kode-col">${m.kd_member}</td>
                <td class="nama-col">${m.nm_member}</td>
                <td>${m.jns_kelamin}</td>
                <td>${m.no_hp || '-'}</td>
                <td class="alamat-col">${m.alamat || '-'}</td>
                <td>${formatTgl(m.tgl_daftar)}</td>
                <td>${formatTgl(m.jatuh_tempo)}</td>
                <td>${badge}</td>
                <td>
            <div class="aksi-wrap">
                <button class="btn-ikon btn-ikon-edit" title="Edit"
                    onclick="bukaEdit(${m.id_member},'${m.kd_member}','${nama}','${m.jns_kelamin}','${m.no_hp||''}','${alamat}')">
                    <i class="fas fa-edit"></i>
                </button>
                ${btnArsip}
                ${btnAbsen}
                <button class="btn-ikon btn-ikon-riwayat" title="Riwayat Absensi"
                    onclick="bukaRiwayat('${m.kd_member}','${nama}')">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            </div>
                </td>
            </tr>`;
        }).join('');
    }

    document.getElementById('infoData').textContent = total > 0
        ? `Menampilkan ${mulai+1}–${Math.min(selesai,total)} dari ${total} member`
        : 'Tidak ada data';
    document.getElementById('infoHalaman').textContent =
        totalHal > 1 ? `Halaman ${halamanAktif} dari ${totalHal}` : '';

    renderPaginasi(totalHal);
}

function renderPaginasi(totalHal) {
    const info   = document.getElementById('paginasiInfo');
    const tombol = document.getElementById('paginasiTombol');
    const aktif    = dataFilter.filter(m => m.status === 'aktif').length;
    const nonaktif = dataFilter.filter(m => m.status !== 'aktif').length;
    info.innerHTML = `Total <strong>${dataFilter.length}</strong> ·
        <span style="color:var(--green)">● ${aktif} aktif</span> ·
        <span style="color:var(--red)">● ${nonaktif} nonaktif</span>`;
    if (totalHal <= 1) { tombol.innerHTML = ''; return; }
    let html = `<button class="btn-page-nav" onclick="gantiHal(${halamanAktif-1})"
        ${halamanAktif===1?'disabled':''}><i class="fas fa-chevron-left"></i> Prev</button>`;
    for (let i = 1; i <= totalHal; i++)
        html += `<button class="btn-page ${i===halamanAktif?'aktif':''}" onclick="gantiHal(${i})">${i}</button>`;
    html += `<button class="btn-page-nav" onclick="gantiHal(${halamanAktif+1})"
        ${halamanAktif===totalHal?'disabled':''}>Next <i class="fas fa-chevron-right"></i></button>`;
    tombol.innerHTML = html;
}

function gantiHal(hal) {
    const total = Math.ceil(dataFilter.length / PER_HAL);
    if (hal < 1 || hal > total) return;
    halamanAktif = hal; renderTabel();
}

function cariData() {
    const kata = document.getElementById('cariMember').value.toLowerCase();
    dataFilter = semuaMember.filter(m =>
        m.nm_member.toLowerCase().includes(kata) ||
        m.kd_member.toLowerCase().includes(kata) ||
        (m.no_hp && m.no_hp.toString().includes(kata))
    );
    halamanAktif = 1; renderTabel();
}

function gantiTab(tab) {
    document.getElementById('tabDaftar').style.display  = tab==='daftar'  ? 'block' : 'none';
    document.getElementById('tabAbsensi').style.display = tab==='absensi' ? 'block' : 'none';
    document.getElementById('tabArsip').style.display   = tab==='arsip'   ? 'block' : 'none';
    document.getElementById('btnTabDaftar').classList.toggle('aktif',  tab==='daftar');
    document.getElementById('btnTabAbsensi').classList.toggle('aktif', tab==='absensi');
    document.getElementById('btnTabArsip').classList.toggle('aktif',   tab==='arsip');
}

function bukaModal(id) { document.getElementById(id).classList.add('tampil'); }
function tutupModal(id) { document.getElementById(id).classList.remove('tampil'); }
function tutupLuar(e,id) { if(e.target===document.getElementById(id)) tutupModal(id); }

function bukaEdit(id, kode, nama, jk, hp, alamat) {
    document.getElementById('editId').value     = id;
    document.getElementById('editKode').value   = kode;
    document.getElementById('editNama').value   = nama;
    document.getElementById('editJK').value     = jk;
    document.getElementById('editHP').value     = hp;
    document.getElementById('editAlamat').value = alamat;
    bukaModal('overlayEdit');
}

function bukaPerpanjang(id, nama, jatuhTempo) {
    document.getElementById('perpanjangId').value = id;
    document.getElementById('perpanjangNama').textContent = nama;
    document.getElementById('perpanjangJatuhTempo').textContent = jatuhTempo || '-';
    bukaModal('overlayPerpanjang');
}

function konfirmasiArsip(id, nama) {
    document.getElementById('namaArsip').textContent = nama;
    document.getElementById('linkArsip').href = BASE_URL + '/arsipkan/' + id;
    bukaModal('overlayArsip');
}

function konfirmasiPulihkan(id, nama) {
    document.getElementById('namaPulihkan').textContent = nama;
    document.getElementById('linkPulihkan').href = BASE_URL + '/pulihkan/' + id;
    bukaModal('overlayPulihkan');
}

function bukaRiwayat(kd, nama) {
    document.getElementById('riwayatKode').textContent = kd;
    document.getElementById('riwayatNama').textContent = nama;
    document.getElementById('riwayatStat').innerHTML   = '';
    document.getElementById('riwayatIsi').innerHTML    =
        `<div class="riwayat-kosong"><i class="fas fa-spinner fa-spin"></i> Memuat...</div>`;
    bukaModal('overlayRiwayat');

    fetch(`${BASE_URL}/riwayat_absensi/${kd}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        const total  = data.length;
        const bulanS = total > 0 ? data[data.length-1].tgl_masuk.slice(0,7) : '-';
        const bulanE = total > 0 ? data[0].tgl_masuk.slice(0,7) : '-';

        document.getElementById('riwayatStat').innerHTML = `
            <div class="stat-box">
                <div class="angka">${total}</div>
                <div class="ket">Total Kehadiran</div>
            </div>
            <div class="stat-box">
                <div class="angka" style="font-size:14px;margin-top:4px;">${bulanS}</div>
                <div class="ket">Pertama Hadir</div>
            </div>
            <div class="stat-box">
                <div class="angka" style="font-size:14px;margin-top:4px;">${bulanE}</div>
                <div class="ket">Terakhir Hadir</div>
            </div>`;

        if (!total) {
            document.getElementById('riwayatIsi').innerHTML =
                `<div class="riwayat-kosong">
                    <i class="fas fa-calendar-times"></i>
                    Belum ada riwayat absensi
                </div>`;
            return;
        }

        const namaHari = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
        const namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni',
                           'Juli','Agustus','September','Oktober','November','Desember'];

        const perBulan = {};
        data.forEach(a => {
            const bulan = a.tgl_masuk.slice(0, 7);
            if (!perBulan[bulan]) perBulan[bulan] = [];
            perBulan[bulan].push(a);
        });

        let html = '';
        Object.keys(perBulan).sort((a,b) => b.localeCompare(a)).forEach(bulan => {
            const [y, m] = bulan.split('-');
            html += `<div class="riwayat-bulan-label">
                <i class="fas fa-calendar-alt"></i>
                ${namaBulan[parseInt(m)]} ${y}
                <span style="margin-left:auto;background:var(--gold-dim);color:var(--gold);
                    padding:2px 8px;border-radius:4px;font-size:10px;">
                    ${perBulan[bulan].length}x hadir
                </span>
            </div>`;

            perBulan[bulan].forEach(a => {
                const dateObj = new Date(a.tgl_masuk);
                const hari    = namaHari[dateObj.getDay()];
                const tgl     = a.tgl_masuk.split('-')[2];
                const jam     = a.jam_masuk.slice(0, 5);

                html += `<div class="riwayat-item">
                    <div class="riwayat-tanggal-kotak">
                        <div class="tgl-angka">${tgl}</div>
                        <div class="tgl-hari">${hari}</div>
                    </div>
                    <div class="riwayat-info">
                        <div class="tgl-lengkap">${hari}, ${tgl} ${namaBulan[parseInt(m)]} ${y}</div>
                        <span class="riwayat-jam-badge">
                            <i class="fas fa-clock"></i> Masuk ${jam} WIB
                        </span>
                    </div>
                </div>`;
            });
        });

        document.getElementById('riwayatIsi').innerHTML = html;
    })
    .catch(() => {
        document.getElementById('riwayatIsi').innerHTML =
            `<div class="riwayat-kosong">
                <i class="fas fa-exclamation-circle"></i> Gagal memuat data
            </div>`;
    });
}

function konfirmasiBatalAbsen(kd, nama) {
    document.getElementById('namaBatalAbsen').textContent = nama;
    document.getElementById('kdBatalAbsen').textContent   = kd;
    document.getElementById('linkBatalAbsen').href = BASE_URL + '/batal_absen/' + kd;
    bukaModal('overlayBatalAbsen');
}

document.addEventListener('keydown', e => {
    if (e.key==='Escape') ['overlayEdit','overlayArsip','overlayPulihkan','overlayRiwayat',
        'overlayPerpanjang','overlayTambah','overlayBatalAbsen'].forEach(tutupModal);
});

renderTabel();

// ─── Arsip: data, search, render ──────────────────────────────────────────
const semuaArsip    = <?= json_encode(array_values($arsip)) ?>;
const PER_HAL_ARSIP = 10;
let halamanArsip    = 1;
let dataArsipFilter = [...semuaArsip];

function formatTglArsip(dt) {
    if (!dt) return '-';
    const d = new Date(dt);
    const bln = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
    return d.getDate() + ' ' + bln[d.getMonth()] + ' ' + d.getFullYear();
}

function renderTabelArsip() {
    const mulai    = (halamanArsip - 1) * PER_HAL_ARSIP;
    const selesai  = mulai + PER_HAL_ARSIP;
    const halIni   = dataArsipFilter.slice(mulai, selesai);
    const total    = dataArsipFilter.length;
    const totalHal = Math.ceil(total / PER_HAL_ARSIP);
    const tbody    = document.getElementById('isiTabelArsip');

    if (halIni.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="kosong">
            <i class="fas fa-archive"></i>
            ${semuaArsip.length === 0 ? 'Belum ada member yang diarsipkan.' : 'Tidak ditemukan.'}
        </td></tr>`;
    } else {
        tbody.innerHTML = halIni.map((a, i) => {
            const nama = a.nm_member.replace(/'/g, "\\'");
            return `<tr>
                <td class="no-col">${mulai + i + 1}</td>
                <td class="kode-col">${a.kd_member}</td>
                <td class="nama-col">${a.nm_member}</td>
                <td>${a.jns_kelamin}</td>
                <td>${a.no_hp || '-'}</td>
                <td>
                    <span class="arsip-date-badge">
                        <i class="fas fa-box-archive"></i>
                        ${formatTglArsip(a.deleted_at)}
                    </span>
                </td>
                <td>
                    <div class="aksi-wrap">
                        <button class="btn-ikon btn-ikon-pulih" title="Pulihkan ke daftar member"
                            onclick="konfirmasiPulihkan(${a.id_member}, '${nama}')">
                            <i class="fas fa-rotate-left"></i>
                        </button>
                    </div>
                </td>
            </tr>`;
        }).join('');
    }

    const info = document.getElementById('paginasiArsipInfo');
    info.innerHTML = total > 0
        ? `Total <strong>${total}</strong> data diarsipkan`
        : 'Tidak ada data';

    const tombol = document.getElementById('paginasiArsipTombol');
    if (totalHal <= 1) { tombol.innerHTML = ''; return; }
    let html = `<button class="btn-page-nav" onclick="gantiHalArsip(${halamanArsip-1})"
        ${halamanArsip===1?'disabled':''}><i class="fas fa-chevron-left"></i> Prev</button>`;
    for (let i = 1; i <= totalHal; i++)
        html += `<button class="btn-page ${i===halamanArsip?'aktif':''}" onclick="gantiHalArsip(${i})">${i}</button>`;
    html += `<button class="btn-page-nav" onclick="gantiHalArsip(${halamanArsip+1})"
        ${halamanArsip===totalHal?'disabled':''}>Next <i class="fas fa-chevron-right"></i></button>`;
    tombol.innerHTML = html;
}

function gantiHalArsip(hal) {
    const total = Math.ceil(dataArsipFilter.length / PER_HAL_ARSIP);
    if (hal < 1 || hal > total) return;
    halamanArsip = hal; renderTabelArsip();
}

function cariArsipData() {
    const kata = document.getElementById('cariArsip').value.toLowerCase();
    dataArsipFilter = semuaArsip.filter(a =>
        a.nm_member.toLowerCase().includes(kata) ||
        a.kd_member.toLowerCase().includes(kata) ||
        (a.no_hp && a.no_hp.toString().includes(kata))
    );
    halamanArsip = 1; renderTabelArsip();
}

renderTabelArsip();
</script>

<?php $this->load->view('templates/scripts') ?>
</body>
</html>