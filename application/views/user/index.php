<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola User — Nazriell.A Fitness</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/main.css') . '?v=' . time() ?>">
<style>
/* ══ KHUSUS USER ══ */
.nama-col { text-align:left; font-weight:700; }
.badge-owner {
    background:var(--gold-dim); color:var(--gold);
    border:1px solid var(--gold-border);
    padding:4px 12px; border-radius:5px;
    font-size:12px; font-weight:700; display:inline-block;
}
.badge-kasir {
    background:var(--blue-dim); color:var(--blue);
    border:1px solid rgba(37,99,235,0.2);
    padding:4px 12px; border-radius:5px;
    font-size:12px; font-weight:700; display:inline-block;
}
.badge-saya {
    background:var(--green-dim); color:var(--green);
    border:1px solid rgba(22,163,74,0.2);
    padding:2px 8px; border-radius:4px;
    font-size:10px; font-weight:700; margin-left:6px;
}

/* ══ AVATAR DI TABEL ══ */
.avatar-sm {
    width:36px; height:36px; border-radius:50%;
    object-fit:cover; border:2px solid var(--gold-border);
}
.avatar-placeholder {
    width:36px; height:36px; border-radius:50%;
    background:var(--gold-dim); border:2px solid var(--gold-border);
    display:inline-flex; align-items:center; justify-content:center;
    color:var(--gold); font-size:14px;
}
.user-cell {
    display:flex; align-items:center; gap:10px;
}

/* ══ FOTO UPLOAD PREVIEW ══ */
.foto-upload-wrap {
    display:flex; flex-direction:column; align-items:center;
    gap:10px; margin-bottom:16px;
}
.foto-preview-circle {
    width:80px; height:80px; border-radius:50%;
    border:3px solid var(--gold-border);
    background:var(--gold-dim);
    display:flex; align-items:center; justify-content:center;
    overflow:hidden; cursor:pointer; position:relative;
}
.foto-preview-circle img {
    width:100%; height:100%; object-fit:cover;
}
.foto-preview-circle i {
    font-size:28px; color:var(--gold);
}
.foto-preview-circle:hover::after {
    content:'Ganti Foto';
    position:absolute; inset:0; background:rgba(0,0,0,0.5);
    display:flex; align-items:center; justify-content:center;
    color:#fff; font-size:11px; font-weight:700; border-radius:50%;
}
.foto-upload-hint {
    font-size:11px; color:var(--muted); text-align:center;
}

/* ══ FORM 2 KOLOM ══ */
.form-grid {
    display:grid; grid-template-columns:1fr 1fr; gap:0 16px;
}
.form-grid .grup.full {
    grid-column: 1 / -1;
}
@media(max-width:520px) {
    .form-grid { grid-template-columns:1fr; }
}

/* ══ INFO DETAIL DI TABEL ══ */
.info-kecil {
    font-size:11px; color:var(--muted); margin-top:2px;
}
</style>
</head>
<body>

<?php $this->load->view('templates/sidebar') ?>

<div class="konten">

    <?php if ($this->session->flashdata('sukses')): ?>
    <div class="alert-sukses" id="alertSukses">
        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('sukses') ?>
    </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert-error" id="alertError">
        <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
    </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('upload_error')): ?>
    <div class="alert-error" id="alertUpload">
        <i class="fas fa-exclamation-triangle"></i> <strong>Error Upload Foto:</strong> <?= $this->session->flashdata('upload_error') ?>
    </div>
    <?php endif; ?>

    <div class="kartu">
        <div class="kartu-head">
            <h3><i class="fas fa-users-cog"></i> Daftar User</h3>
            <div class="kartu-head-kanan">
                <button class="btn-tambah" onclick="bukaModal('overlayTambah')">
                    <i class="fas fa-plus"></i> Tambah User
                </button>
            </div>
        </div>

        <div class="info-halaman">
            <span id="infoData">Menampilkan data user</span>
        </div>

        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Profil</th>
                    <th>Nama & Info</th>
                    <th>Level</th>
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

