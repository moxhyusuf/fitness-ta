<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Transaksi — Nazriell.A Fitness</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/main.css') . '?v=' . time() ?>">
<style>
/* ── Flash alert ── */
.alert-sukses, .alert-error {
    display:flex; align-items:center; gap:10px;
    padding:12px 16px; border-radius:10px;
    font-weight:600; font-size:14px; margin-bottom:16px;
    animation: fadeInDown .35s ease, fadeOut .5s ease 3.5s forwards;
}
.alert-sukses { background:#e8f5e9; color:#2e7d32; border:1px solid #a5d6a7; }
.alert-error  { background:#fdecea; color:#c62828; border:1px solid #ef9a9a; }
@keyframes fadeInDown {
    from { opacity:0; transform:translateY(-10px); }
    to   { opacity:1; transform:translateY(0); }
}
@keyframes fadeOut {
    from { opacity:1; max-height:80px; margin-bottom:16px; padding:12px 16px; }
    to   { opacity:0; max-height:0; margin-bottom:0; padding:0; overflow:hidden; }
}

/* ── Filter bar ── */
.filter-bar {
    display:flex; align-items:flex-end; gap:12px; flex-wrap:wrap;
    margin-bottom:0;
}
.filter-grup { display:flex; flex-direction:column; gap:4px; }
.filter-grup label { font-size:12px; font-weight:700; color:var(--muted); }
.filter-input {
    padding:9px 12px; border-radius:8px;
    border:1px solid var(--border); font-family:'Nunito',sans-serif;
    font-size:13px; background:var(--bg); color:var(--text);
}
.filter-input:focus { outline:none; border-color:var(--gold); }
.btn-filter {
    padding:9px 18px; background:var(--gold); color:#fff;
    border:none; border-radius:8px; font-family:'Nunito',sans-serif;
    font-weight:700; font-size:13px; cursor:pointer;
    transition:filter .2s;
}
.btn-filter:hover { filter:brightness(1.1); }

/* ── Summary cards ── */
.summary-cards {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap:14px;
    margin-bottom:20px;
}
.sum-card {
    background:var(--bg); border:1px solid var(--border);
    border-radius:12px; padding:16px 18px;
}
.sum-card .sum-label { font-size:12px; color:var(--muted); font-weight:600; }
.sum-card .sum-val   { font-size:22px; font-weight:900; color:var(--text); margin-top:4px; }
.sum-card .sum-val.gold { color:var(--gold); }

/* ── Tabel ── */
.kd-trx { font-family:'Courier New',monospace; font-size:12px; color:var(--muted); }
.badge-member {
    background:var(--gold-dim); color:var(--gold);
    border-radius:20px; padding:2px 10px;
    font-size:11px; font-weight:800;
}
.badge-umum {
    background:#f5f5f5; color:var(--muted);
    border-radius:20px; padding:2px 10px;
    font-size:11px; font-weight:700;
}
.total-col { font-weight:900; color:var(--text); }

/* ── Modal detail ── */
.detail-table { width:100%; border-collapse:collapse; font-size:13px; margin-top:12px; }
.detail-table th {
    background:var(--bg2); padding:8px 10px;
    text-align:left; font-size:11px; font-weight:800;
    color:var(--muted); text-transform:uppercase; border-bottom:1px solid var(--border);
}
.detail-table td { padding:9px 10px; border-bottom:1px solid var(--border); }
.detail-table tr:last-child td { border-bottom:none; }
.detail-total-row td { font-weight:900; background:var(--bg2); color:var(--gold); }

.info-trx { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:4px; }
.info-trx-item { font-size:13px; }
.info-trx-item span:first-child { color:var(--muted); font-weight:600; display:block; font-size:11px; }
.info-trx-item span:last-child  { font-weight:800; color:var(--text); }
</style>
</head>
<body>

<?php $this->load->view('templates/sidebar') ?>


<div class="konten">

    <?php if ($this->session->flashdata('sukses')): ?>
    <div class="alert-sukses" id="alertSukses">
        <i class="fas fa-check-circle"></i>
        <?= htmlspecialchars($this->session->flashdata('sukses')) ?>
    </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert-error" id="alertError">
        <i class="fas fa-exclamation-circle"></i>
        <?= htmlspecialchars($this->session->flashdata('error')) ?>
    </div>
    <?php endif; ?>

    <!-- ── Filter tanggal ── -->
    <div class="kartu" style="margin-bottom:20px;">
        <form method="GET" action="<?= base_url('index.php/Transaksi/riwayat') ?>">
            <div class="filter-bar">
                <div class="filter-grup">
                    <label><i class="fas fa-calendar-alt"></i> Dari Tanggal</label>
                    <input type="date" name="dari" class="filter-input"
                        value="<?= htmlspecialchars($dari) ?>">
                </div>
                <div class="filter-grup">
                    <label><i class="fas fa-calendar-alt"></i> Sampai Tanggal</label>
                    <input type="date" name="sampai" class="filter-input"
                        value="<?= htmlspecialchars($sampai) ?>">
                </div>
                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="<?= base_url('index.php/Transaksi/riwayat') ?>"
                   class="btn-filter" style="background:var(--bg);color:var(--muted);
                   border:1px solid var(--border);text-decoration:none;">
                    <i class="fas fa-undo"></i> Reset
                </a>
                <a href="<?= base_url('index.php/Transaksi') ?>"
                   class="btn-filter" style="margin-left:auto;text-decoration:none;">
                    <i class="fas fa-cash-register"></i> Kasir
                </a>
            </div>
        </form>
    </div>

    <?php
        $total_trx  = count($transaksi);
        $total_omzet = array_sum(array_column($transaksi, 'total'));
        $total_member_trx = count(array_filter($transaksi, function($t){ return $t->kd_member !== '-'; }));
    ?>

    <!-- ── Summary cards ── -->
    <div class="summary-cards">
        <div class="sum-card">
            <div class="sum-label"><i class="fas fa-receipt"></i> Total Transaksi</div>
            <div class="sum-val"><?= $total_trx ?></div>
        </div>
        <div class="sum-card">
            <div class="sum-label"><i class="fas fa-money-bill-wave"></i> Total Omzet</div>
            <div class="sum-val gold">Rp <?= number_format($total_omzet, 0, ',', '.') ?></div>
        </div>
        <div class="sum-card">
            <div class="sum-label"><i class="fas fa-users"></i> Transaksi Member</div>
            <div class="sum-val"><?= $total_member_trx ?></div>
        </div>
        <div class="sum-card">
            <div class="sum-label"><i class="fas fa-chart-line"></i> Rata-rata / Transaksi</div>
            <div class="sum-val gold">
                Rp <?= $total_trx > 0 ? number_format($total_omzet / $total_trx, 0, ',', '.') : '0' ?>
            </div>
        </div>
    </div>

    <!-- ── Tabel riwayat ── -->
    <div class="kartu">
        <div class="kartu-head">
            <h3><i class="fas fa-history"></i> Riwayat Transaksi</h3>
            <div class="kartu-head-kanan">
                <div class="search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" class="input-search" id="cariTrx"
                        placeholder="Cari kode / member..." onkeyup="cariData()">
                </div>
            </div>
        </div>

        <div class="info-halaman">
            <span id="infoData">Menampilkan data transaksi</span>
            <span id="infoHalaman"></span>
        </div>

        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Member</th>
                    <th>Kasir</th>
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

<!-- ── Modal Detail Transaksi ── -->
<div class="overlay" id="overlayDetail" onclick="tutupLuar(event,'overlayDetail')">
    <div class="modal" style="max-width:560px;">
        <button class="modal-tutup" onclick="tutupModal('overlayDetail')">✕</button>
        <div class="modal-judul">Detail <em>Transaksi</em></div>
        <div class="modal-sub" id="detailKode">—</div>
        <div class="modal-garis"></div>
        <div class="info-trx" id="detailInfo"></div>
        <div class="table-responsive"><table class="detail-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align:center;">Qty</th>
                    <th style="text-align:right;">Harga</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody id="detailTbody"></tbody>
        </table></div>
        <div style="margin-top:14px;display:flex;gap:10px;justify-content:flex-end;">
            <a id="btnCetakStruk" href="#" target="_blank"
               style="padding:9px 18px;background:var(--gold);color:#fff;border-radius:8px;
               font-weight:700;font-size:13px;text-decoration:none;">
                <i class="fas fa-print"></i> Cetak Struk
            </a>
        </div>
    </div>
</div>

<!-- ── Modal Konfirmasi Hapus ── -->
<div class="overlay" id="overlayHapus" onclick="tutupLuar(event,'overlayHapus')">
    <div class="modal" style="max-width:380px;text-align:center;">
        <button class="modal-tutup" onclick="tutupModal('overlayHapus')">✕</button>
        <div style="font-size:40px;margin-bottom:12px;">🗑️</div>
        <div class="modal-judul">Hapus <em>Transaksi?</em></div>
        <p style="color:var(--muted);font-size:14px;margin:8px 0 20px;">
            Transaksi <strong id="namaHapus"></strong> akan dihapus permanen.
        </p>
        <div style="display:flex;gap:10px;">
            <button onclick="tutupModal('overlayHapus')"
                style="flex:1;padding:11px;border:1px solid var(--border);border-radius:8px;
                background:#fff;font-family:'Nunito',sans-serif;font-weight:700;cursor:pointer;">
                Batal
            </button>
            <a id="linkHapus" href="#"
                style="flex:1;padding:11px;background:var(--red);color:#fff;border-radius:8px;
                font-weight:700;text-align:center;text-decoration:none;font-size:14px;
                display:flex;align-items:center;justify-content:center;">
                Ya, Hapus
            </a>
        </div>
    </div>
</div>

<script>
var semuaTrx   = <?= json_encode(array_values($transaksi)) ?>;
var BASE_URL   = '<?= base_url('index.php/Transaksi') ?>';
var LEVEL      = '<?= $level ?>';
var PER_HAL    = 15;
var halamanAktif = 1;
var dataFilter   = semuaTrx.slice();

/* ── Auto hide alert ── */
(function () {
    ['alertSukses','alertError'].forEach(function(id){
        var el = document.getElementById(id);
        if (!el) return;
        setTimeout(function(){ if(el.parentNode) el.parentNode.removeChild(el); }, 4000);
    });
})();

function formatRp(n) { return 'Rp ' + parseInt(n).toLocaleString('id-ID'); }

function labelTipe(t) {
    var m = {
        'penjualan': 'Produk', 'layanan_harian': 'Kartu Harian',
        'member_baru': 'Member Baru', 'perpanjang': 'Perpanjang',
        'gabungan': 'Gabungan (Produk & Layanan)'
    };
    return m[t] || (t || '-');
}

function formatTgl(tgl) {
    var d = new Date(tgl);
    var bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    return d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
}

/* ── Render tabel ── */
function renderTabel() {
    var mulai    = (halamanAktif - 1) * PER_HAL;
    var selesai  = mulai + PER_HAL;
    var halIni   = dataFilter.slice(mulai, selesai);
    var total    = dataFilter.length;
    var totalHal = Math.ceil(total / PER_HAL) || 1;
    var tbody    = document.getElementById('isiTabel');

    if (halIni.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="kosong">' +
            '<i class="fas fa-receipt"></i> ' +
            (semuaTrx.length === 0 ? 'Belum ada transaksi pada periode ini.' : 'Transaksi tidak ditemukan.') +
            '</td></tr>';
    } else {
        tbody.innerHTML = halIni.map(function(t, i) {
            var kdEsc = (t.kd_transaksi||'').replace(/'/g,"\\'");
            var memberBadge = (t.kd_member && t.kd_member !== '-')
                ? '<span class="badge-member"><i class="fas fa-id-card"></i> '+t.kd_member+'</span>'
                : '<span class="badge-umum">Umum</span>';
            var hapusBtn = (LEVEL === 'owner')
                ? '<button class="btn-hapus" onclick="konfirmasiHapus('+t.id_transaksi+',\''+kdEsc+'\')">' +
                  '<i class="fas fa-trash"></i> Hapus</button>'
                : '';
            return '<tr>' +
                '<td class="no-col">' + (mulai+i+1) + '</td>' +
                '<td><span class="kd-trx">' + (t.kd_transaksi||'-') + '</span></td>' +
                '<td>' + formatTgl(t.tgl_transaksi) + '</td>' +
                '<td>' + memberBadge + '</td>' +
                '<td>' + (t.username||'-') + '</td>' +
                '<td class="total-col">' + formatRp(t.total) + '</td>' +
                '<td>' +
                    '<button class="btn-edit" onclick="lihatDetail('+t.id_transaksi+')">' +
                    '<i class="fas fa-eye"></i> Detail</button> ' +
                    hapusBtn +
                '</td>' +
            '</tr>';
        }).join('');
    }

    document.getElementById('infoData').textContent = total > 0
        ? 'Menampilkan '+(mulai+1)+'–'+Math.min(selesai,total)+' dari '+total+' transaksi'
        : 'Tidak ada data';
    document.getElementById('infoHalaman').textContent = totalHal > 1
        ? 'Halaman '+halamanAktif+' dari '+totalHal : '';

    renderPaginasi(totalHal);
}

function renderPaginasi(totalHal) {
    var info   = document.getElementById('paginasiInfo');
    var tombol = document.getElementById('paginasiTombol');
    info.textContent = 'Total ' + dataFilter.length + ' transaksi';
    if (totalHal <= 1) { tombol.innerHTML = ''; return; }
    var html = '<button class="btn-page-nav" onclick="gantHalaman('+(halamanAktif-1)+')"'+
        (halamanAktif===1?' disabled':'')+'><i class="fas fa-chevron-left"></i> Prev</button>';
    for (var i=1; i<=totalHal; i++) {
        html += '<button class="btn-page'+(i===halamanAktif?' aktif':'')+'" onclick="gantHalaman('+i+')">'+i+'</button>';
    }
    html += '<button class="btn-page-nav" onclick="gantHalaman('+(halamanAktif+1)+')"'+
        (halamanAktif===totalHal?' disabled':'')+'>Next <i class="fas fa-chevron-right"></i></button>';
    tombol.innerHTML = html;
}

function gantHalaman(hal) {
    var total = Math.ceil(dataFilter.length / PER_HAL) || 1;
    if (hal < 1 || hal > total) return;
    halamanAktif = hal;
    renderTabel();
}

function cariData() {
    var kata = document.getElementById('cariTrx').value.toLowerCase();
    dataFilter = semuaTrx.filter(function(t){
        return (t.kd_transaksi||'').toLowerCase().indexOf(kata) !== -1 ||
               (t.kd_member||'').toLowerCase().indexOf(kata) !== -1 ||
               (t.username||'').toLowerCase().indexOf(kata) !== -1;
    });
    halamanAktif = 1;
    renderTabel();
}

/* ── Lihat detail via AJAX ── */
function lihatDetail(id) {
    fetch(BASE_URL + '/detail/' + id)
        .then(function(r){ return r.json(); })
        .then(function(data) {
            var h = data.header;
            document.getElementById('detailKode').textContent = h.kd_transaksi || '-';
            document.getElementById('btnCetakStruk').href = BASE_URL + '/struk/' + id;

            document.getElementById('detailInfo').innerHTML =
                '<div class="info-trx-item"><span>Tanggal</span><span>' + formatTgl(h.tgl_transaksi) + '</span></div>' +
                '<div class="info-trx-item"><span>Kasir</span><span>' + (h.username||'-') + '</span></div>' +
                '<div class="info-trx-item"><span>Member</span><span>' + (h.kd_member !== '-' ? h.kd_member : 'Umum') + '</span></div>' +
                '<div class="info-trx-item"><span>Tipe</span><span>' + labelTipe(h.tipe_transaksi) + '</span></div>';

            var rows = '';
            var grandTotal = 0;
            data.detail.forEach(function(d){
                grandTotal += parseInt(d.total);
                rows += '<tr>' +
                    '<td>' + d.nm_item + '</td>' +
                    '<td style="text-align:center;">' + d.jumlah + '</td>' +
                    '<td style="text-align:right;">' + formatRp(d.harga_satuan) + '</td>' +
                    '<td style="text-align:right;">' + formatRp(d.total) + '</td>' +
                '</tr>';
            });
            rows += '<tr class="detail-total-row">' +
                '<td colspan="3">TOTAL</td>' +
                '<td style="text-align:right;">' + formatRp(grandTotal) + '</td>' +
            '</tr>';
            document.getElementById('detailTbody').innerHTML = rows;
            bukaModal('overlayDetail');
        })
        .catch(function(){ alert('Gagal memuat detail transaksi.'); });
}

function konfirmasiHapus(id, kd) {
    document.getElementById('namaHapus').textContent = kd;
    document.getElementById('linkHapus').href = BASE_URL + '/hapus/' + id;
    bukaModal('overlayHapus');
}

function bukaModal(id) { document.getElementById(id).classList.add('tampil'); }
function tutupModal(id) { document.getElementById(id).classList.remove('tampil'); }
function tutupLuar(e,id) { if (e.target===document.getElementById(id)) tutupModal(id); }

document.addEventListener('keydown', function(e){
    if (e.key==='Escape') ['overlayDetail','overlayHapus'].forEach(tutupModal);
});

renderTabel();
</script>

<?php $this->load->view('templates/scripts') ?>
</body>
</html>