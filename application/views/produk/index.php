<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Master Produk & Layanan — Nazriell.A Fitness</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/main.css') . '?v=' . time() ?>">
<style>
.harga-col { font-weight:800; color:var(--text); }
.nama-col  { text-align:left; }
.foto-produk {
    width:44px; height:44px; object-fit:cover;
    border-radius:8px; border:1px solid var(--border); background:#f0f0f0;
}
.foto-upload-wrap {
    border:2px dashed var(--border); border-radius:10px;
    padding:16px; cursor:pointer; transition:all 0.2s;
    background:var(--bg); text-align:center;
}
.foto-upload-wrap:hover { border-color:var(--gold); background:var(--gold-dim); }
.kode-item { font-family:monospace; font-weight:800; font-size:13px; color:var(--gold); white-space:nowrap; }
.aksi-wrap { display:flex; align-items:center; justify-content:center; gap:6px; flex-wrap:nowrap; }
.aksi-wrap .btn-edit, .aksi-wrap .btn-hapus { margin-right:0; white-space:nowrap; }
.tab-filter { display:flex; gap:8px; margin-bottom:16px; padding:0 22px; margin-top:16px; }
.tab-btn {
    padding:9px 22px; border-radius:8px;
    border:2px solid var(--border);
    cursor:pointer; font-size:13px; font-weight:700;
    font-family:'Nunito',sans-serif;
    background:var(--card,#fff); color:var(--muted);
    transition:all 0.2s;
    display:flex; align-items:center; gap:7px;
    box-shadow:0 1px 3px rgba(0,0,0,0.06);
}
.tab-btn:hover:not(.aktif) {
    border-color:var(--gold-border,rgba(201,168,76,0.4));
    color:var(--gold,#C9A84C);
    background:#fffdf5;
    transform:translateY(-1px);
    box-shadow:0 4px 10px rgba(201,168,76,0.15);
}
.tab-btn.aktif {
    background:var(--dark,#1a1200);
    color:var(--gold,#C9A84C);
    border-color:var(--gold-border,rgba(201,168,76,0.4));
    box-shadow:0 4px 12px rgba(201,168,76,0.2);
    transform:translateY(-1px);
}
.tab-btn i { font-size:14px; }
.satuan-wrap { transition: all 0.2s; }
.alert-sukses, .alert-error {
    display:flex; align-items:center; gap:10px;
    padding:12px 16px; border-radius:10px;
    font-weight:600; font-size:14px; margin-bottom:16px;
    animation: fadeInDown 0.35s ease, fadeOut 0.5s ease 3s forwards;
}
.alert-sukses { background:#e8f5e9; color:#2e7d32; border:1px solid #a5d6a7; }
.alert-error  { background:#fdecea; color:#c62828; border:1px solid #ef9a9a; }
@keyframes fadeInDown { from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)} }
@keyframes fadeOut { from{opacity:1;max-height:80px;margin-bottom:16px;padding:12px 16px} to{opacity:0;max-height:0;margin-bottom:0;padding:0 16px;overflow:hidden} }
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

    <?php if ($this->session->flashdata('error_foto')): ?>
    <div class="alert-error" id="alertError">
        <i class="fas fa-exclamation-circle"></i>
        Gagal upload foto: <?= htmlspecialchars($this->session->flashdata('error_foto')) ?>
    </div>
    <?php endif; ?>

    <div class="kartu">
        <div class="kartu-head">
            <h3><i class="fas fa-list"></i> Daftar Produk & Layanan</h3>
            <div class="kartu-head-kanan">
                <div class="search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" class="input-search" id="cariProduk"
                        placeholder="Cari nama / kode..." onkeyup="cariData()">
                </div>
                <button class="btn-tambah" onclick="bukaModal('overlayTambah')">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
        </div>

        <!-- Tab filter: Layanan kiri, Produk kanan, tidak ada Semua -->
        <div class="tab-filter">
            <button class="tab-btn aktif" data-filter="layanan" onclick="filterTab(this)">
                <i class="fas fa-id-card"></i> Layanan
            </button>
            <button class="tab-btn" data-filter="produk" onclick="filterTab(this)">
                <i class="fas fa-box-open"></i> Produk
            </button>
        </div>

        <div class="info-halaman">
            <span id="infoData">Menampilkan data</span>
            <span id="infoHalaman"></span>
        </div>

        <div class="table-responsive">
        <table>
            <thead>
                <tr id="headerTabel">
                    <!-- diisi JS sesuai tab aktif -->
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

<!-- MODAL TAMBAH -->
<div class="overlay" id="overlayTambah" onclick="tutupLuar(event,'overlayTambah')">
    <div class="modal">
        <button class="modal-tutup" onclick="tutupModal('overlayTambah')">✕</button>
        <div class="modal-judul">Tambah <em>Produk / Layanan</em></div>
        <div class="modal-sub">Pilih jenis terlebih dahulu</div>
        <div class="modal-garis"></div>
        <form action="<?= base_url('index.php/Produk/simpan') ?>" method="POST" enctype="multipart/form-data">
            <div class="grup">
                <label>Jenis <span style="color:var(--red)">*</span></label>
                <select name="jenis" id="tambahJenis" required onchange="toggleSatuan('tambah')">
                    <option value="">-- Pilih Jenis --</option>
                    <option value="layanan">Layanan</option>
                    <option value="produk">Produk</option>
                </select>
            </div>
            <div class="grup">
                <label id="labelNamaTambah">Nama</label>
                <input type="text" name="nm_produk" id="tambahNama" placeholder="Contoh: Pocari Sweat" required>
            </div>
            <div class="grup">
                <label>Harga <span style="color:var(--red)">*</span></label>
                <input type="number" name="harga_jual" placeholder="Contoh: 10000" min="0" required>
            </div>
            <div class="grup satuan-wrap" id="satuanWrapTambah">
                <label>Satuan <span style="color:var(--red)">*</span></label>
                <select name="satuan" id="tambahSatuan">
                    <option value="">-- Pilih --</option>
                    <option value="pcs">Pcs</option>
                    <option value="botol">Botol</option>
                    <option value="kg">Kg</option>
                    <option value="box">Box</option>
                    <option value="pack">Pack</option>
                    <option value="kaleng">Kaleng</option>
                    <option value="lembar">Lembar</option>
                </select>
            </div>
            <div class="grup">
                <label>Foto <small style="color:var(--muted)">(opsional, maks 2MB)</small></label>
                <div class="foto-upload-wrap" onclick="document.getElementById('fotoTambah').click()">
                    <img id="previewTambah"
                        src="<?= base_url('assets/img/produk/default.png') ?>"
                        style="width:80px;height:80px;object-fit:cover;border-radius:8px;display:block;margin:0 auto 8px;"
                        onerror="this.src='<?= base_url('assets/img/produk/default.png') ?>'; this.onerror=null;">
                    <div style="font-size:12px;color:var(--muted);">
                        <i class="fas fa-camera"></i> Klik untuk upload foto
                    </div>
                    <input type="file" id="fotoTambah" name="foto" accept="image/*"
                        style="display:none;" onchange="previewFoto(this,'previewTambah')">
                </div>
            </div>
            <button type="submit" class="btn-simpan">SIMPAN</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="overlay" id="overlayEdit" onclick="tutupLuar(event,'overlayEdit')">
    <div class="modal">
        <button class="modal-tutup" onclick="tutupModal('overlayEdit')">✕</button>
        <div class="modal-judul">Edit <em id="editJudulJenis">Data</em></div>
        <div class="modal-sub">Kode: <strong id="editKodeLabel" style="color:var(--gold);font-family:monospace;"></strong></div>
        <div class="modal-garis"></div>
        <form action="<?= base_url('index.php/Produk/update') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_produk" id="editId">
            <div class="grup">
                <label id="labelNamaEdit">Nama</label>
                <input type="text" name="nm_produk" id="editNama" required>
            </div>
            <div class="grup">
                <label>Harga</label>
                <input type="number" name="harga_jual" id="editHarga" min="0" required>
            </div>
            <div class="grup satuan-wrap" id="satuanWrapEdit">
                <label>Satuan</label>
                <select name="satuan" id="editSatuan">
                    <option value="pcs">Pcs</option>
                    <option value="botol">Botol</option>
                    <option value="kg">Kg</option>
                    <option value="box">Box</option>
                    <option value="pack">Pack</option>
                    <option value="kaleng">Kaleng</option>
                    <option value="lembar">Lembar</option>
                </select>
            </div>
            <div class="grup">
                <label>Foto <small style="color:var(--muted)">(kosongkan jika tidak diganti)</small></label>
                <div class="foto-upload-wrap" onclick="document.getElementById('fotoEdit').click()">
                    <img id="previewEdit" src=""
                        style="width:80px;height:80px;object-fit:cover;border-radius:8px;display:block;margin:0 auto 8px;"
                        onerror="this.src='<?= base_url('assets/img/produk/default.png') ?>'; this.onerror=null;">
                    <div style="font-size:12px;color:var(--muted);">
                        <i class="fas fa-camera"></i> Klik untuk ganti foto
                    </div>
                    <input type="file" id="fotoEdit" name="foto" accept="image/*"
                        style="display:none;" onchange="previewFoto(this,'previewEdit')">
                </div>
            </div>
            <button type="submit" class="btn-simpan">UPDATE</button>
        </form>
    </div>
</div>

<!-- MODAL HAPUS -->
<div class="overlay" id="overlayHapus" onclick="tutupLuar(event,'overlayHapus')">
    <div class="modal" style="max-width:380px; text-align:center;">
        <button class="modal-tutup" onclick="tutupModal('overlayHapus')">✕</button>
        <div style="font-size:40px; margin-bottom:12px;">🗑️</div>
        <div class="modal-judul">Hapus <em>Data?</em></div>
        <p style="color:var(--muted); font-size:14px; margin:8px 0 20px;">
            <strong id="namaHapus"></strong> akan dihapus permanen.
        </p>
        <div style="display:flex; gap:10px;">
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
var semuaProduk  = <?= json_encode(array_values($produk)) ?>;
var BASE_URL     = '<?= base_url('index.php/Produk') ?>';
var IMG_URL      = '<?= base_url('assets/img/produk/') ?>';
var IMG_DEFAULT  = '<?= base_url('assets/img/produk/default.png') ?>';
var PER_HALAMAN  = 10;
var halamanAktif = 1;
var filterAktif  = 'layanan'; // default tab layanan
var dataFilter   = semuaProduk.slice();

(function () {
    ['alertSukses', 'alertError'].forEach(function (id) {
        var el = document.getElementById(id);
        if (!el) return;
        setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 3500);
    });
})();

function urlFoto(foto) {
    if (!foto || foto === 'null' || foto === 'default.png') return IMG_DEFAULT;
    return IMG_URL + foto;
}
function formatRupiah(angka) { return 'Rp ' + parseInt(angka).toLocaleString('id-ID'); }

/* ── HEADER TABEL sesuai tab ── */
function renderHeader(filter) {
    var th = document.getElementById('headerTabel');
    if (filter === 'layanan') {
        // Tanpa kolom Jenis dan Satuan
        th.innerHTML =
            '<th>No</th><th style="white-space:nowrap;min-width:70px;">Kode</th><th>Nama Paket Layanan</th>' +
            '<th>Harga</th><th>Foto</th><th>Aksi</th>';
    } else {
        // Tanpa kolom Jenis, ada Satuan
        th.innerHTML =
            '<th>No</th><th style="white-space:nowrap;min-width:70px;">Kode</th><th>Nama Produk</th>' +
            '<th>Harga</th><th>Satuan</th><th>Foto</th><th>Aksi</th>';
    }
}

/* ── TAB FILTER ── */
function filterTab(el) {
    document.querySelectorAll('.tab-btn').forEach(function(b){ b.classList.remove('aktif'); });
    el.classList.add('aktif');
    filterAktif = el.dataset.filter;
    halamanAktif = 1;
    applyFilter();
}

function applyFilter() {
    var kata = document.getElementById('cariProduk').value.toLowerCase();
    dataFilter = semuaProduk.filter(function(p) {
        return p.jenis === filterAktif &&
            ((p.nm_produk || '').toLowerCase().indexOf(kata) !== -1 ||
             (p.kode_item || '').toLowerCase().indexOf(kata) !== -1);
    });
    renderHeader(filterAktif);
    renderTabel();
}

function cariData() { halamanAktif = 1; applyFilter(); }

/* ── TOGGLE SATUAN di form tambah ── */
function toggleSatuan(mode) {
    var jenis     = document.getElementById(mode + 'Jenis').value;
    var wrap      = document.getElementById('satuanWrap' + (mode === 'tambah' ? 'Tambah' : 'Edit'));
    var labelNama = document.getElementById('labelNama' + (mode === 'tambah' ? 'Tambah' : 'Edit'));
    var inputNama = document.getElementById(mode + 'Nama');
    if (jenis === 'layanan') {
        wrap.style.display = 'none';
        if (labelNama) labelNama.textContent = 'Nama Paket Layanan *';
        if (inputNama) inputNama.placeholder = 'Contoh: Member 1 Bulan';
    } else {
        wrap.style.display = '';
        if (labelNama) labelNama.textContent = 'Nama Produk *';
        if (inputNama) inputNama.placeholder = 'Contoh: Pocari Sweat';
    }
}

/* ── RENDER TABEL ── */
function renderTabel() {
    var mulai        = (halamanAktif - 1) * PER_HALAMAN;
    var selesai      = mulai + PER_HALAMAN;
    var halIni       = dataFilter.slice(mulai, selesai);
    var total        = dataFilter.length;
    var totalHalaman = Math.ceil(total / PER_HALAMAN) || 1;
    var tbody        = document.getElementById('isiTabel');
    var colspan      = filterAktif === 'layanan' ? 6 : 7;

    if (halIni.length === 0) {
        tbody.innerHTML = '<tr><td colspan="' + colspan + '" class="kosong">' +
            '<i class="fas fa-' + (filterAktif === 'layanan' ? 'id-card' : 'box-open') + '"></i> ' +
            'Tidak ada data.</td></tr>';
    } else {
        tbody.innerHTML = halIni.map(function(p, i) {
            var namaEsc = (p.nm_produk || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            var fotoEsc = (p.foto || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            var fotoSrc = urlFoto(p.foto);
            var aksi =
                '<div class="aksi-wrap">' +
                '<button class="btn-edit" onclick="bukaEdit(' +
                    p.id_produk + ',\'' + namaEsc + '\',' +
                    p.harga_jual + ',\'' + (p.satuan||'') + '\',\'' + fotoEsc + '\',\'' + p.jenis + '\',\'' + (p.kode_item||'') + '\')">' +
                    '<i class="fas fa-edit"></i> Edit</button>' +
                '<button class="btn-hapus" onclick="konfirmasiHapus(' + p.id_produk + ',\'' + namaEsc + '\')">' +
                    '<i class="fas fa-trash"></i> Hapus</button>' +
                '</div>';

            if (filterAktif === 'layanan') {
                // 6 kolom: No, Kode, Nama, Harga, Foto, Aksi
                return '<tr>' +
                    '<td class="no-col">' + (mulai + i + 1) + '</td>' +
                    '<td><span class="kode-item">' + (p.kode_item || '-') + '</span></td>' +
                    '<td class="nama-col"><strong>' + (p.nm_produk || '') + '</strong></td>' +
                    '<td class="harga-col">' + formatRupiah(p.harga_jual) + '</td>' +
                    '<td style="text-align:center;"><img src="' + fotoSrc + '" class="foto-produk" onerror="this.onerror=null;this.src=\'' + IMG_DEFAULT + '\'"></td>' +
                    '<td>' + aksi + '</td>' +
                '</tr>';
            } else {
                // 7 kolom: No, Kode, Nama, Harga, Satuan, Foto, Aksi
                return '<tr>' +
                    '<td class="no-col">' + (mulai + i + 1) + '</td>' +
                    '<td><span class="kode-item">' + (p.kode_item || '-') + '</span></td>' +
                    '<td class="nama-col"><strong>' + (p.nm_produk || '') + '</strong></td>' +
                    '<td class="harga-col">' + formatRupiah(p.harga_jual) + '</td>' +
                    '<td>' + (p.satuan || '') + '</td>' +
                    '<td style="text-align:center;"><img src="' + fotoSrc + '" class="foto-produk" onerror="this.onerror=null;this.src=\'' + IMG_DEFAULT + '\'"></td>' +
                    '<td>' + aksi + '</td>' +
                '</tr>';
            }
        }).join('');
    }

    document.getElementById('infoData').textContent = total > 0
        ? 'Menampilkan ' + (mulai + 1) + '–' + Math.min(selesai, total) + ' dari ' + total + ' data'
        : 'Tidak ada data';
    document.getElementById('infoHalaman').textContent =
        totalHalaman > 1 ? 'Halaman ' + halamanAktif + ' dari ' + totalHalaman : '';

    renderPaginasi(totalHalaman);
}

/* ── PAGINASI ── */
function renderPaginasi(totalHalaman) {
    var info   = document.getElementById('paginasiInfo');
    var tombol = document.getElementById('paginasiTombol');
    info.textContent = 'Total ' + dataFilter.length + ' data';
    if (totalHalaman <= 1) { tombol.innerHTML = ''; return; }
    var html = '<button class="btn-page-nav" onclick="gantHalaman(' + (halamanAktif-1) + ')"' +
        (halamanAktif===1?' disabled':'') + '><i class="fas fa-chevron-left"></i> Prev</button>';
    for (var i=1; i<=totalHalaman; i++) {
        html += '<button class="btn-page' + (i===halamanAktif?' aktif':'') + '" onclick="gantHalaman('+i+')">' + i + '</button>';
    }
    html += '<button class="btn-page-nav" onclick="gantHalaman(' + (halamanAktif+1) + ')"' +
        (halamanAktif===totalHalaman?' disabled':'') + '>Next <i class="fas fa-chevron-right"></i></button>';
    tombol.innerHTML = html;
}

function gantHalaman(hal) {
    var total = Math.ceil(dataFilter.length / PER_HALAMAN) || 1;
    if (hal < 1 || hal > total) return;
    halamanAktif = hal; renderTabel();
}

/* ── PREVIEW FOTO ── */
function previewFoto(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { var img = document.getElementById(previewId); img.onerror = null; img.src = e.target.result; };
        reader.readAsDataURL(input.files[0]);
    }
}

/* ── MODAL ── */
function bukaModal(id) { document.getElementById(id).classList.add('tampil'); }
function tutupModal(id) { document.getElementById(id).classList.remove('tampil'); }
function tutupLuar(e, id) { if (e.target === document.getElementById(id)) tutupModal(id); }

function bukaEdit(id, nama, harga, satuan, foto, jenis, kode) {
    document.getElementById('editId').value    = id;
    document.getElementById('editNama').value  = nama;
    document.getElementById('editHarga').value = harga;
    document.getElementById('editKodeLabel').textContent = kode;
    if (jenis === 'layanan') {
        document.getElementById('editJudulJenis').textContent = 'Layanan';
        document.getElementById('labelNamaEdit').textContent  = 'Nama Paket Layanan';
        document.getElementById('satuanWrapEdit').style.display = 'none';
    } else {
        document.getElementById('editJudulJenis').textContent = 'Produk';
        document.getElementById('labelNamaEdit').textContent  = 'Nama Produk';
        document.getElementById('satuanWrapEdit').style.display = '';
        document.getElementById('editSatuan').value = satuan;
    }
    document.getElementById('fotoEdit').value = '';
    var preview = document.getElementById('previewEdit');
    preview.onerror = function() { this.onerror=null; this.src=IMG_DEFAULT; };
    preview.src = urlFoto(foto);
    bukaModal('overlayEdit');
}

function konfirmasiHapus(id, nama) {
    document.getElementById('namaHapus').textContent = nama;
    document.getElementById('linkHapus').href = BASE_URL + '/hapus/' + id;
    bukaModal('overlayHapus');
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') ['overlayTambah','overlayEdit','overlayHapus'].forEach(tutupModal);
});

/* Init: default tab layanan, satuan tersembunyi */
document.getElementById('satuanWrapTambah').style.display = 'none';
applyFilter();
</script>

<?php $this->load->view('templates/scripts') ?>
</body>
</html>