<!-- MODAL TAMBAH -->
<div class="overlay" id="overlayTambah" onclick="tutupLuar(event,'overlayTambah')">
    <div class="modal" style="max-width:520px;">
        <button class="modal-tutup" onclick="tutupModal('overlayTambah')">✕</button>
        <div class="modal-judul">Tambah <em>User</em></div>
        <div class="modal-sub">Isi biodata lengkap untuk akun baru</div>
        <div class="modal-garis"></div>

        <form action="<?= base_url('index.php/User/simpan') ?>" method="POST" enctype="multipart/form-data">

            <!-- Foto Profil -->
            <div class="foto-upload-wrap">
                <div class="foto-preview-circle" onclick="document.getElementById('fotoTambah').click()">
                    <img id="previewTambah" src="" alt="" style="display:none;">
                    <i class="fas fa-user" id="iconTambah"></i>
                </div>
                <div class="foto-upload-hint">Klik untuk upload foto profil<br>(JPG/PNG, maks 10MB, opsional)</div>
                <input type="file" id="fotoTambah" name="foto_profil" accept="image/*" style="display:none;" onchange="previewFoto(this,'previewTambah','iconTambah')">
            </div>

            <div class="form-grid">
                <div class="grup full">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" placeholder="Nama lengkap user" required>
                </div>
                <div class="grup">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Contoh: kasir1" required>
                </div>
                <div class="grup">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" placeholder="08xxxxxxxxxx">
                </div>
                <div class="grup full">
                    <label>Alamat</label>
                    <input type="text" name="alamat" placeholder="Alamat lengkap">
                </div>
                <div class="grup">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                    <div class="input-hint">⚠️ Kasir ganti password setelah login pertama</div>
                </div>
                <div class="grup">
                    <label>Level</label>
                    <select name="level" required>
                        <option value="kasir">Kasir</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-simpan">SIMPAN USER</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="overlay" id="overlayEdit" onclick="tutupLuar(event,'overlayEdit')">
    <div class="modal" style="max-width:520px;">
        <button class="modal-tutup" onclick="tutupModal('overlayEdit')">✕</button>
        <div class="modal-judul">Edit <em>User</em></div>
        <div class="modal-sub">Perbarui data biodata user</div>
        <div class="modal-garis"></div>

        <form id="formEdit" action="<?= base_url('index.php/User/update') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_user" id="editIdUser">

            <!-- Foto Profil Edit -->
            <div class="foto-upload-wrap">
                <div class="foto-preview-circle" onclick="document.getElementById('fotoEdit').click()">
                    <img id="previewEdit" src="" alt="" style="display:none;">
                    <i class="fas fa-user" id="iconEdit"></i>
                </div>
                <div class="foto-upload-hint">Klik untuk ganti foto profil<br>(kosongkan jika tidak ingin mengganti)</div>
                <input type="file" id="fotoEdit" name="foto_profil" accept="image/*" style="display:none;" onchange="previewFoto(this,'previewEdit','iconEdit')">
            </div>

            <div class="form-grid">
                <div class="grup full">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="editNama" placeholder="Nama lengkap user" required>
                </div>
                <div class="grup">
                    <label>Username</label>
                    <input type="text" name="username" id="editUsername" placeholder="Username" required>
                </div>
                <div class="grup">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" id="editNoHp" placeholder="08xxxxxxxxxx">
                </div>
                <div class="grup full">
                    <label>Alamat</label>
                    <input type="text" name="alamat" id="editAlamat" placeholder="Alamat lengkap">
                </div>
                <div class="grup full">
                    <label>Level</label>
                    <select name="level" id="editLevel" required>
                        <option value="kasir">Kasir</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
            </div>
            <div style="background:rgba(201,168,76,0.08);border:1px solid rgba(201,168,76,0.2);border-radius:8px;padding:10px 14px;font-size:12px;color:var(--muted);margin-bottom:14px;">
                🔒 Password tidak dapat diubah di sini. Password hanya ditetapkan saat user pertama kali dibuat.
            </div>
            <button type="submit" class="btn-simpan">SIMPAN PERUBAHAN</button>
        </form>
    </div>
