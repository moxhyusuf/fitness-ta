<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ganti Password — Nazriell.A Fitness</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --gold:#C9A84C;
    --gold-light:#E8C96A;
    --gold-dim:rgba(201,168,76,0.08);
    --gold-border:rgba(201,168,76,0.25);
    --muted:rgba(255,255,255,0.4);
    --glass-border:rgba(255,255,255,0.07);
}
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

html, body {
    min-height: 100%;
    font-family: 'Barlow', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow-x: hidden;
    overflow-y: auto;
}

/* ── Background ── */
.bg-wrap {
    position: fixed;
    inset: 0;
    z-index: 0;
    background-image: url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1600&q=80&fit=crop');
    background-size: cover;
    background-position: center;
}
.bg-wrap::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(8,8,8,0.82) 0%, rgba(8,8,8,0.6) 50%, rgba(30,20,5,0.78) 100%);
}
.bg-wrap::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at 70% 60%, rgba(201,168,76,0.07) 0%, transparent 65%);
    z-index: 1;
}

/* ── Card horizontal ── */
.kartu {
    position: relative;
    z-index: 10;
    display: flex;
    width: 100%;
    max-width: 780px;
    background: rgba(5,5,5,0.18);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border: 1px solid var(--gold-border);
    border-radius: 18px;
    overflow: hidden;
    box-shadow:
        0 32px 64px rgba(0,0,0,0.5),
        0 0 0 1px rgba(201,168,76,0.06),
        inset 0 1px 0 rgba(255,255,255,0.05);
    animation: masuk 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
}
@keyframes masuk {
    from { opacity:0; transform:translateY(24px) scale(0.97); }
    to   { opacity:1; transform:translateY(0) scale(1); }
}

/* ── Sisi kiri: branding ── */
.sisi-kiri {
    flex: 0 0 280px;
    padding: 40px 32px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-right: 1px solid var(--gold-border);
    background: rgba(201,168,76,0.04);
    position: relative;
    overflow: hidden;
}
/* Ornamen lingkaran samar */
.sisi-kiri::before {
    content: '';
    position: absolute;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    border: 1px solid rgba(201,168,76,0.1);
    bottom: -60px;
    left: -60px;
}
.sisi-kiri::after {
    content: '';
    position: absolute;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 1px solid rgba(201,168,76,0.08);
    top: 20px;
    right: -30px;
}

.logo-icon {
    width: 46px;
    height: 46px;
    background: var(--gold);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #000;
    margin-bottom: 20px;
}
.logo-nama {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 900;
    font-size: 14px;
    letter-spacing: 2px;
    color: rgba(255,255,255,0.5);
    text-transform: uppercase;
    margin-bottom: 28px;
}
.logo-nama span { color: var(--gold); }

.kiri-judul {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 900;
    font-size: 32px;
    line-height: 1.1;
    color: #fff;
    text-transform: uppercase;
    margin-bottom: 10px;
}
.kiri-judul em { color: var(--gold); font-style: normal; display: block; }
.kiri-sub {
    color: var(--muted);
    font-size: 12.5px;
    line-height: 1.6;
}
.garis {
    width: 36px;
    height: 3px;
    background: linear-gradient(90deg, var(--gold), transparent);
    border-radius: 2px;
    margin: 16px 0;
}

/* ── Sisi kanan: form ── */
.sisi-kanan {
    flex: 1;
    padding: 36px 36px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.grup { margin-bottom: 15px; }
.grup label {
    display: block;
    font-size: 10.5px;
    font-weight: 700;
    color: rgba(255,255,255,0.45);
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 7px;
}
.input-wrap { position: relative; }
.input-wrap i.ikn {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 13px;
    pointer-events: none;
}
.input-field {
    width: 100%;
    padding: 11px 13px 11px 38px;
    background: rgba(255,255,255,0.05);
    border: 1.5px solid var(--glass-border);
    border-radius: 8px;
    color: #fff;
    font-size: 14px;
    font-family: 'Barlow', sans-serif;
    outline: none;
    transition: all 0.2s;
}
.input-field:focus {
    border-color: var(--gold);
    background: var(--gold-dim);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.08);
}
.input-field::placeholder { color: rgba(255,255,255,0.2); }

