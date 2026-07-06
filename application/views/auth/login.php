<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Nazriell.A Fitness</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --gold: #C9A84C;
    --gold-light: #E8C96A;
    --gold-dim: rgba(201,168,76,0.15);
    --gold-border: rgba(201,168,76,0.3);
    --black: #080808;
    --muted: rgba(255,255,255,0.45);
}
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html, body {
    width:100%; height:100%; overflow:hidden;
    font-family:'Barlow', sans-serif;
}

/* ── BACKGROUND FOTO GYM ── */
.bg {
    position:fixed; inset:0; z-index:0;
    background: url('<?= base_url('assets/img/gym.png') ?>') center center / cover no-repeat;
}
/* layer 1: gelap keseluruhan */
.bg::before {
    content:''; position:absolute; inset:0;
    background: rgba(0,0,0,0.55);
}
/* layer 2: overlay gradient emas-hitam */
.bg::after {
    content:''; position:absolute; inset:0;
    background: linear-gradient(135deg,
        rgba(8,5,0,0.85) 0%,
        rgba(20,14,0,0.5) 40%,
        rgba(8,5,0,0.9) 100%);
}

/* ── LAYOUT UTAMA ── */
.halaman {
    position:relative; z-index:1;
    width:100%; height:100vh;
    display:flex; align-items:center; justify-content:center;
}

/* ── KARTU LOGIN ── */
.kartu {
    width:100%; max-width:400px;
    background: rgba(5,5,5,0.15);
    border: 1px solid var(--gold-border);
    border-radius:16px;
    padding:40px 36px;
    backdrop-filter: blur(20px);
    box-shadow:
        0 32px 64px rgba(0,0,0,0.5),
        0 0 0 1px rgba(201,168,76,0.08),
        inset 0 1px 0 rgba(255,255,255,0.05);
    animation: masuk 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
}
@keyframes masuk {
    from { opacity:0; transform:translateY(28px) scale(0.97); }
    to   { opacity:1; transform:translateY(0) scale(1); }
}

/* brand */
.brand {
    font-family:'Barlow Condensed', sans-serif;
    font-weight:900; font-size:13px; letter-spacing:2px;
    color:rgba(255,255,255,0.4); margin-bottom:16px;
    display:flex; align-items:center; justify-content:center;
}

/* judul */
.judul {
    font-family:'Barlow Condensed', sans-serif;
    font-weight:900; font-size:38px; color:#ffffff;
    letter-spacing:1px; margin-bottom:6px; line-height:1.1;
    text-transform:uppercase;
    text-shadow: 0 2px 12px rgba(0,0,0,0.5);
    text-align:center;
}
.judul em { color:var(--gold); font-style:normal; }
.subjudul { color:rgba(255,255,255,0.55); font-size:13px; margin-bottom:6px; font-weight:500; }
.garis { width:40px; height:2px; background:var(--gold); border-radius:1px; margin:14px 0 24px; }

/* error */
.pesan-error {
    background:rgba(220,38,38,0.1); color:#f87171;
    border:1px solid rgba(220,38,38,0.2);
    border-radius:8px; padding:10px 14px;
    font-size:13px; margin-bottom:18px;
    display:flex; align-items:center; gap:8px;
}
.pesan-sukses {
    background:rgba(34,197,94,0.1); color:#4ade80;
    border:1px solid rgba(34,197,94,0.2);
    border-radius:8px; padding:10px 14px;
    font-size:13px; margin-bottom:18px;
    display:flex; align-items:center; gap:8px;
}

/* form */
.grup { margin-bottom:16px; }
.grup-label {
    display:block; font-size:11px; font-weight:700;
    color:rgba(255,255,255,0.7); letter-spacing:1.5px;
    text-transform:uppercase; margin-bottom:7px;
}
.input-wrap { position:relative; }
.input-wrap .ikn {
    position:absolute; left:13px; top:50%; transform:translateY(-50%);
    color:rgba(255,255,255,0.25); font-size:13px; pointer-events:none;
}
.input-field {
    width:100%; padding:11px 13px 11px 38px;
    background:rgba(255,255,255,0.05);
    border:1.5px solid rgba(255,255,255,0.08);
    border-radius:8px; color:#fff;
    font-size:14px; font-family:'Barlow', sans-serif;
    outline:none; transition:all 0.2s;
}
.input-field:focus {
    border-color:var(--gold);
    background:rgba(201,168,76,0.05);
    box-shadow:0 0 0 3px rgba(201,168,76,0.08);
}
.input-field::placeholder { color:rgba(255,255,255,0.2); }
.btn-lihat {
    position:absolute; right:12px; top:50%; transform:translateY(-50%);
    background:none; border:none; color:rgba(255,255,255,0.25);
    cursor:pointer; font-size:13px; transition:color 0.2s;
}
.btn-lihat:hover { color:var(--gold); }