</div>

<!-- MODAL HAPUS -->
<div class="overlay" id="overlayHapus" onclick="tutupLuar(event,'overlayHapus')">
    <div class="modal" style="max-width:380px; text-align:center;">
        <button class="modal-tutup" onclick="tutupModal('overlayHapus')">✕</button>
        <div style="font-size:40px; margin-bottom:12px;">🗑️</div>
        <div class="modal-judul">Hapus <em>User?</em></div>
        <p style="color:var(--muted); font-size:14px; margin:8px 0 20px;">
            User <strong id="namaHapus"></strong> akan dihapus permanen.
        </p>
        <div style="display:flex; gap:10px;">
            <button onclick="tutupModal('overlayHapus')"
                style="flex:1; padding:11px; border:1px solid var(--border); border-radius:8px; background:#fff; font-family:'Nunito',sans-serif; font-weight:700; cursor:pointer;">
                Batal
            </button>
            <a id="linkHapus" href="#"
                style="flex:1; padding:11px; background:var(--red); color:#fff; border-radius:8px; font-weight:700; text-align:center; text-decoration:none; font-size:14px; display:flex; align-items:center; justify-content:center;">
                Ya, Hapus
            </a>
        </div>
    </div>
</div>

<script>
const semuaUser  = <?= json_encode(array_values($users)) ?>;
const ID_SAYA    = <?= $this->session->userdata('id_user') ?>;
const BASE_URL   = '<?= base_url('index.php/User') ?>';
const BASE_FOTO  = '<?= base_url('assets/foto_profil/') ?>';
const PER_HAL    = 10;
let halamanAktif = 1;
let dataFilter   = [...semuaUser];

function avatarHTML(u) {
    if (u.foto_profil) {
        return `<img src="${BASE_FOTO}${u.foto_profil}" class="avatar-sm" alt="foto">`;
    }
    return `<div class="avatar-placeholder"><i class="fas fa-user"></i></div>`;
}

function renderTabel() {
    const mulai    = (halamanAktif - 1) * PER_HAL;
    const selesai  = mulai + PER_HAL;
    const halIni   = dataFilter.slice(mulai, selesai);
    const total    = dataFilter.length;
    const totalHal = Math.ceil(total / PER_HAL);
    const tbody    = document.getElementById('isiTabel');

    if (halIni.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" class="kosong"><i class="fas fa-users"></i> Belum ada user.</td></tr>`;
    } else {
        tbody.innerHTML = halIni.map((u, i) => {
            const isSaya    = u.id_user == ID_SAYA;
            const badgeSaya = isSaya ? `<span class="badge-saya">Anda</span>` : '';
            const badgeLevel = u.level === 'owner'
                ? `<span class="badge-owner">👑 Owner</span>`
                : `<span class="badge-kasir">🧾 Kasir</span>`;
            const tombolHapus = isSaya
                ? `<button class="btn-disabled" disabled><i class="fas fa-trash"></i> Hapus</button>`
                : `<button class="btn-hapus" onclick="konfirmasiHapus(${u.id_user},'${u.nama_lengkap || u.username}')"><i class="fas fa-trash"></i> Hapus</button>`;
            const namaDisplay = u.nama_lengkap || u.username;
            return `
                <tr>
                    <td class="no-col">${mulai + i + 1}</td>
                    <td style="text-align:center;">${avatarHTML(u)}</td>
                    <td class="nama-col">
                        <div>${namaDisplay}${badgeSaya}</div>
                        <div class="info-kecil"><i class="fas fa-at" style="font-size:10px;"></i> ${u.username}
                        ${u.no_hp ? ` &nbsp;·&nbsp; <i class="fas fa-phone" style="font-size:10px;"></i> ${u.no_hp}` : ''}</div>
                        ${u.alamat ? `<div class="info-kecil"><i class="fas fa-map-marker-alt" style="font-size:10px;"></i> ${u.alamat}</div>` : ''}
                    </td>
                    <td>${badgeLevel}</td>
                    <td>
                        <button class="btn-edit" onclick='bukaEdit(${JSON.stringify(u)})'><i class="fas fa-pen"></i> Edit</button>
                        ${tombolHapus}
                    </td>
                </tr>`;
        }).join('');
    }

    document.getElementById('infoData').textContent =
        `Menampilkan ${Math.min(mulai+1,total)}–${Math.min(selesai,total)} dari ${total} user`;

    renderPaginasi(totalHal);
}