.btn-simpan {
    width: 100%;
    padding: 13px;
    background: var(--gold);
    color: #000;
    border: none;
    border-radius: 8px;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 900;
    font-size: 15px;
    letter-spacing: 1.5px;
    cursor: pointer;
    transition: all 0.2s;
    margin-top: 6px;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.btn-simpan:hover {
    background: var(--gold-light);
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(201,168,76,0.25);
}

.link-kembali {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 16px;
    color: var(--muted);
    font-size: 13px;
    text-decoration: none;
    transition: color 0.2s;
}
.link-kembali:hover { color: var(--gold); }

.pesan-error  { background:rgba(220,38,38,0.1); color:#f87171; border:1px solid rgba(220,38,38,0.2); border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:14px; display:flex; align-items:center; gap:8px; }
.pesan-sukses { background:rgba(34,197,94,0.1); color:#4ade80; border:1px solid rgba(34,197,94,0.2); border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:14px; display:flex; align-items:center; gap:8px; }

/* ── Responsif: HP & layar sempit ── */
@media (max-width: 700px) {
    body { padding: 24px 0; }
    .kartu {
        flex-direction: column;
        max-width: 420px;
        margin: 0 16px;
    }
    .sisi-kiri {
        flex: none;
        border-right: none;
        border-bottom: 1px solid var(--gold-border);
        padding: 28px 26px 22px;
    }
    .sisi-kiri::before, .sisi-kiri::after { display: none; }
    .kiri-judul { font-size: 26px; }
    .sisi-kanan { padding: 26px; }
}
</style>
</head>
<body>

<div class="bg-wrap"></div>

<div class="kartu">

    <!-- Kiri: branding -->
    <div class="sisi-kiri">
        <div class="logo-icon"><i class="fas fa-dumbbell"></i></div>
        <div class="logo-nama">NAZRIELL.<span>A</span> FITNESS</div>
        <div class="kiri-judul">Ganti<em>Password</em></div>
        <div class="garis"></div>
        <div class="kiri-sub">Pastikan password baru hanya kamu yang tahu. Gunakan kombinasi huruf dan angka agar lebih aman.</div>
    </div>

    <!-- Kanan: form -->
    <div class="sisi-kanan">

        <?php if ($this->session->flashdata('error')): ?>
        <div class="pesan-error" id="pesanError"><i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('sukses')): ?>
        <div class="pesan-sukses" id="pesanSukses"><i class="fas fa-check-circle"></i> <?= $this->session->flashdata('sukses') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('index.php/Auth/proses_ganti_password') ?>" method="POST">
            <div class="grup">
                <label>Password Lama</label>
                <div class="input-wrap">
                    <i class="fas fa-lock ikn"></i>
                    <input type="password" name="password_lama" class="input-field" placeholder="Masukkan password lama" required>
                </div>
            </div>
            <div class="grup">
                <label>Password Baru</label>
                <div class="input-wrap">
                    <i class="fas fa-key ikn"></i>
                    <input type="password" name="password_baru" class="input-field" placeholder="Masukkan password baru" required>
                </div>
            </div>
            <div class="grup">
                <label>Konfirmasi Password Baru</label>
                <div class="input-wrap">
                    <i class="fas fa-check-double ikn"></i>
                    <input type="password" name="konfirmasi" class="input-field" placeholder="Ulangi password baru" required>
                </div>
            </div>
            <button type="submit" class="btn-simpan">
                <i class="fas fa-save"></i> Simpan Password
            </button>
        </form>

        <a href="<?= base_url('index.php/Dashboard') ?>" class="link-kembali">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>

    </div>
</div>
<script>
// Auto-hide pesan setelah 3 detik
['pesanError', 'pesanSukses'].forEach(function(id) {
    var el = document.getElementById(id);
    if (el) {
        setTimeout(function() {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(function() { el.remove(); }, 500);
        }, 3000);
    }
});
</script>
</body>
</html>