/* tombol masuk */
.btn-masuk {
    width:100%; padding:13px;
    background:var(--gold); color:#000;
    border:none; border-radius:8px;
    font-family:'Barlow Condensed', sans-serif;
    font-weight:900; font-size:16px; letter-spacing:1.5px;
    cursor:pointer; margin-top:6px;
    transition:all 0.2s;
    display:flex; align-items:center; justify-content:center; gap:8px;
}
.btn-masuk:hover { background:var(--gold-light); transform:translateY(-1px); box-shadow:0 8px 24px rgba(201,168,76,0.25); }

/* link kembali */
.link-kembali {
    display:flex; align-items:center; justify-content:center; gap:6px;
    margin-top:20px; color:var(--muted); font-size:13px;
    text-decoration:none; transition:color 0.2s;
}
.link-kembali:hover { color:var(--gold); }

/* watermark pojok */
.pojok {
    position:fixed; bottom:20px; right:24px; z-index:2;
    font-family:'Barlow Condensed', sans-serif;
    font-size:12px; font-weight:700; letter-spacing:1px;
    color:rgba(255,255,255,0.15);
}
.pojok em { color:rgba(201,168,76,0.4); font-style:normal; }
</style>
</head>
<body>

<!-- BACKGROUND FOTO GYM -->
<div class="bg"></div>

<!-- HALAMAN -->
<div class="halaman">
    <div class="kartu">

        <div class="brand">NAZRIELL.<em>A</em>&nbsp;FITNESS</div>
        <div class="judul">STAFF <em>LOGIN</em></div>
      
        <?php if ($this->input->get('pw') === 'changed'): ?>
        <div class="pesan-sukses" id="pesanPwChanged">
            <i class="fas fa-check-circle"></i>
            Password berhasil diubah! Silakan login kembali.
        </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('sukses')): ?>
        <div class="pesan-sukses" id="pesanSukses">
            <i class="fas fa-check-circle"></i>
            <?= $this->session->flashdata('sukses') ?>
        </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="pesan-error" id="pesanError">
            <i class="fas fa-exclamation-circle"></i>
            <?= $this->session->flashdata('error') ?>
        </div>
        <?php endif; ?>

        <form action="<?= base_url('index.php/Auth/proses_login') ?>" method="POST">
            <div class="grup">
                <label class="grup-label">Username</label>
                <div class="input-wrap">
                    <i class="fas fa-user ikn"></i>
                    <input type="text" name="username" class="input-field"
                           placeholder="Masukkan username" required autofocus>
                </div>
            </div>
            <div class="grup">
                <label class="grup-label">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock ikn"></i>
                    <input type="password" name="password" id="inputSandi"
                           class="input-field" placeholder="Masukkan password" required>
                    <button type="button" class="btn-lihat" onclick="lihatSandi()">
                        <i class="fas fa-eye" id="ikonMata"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-masuk">
                MASUK <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <a href="<?= base_url() ?>" class="link-kembali">
            <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
        </a>

    </div>
</div>

<!-- WATERMARK POJOK -->
<div class="pojok">NAZRIELL.<em>A</em> FITNESS © <?= date('Y') ?></div>

<script>
function lihatSandi() {
    const input = document.getElementById('inputSandi');
    const ikon  = document.getElementById('ikonMata');
    if (input.type === 'password') {
        input.type = 'text';
        ikon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        ikon.className = 'fas fa-eye';
    }
}

// Auto-hide semua pesan setelah 3 detik
['pesanPwChanged', 'pesanSukses', 'pesanError'].forEach(function(id) {
    var el = document.getElementById(id);
    if (el) {
        setTimeout(function() {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(function() { el.remove(); }, 500);
        }, 3000);
    }
});

// Bersihkan ?pw=changed dari URL agar tidak muncul lagi saat refresh
if (window.location.search) {
    window.history.replaceState(null, '', window.location.pathname);
}
</script>
</body>
</html>