function renderPaginasi(totalHal) {
    const info   = document.getElementById('paginasiInfo');
    const tombol = document.getElementById('paginasiTombol');
    info.textContent = `Total ${dataFilter.length} user`;
    if (totalHal <= 1) { tombol.innerHTML = ''; return; }

    let html = `<button class="btn-page-nav" onclick="gantiHal(${halamanAktif-1})" ${halamanAktif===1?'disabled':''}><i class="fas fa-chevron-left"></i> Prev</button>`;
    for (let i = 1; i <= totalHal; i++) {
        html += `<button class="btn-page ${i===halamanAktif?'aktif':''}" onclick="gantiHal(${i})">${i}</button>`;
    }
    html += `<button class="btn-page-nav" onclick="gantiHal(${halamanAktif+1})" ${halamanAktif===totalHal?'disabled':''}>Next <i class="fas fa-chevron-right"></i></button>`;
    tombol.innerHTML = html;
}

function gantiHal(hal) {
    const total = Math.ceil(dataFilter.length / PER_HAL);
    if (hal < 1 || hal > total) return;
    halamanAktif = hal;
    renderTabel();
}

function bukaModal(id) { document.getElementById(id).classList.add('tampil'); }
function tutupModal(id) { document.getElementById(id).classList.remove('tampil'); }
function tutupLuar(e, id) { if (e.target === document.getElementById(id)) tutupModal(id); }

function bukaEdit(u) {
    document.getElementById('editIdUser').value   = u.id_user;
    document.getElementById('editNama').value     = u.nama_lengkap || '';
    document.getElementById('editUsername').value = u.username;
    document.getElementById('editNoHp').value     = u.no_hp || '';
    document.getElementById('editAlamat').value   = u.alamat || '';
    document.getElementById('editLevel').value    = u.level;

    // Reset preview foto
    const prevImg  = document.getElementById('previewEdit');
    const prevIcon = document.getElementById('iconEdit');
    if (u.foto_profil) {
        prevImg.src          = BASE_FOTO + u.foto_profil;
        prevImg.style.display = 'block';
        prevIcon.style.display = 'none';
    } else {
        prevImg.style.display  = 'none';
        prevIcon.style.display = 'block';
    }
    // Reset input file
    document.getElementById('fotoEdit').value = '';

    bukaModal('overlayEdit');
}

function konfirmasiHapus(id, nama) {
    document.getElementById('namaHapus').textContent = nama;
    document.getElementById('linkHapus').href = BASE_URL + '/hapus/' + id;
    bukaModal('overlayHapus');
}

function previewFoto(input, previewId, iconId) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        const img  = document.getElementById(previewId);
        const icon = document.getElementById(iconId);
        img.src           = e.target.result;
        img.style.display = 'block';
        icon.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        ['overlayTambah','overlayEdit','overlayHapus'].forEach(tutupModal);
    }
});

// Auto-hide alert setelah 3 detik
['alertSukses','alertError','alertUpload'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
        setTimeout(() => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        }, 3000);
    }
});

// Cegah flashdata muncul ulang saat refresh (ganti URL jadi tanpa query)
if (window.history.replaceState) {
    window.history.replaceState(null, '', window.location.pathname);
}

renderTabel();
</script>

<?php $this->load->view('templates/scripts') ?>

</body>
</html>