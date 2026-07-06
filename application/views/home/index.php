<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nazriell.A Fitness — Premium Gym</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Barlow:wght@400;500;600;700;800&family=Barlow+Condensed:wght@700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --gold: #C9A84C;
    --gold-light: #E8C96A;
    --gold-dim: rgba(201,168,76,0.15);
    --gold-border: rgba(201,168,76,0.3);
    --black: #080808;
    --black2: #0f0f0f;
    --glass: rgba(255,255,255,0.04);
    --glass-border: rgba(255,255,255,0.08);
    --text: #e8e8e8;
    --muted: rgba(255,255,255,0.45);
}
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html, body { width:100%; height:100%; overflow:hidden; background:var(--black); color:var(--text); }
body { font-family:'Barlow', sans-serif; }

/* ══ CEGAH TEKS TER-BLOK/TER-SELECT SAAT TOMBOL DIKLIK BERKALI-KALI ══ */
a, button, .btn-kosong, .btn-emas, nav a, .panah, .dot, .kartu-fas, .kartu-produk, .kartu-layanan {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    -webkit-tap-highlight-color: transparent;
    outline: none;
}
a:focus, button:focus { outline: none; }

/* ══ NAVBAR ══ */
nav {
    position:fixed; top:0; left:0; width:100%; height:64px; z-index:999;
    background:linear-gradient(to bottom, rgba(8,8,8,0.85) 0%, rgba(8,8,8,0.3) 70%, transparent 100%);
    backdrop-filter:blur(4px);
    border-bottom:1px solid rgba(201,168,76,0.12);
    display:flex; align-items:center; justify-content:space-between;
    padding:0 40px;
    transition: background 0.4s;
}
.nav-brand {
    font-family:'Barlow Condensed', sans-serif;
    font-weight:900; font-size:22px; letter-spacing:2px; color:#fff;
    flex-shrink:0;
}
.nav-brand em { color:var(--gold); font-style:normal; }

.nav-menu { display:flex; gap:4px; align-items:center; }
.nav-item {
    padding:6px 14px; border-radius:4px; cursor:pointer;
    font-family:'Barlow', sans-serif; font-size:13px; font-weight:600;
    letter-spacing:0.5px; color:var(--muted);
    transition:all 0.25s; border:1px solid transparent;
    white-space:nowrap;
}
.nav-item:hover { color:var(--gold); }
.nav-item.aktif {
    color:var(--gold); border-color:var(--gold-border);
    background:var(--gold-dim);
}

.nav-login {
    background:var(--gold); color:#000;
    padding:8px 20px; border-radius:5px;
    font-family:'Barlow Condensed', sans-serif; font-weight:800;
    font-size:14px; letter-spacing:1px; text-decoration:none;
    transition:background 0.2s; flex-shrink:0;
}
.nav-login:hover { background:var(--gold-light); }

/* ══ SLIDER — VERTIKAL ══ */
.slider-luar { width:100%; height:100vh; overflow:hidden; position:relative; }
.slider-dalam {
    display:flex;
    flex-direction:row;
    height:100%;
    width:500%; /* 5 slide x 100% */
    transition:transform 0.85s cubic-bezier(0.22,0.61,0.36,1);
    will-change:transform;
    backface-visibility:hidden;
    transform:translate3d(0,0,0);
}
.slide {
    min-width:0;
    width:calc(100% / 5);
    height:100vh;
    position:relative;
    /* konten di dalam bisa scroll vertikal */
    overflow-y:auto;
    overflow-x:hidden;
    display:flex; align-items:flex-start; justify-content:center;
    padding:80px 80px 60px;
    flex-shrink:0;
    background:#0a0700;
    /* custom scrollbar tipis emas */
    scrollbar-width:thin;
    scrollbar-color:var(--gold-border) transparent;
}
.slide::-webkit-scrollbar { width:4px; }
.slide::-webkit-scrollbar-track { background:transparent; }
.slide::-webkit-scrollbar-thumb { background:var(--gold-border); border-radius:2px; }
.slide::-webkit-scrollbar-thumb:hover { background:var(--gold); }

/* foto background */
.slide-bg {
    position:absolute;
    top:0; left:0;
    width:100%;
    min-height:100%;
    height:100%;
    background-size:cover; background-position:center top;
    background-attachment:local;
    filter:brightness(0.28) saturate(0.6);
    transition:filter 1s;
    z-index:0;
    pointer-events:none;
}
.slide.aktif .slide-bg { filter:brightness(0.32) saturate(0.7); }
.slide::after {
    content:''; position:absolute; inset:0; z-index:1;
    background:linear-gradient(160deg, rgba(8,6,0,0.7) 0%, rgba(0,0,0,0.3) 50%, rgba(8,6,0,0.75) 100%);
}

.s1 .slide-bg { background-image:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1600&q=80'); }
.s2 .slide-bg { background-image:url('https://images.unsplash.com/photo-1526506118085-60ce8714f8c5?w=1600&q=80'); }
.s3 .slide-bg { background-image:url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?w=1600&q=80'); }
.s4 .slide-bg { background-image:url('https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=1600&q=80'); }
.s5 .slide-bg { background-image:url('https://images.unsplash.com/photo-1517963879433-6ad2b056d712?w=1600&q=80'); }

/* isi slide */
.isi { position:relative; z-index:2; width:100%; max-width:1100px; min-height:100%; padding-bottom:20px; }

/* tag kecil atas */
.tag {
    display:inline-flex; align-items:center; gap:8px;
    background:var(--gold-dim); border:1px solid var(--gold-border);
    color:var(--gold); padding:5px 16px; border-radius:3px;
    font-family:'Barlow Condensed', sans-serif; font-size:12px;
    font-weight:700; letter-spacing:2px; text-transform:uppercase;
    margin-bottom:16px;
}
.judul {
    font-family:'Barlow Condensed', sans-serif; font-weight:900;
    font-size:clamp(44px, 5.5vw, 72px); line-height:1.0;
    letter-spacing:1px; margin-bottom:14px;
    text-transform:uppercase;
    text-shadow:0 4px 24px rgba(0,0,0,0.6);
}
.judul em { color:var(--gold); font-style:normal; }

.judul-dalam {
    font-family:'Barlow Condensed', sans-serif; font-weight:900;
    font-size:clamp(32px, 4vw, 52px); line-height:1.1;
    letter-spacing:1px; margin-bottom:10px; text-transform:uppercase;
}
.judul-dalam em { color:var(--gold); font-style:normal; }

.sub {
    color:var(--muted); font-size:15px; line-height:1.7;
    max-width:560px; margin-bottom:28px; font-weight:400;
}
.garis { width:48px; height:2px; background:var(--gold); margin:14px 0 20px; border-radius:1px; }

.grup-tombol { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:32px; }
.btn-utama {
    background:var(--gold); color:#000;
    padding:12px 28px; border-radius:4px;
    font-family:'Barlow Condensed', sans-serif; font-weight:800;
    font-size:15px; letter-spacing:1px; text-decoration:none;
    transition:all 0.2s; cursor:pointer; border:none;
}
.btn-utama:hover { background:var(--gold-light); transform:translateY(-1px); }
.btn-kosong {
    background:transparent; color:#fff;
    padding:12px 28px; border-radius:4px;
    font-family:'Barlow Condensed', sans-serif; font-weight:700;
    font-size:15px; letter-spacing:1px; text-decoration:none;
    border:1.5px solid rgba(255,255,255,0.25); transition:all 0.2s;
}
.btn-kosong:hover { border-color:var(--gold); color:var(--gold); }

/* ══ STATISTIK HERO ══ */
.stat-row { display:flex; gap:36px; flex-wrap:wrap; }
.stat { border-left:2px solid var(--gold); padding-left:16px; }
.stat-angka {
    font-family:'Barlow Condensed', sans-serif; font-weight:900;
    font-size:38px; color:var(--gold); line-height:1;
}
.stat-label { font-size:13px; color:var(--muted); margin-top:4px; font-weight:500; }

.dua-kolom { display:grid; grid-template-columns:1fr 1fr; gap:60px; align-items:center; width:100%; }

/* ══ GRID FASILITAS ══ */
.grid-fas { display:grid; grid-template-columns:repeat(3,1fr); gap:12px; }
.kartu-fas {
    background:var(--glass); border:1px solid var(--glass-border);
    border-radius:8px; padding:20px 16px;
    transition:all 0.3s; cursor:default;
}
.kartu-fas:hover { border-color:var(--gold-border); background:var(--gold-dim); }
.ikon-fas { font-size:26px; margin-bottom:10px; }
.kartu-fas h4 { font-weight:700; font-size:14px; margin-bottom:5px; }
.kartu-fas p { color:var(--muted); font-size:12px; line-height:1.5; }

/* ══ GRID PRODUK ══ */
.grid-produk { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; }
.kartu-produk {
    background:rgba(255,255,255,0.03); border:1px solid var(--glass-border);
    border-radius:10px; overflow:hidden; transition:all 0.3s;
}
.kartu-produk:hover { border-color:var(--gold-border); transform:translateY(-3px); box-shadow:0 8px 20px rgba(0,0,0,0.4); }
.kartu-produk:hover .img-produk img { transform:scale(1.06); }
.img-produk {
    height:90px; background:#08060a;
    display:flex; align-items:center; justify-content:center;
    border-bottom:1px solid var(--glass-border); overflow:hidden;
    position:relative; padding:8px;
}
.img-produk img {
    width:100%; height:100%; object-fit:contain; display:block;
    filter:brightness(0.95);
    opacity:0.95;
    transition:all 0.4s;
}
.kartu-produk:hover .img-produk img { filter:brightness(1); opacity:1; }
.img-produk::after {
    content:''; position:absolute; inset:0;
    background:radial-gradient(circle, transparent 40%, rgba(8,6,0,0.5) 100%);
    pointer-events:none;
}
.img-produk i { font-size:30px; color:var(--gold); opacity:0.5; }
.body-produk { padding:8px 10px; text-align:center; }
.body-produk h4 { font-weight:700; font-size:12px; margin:0; color:#fff; }
.body-produk p { color:var(--muted); font-size:11px; margin-bottom:8px; }
.harga { color:var(--gold); font-family:'Barlow Condensed', sans-serif; font-weight:800; font-size:16px; }

/* ══ PAKET ══ */
.grid-paket { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
.kartu-paket {
    background:var(--glass); border:1px solid var(--glass-border);
    border-radius:10px; padding:24px 20px; position:relative; transition:all 0.3s;
}
.kartu-paket.unggulan { border-color:var(--gold); background:rgba(201,168,76,0.06); }
.kartu-paket:hover { transform:translateY(-3px); }
.badge-unggulan {
    position:absolute; top:-11px; left:50%; transform:translateX(-50%);
    background:var(--gold); color:#000; padding:3px 14px; border-radius:3px;
    font-family:'Barlow Condensed', sans-serif; font-size:11px; font-weight:800;
    letter-spacing:1px; white-space:nowrap;
}
.nama-paket { font-family:'Barlow Condensed', sans-serif; font-weight:800; font-size:20px; margin-bottom:6px; letter-spacing:1px; }
.harga-paket { font-family:'Barlow Condensed', sans-serif; font-weight:900; font-size:28px; color:var(--gold); }
.harga-paket small { font-size:13px; color:var(--muted); font-weight:400; font-family:'Barlow',sans-serif; }
.garis-tipis { height:1px; background:var(--glass-border); margin:14px 0; }
.fitur-list { list-style:none; }
.fitur-list li { font-size:13px; color:rgba(255,255,255,0.65); padding:4px 0; display:flex; align-items:center; gap:8px; }
.fitur-list li i { color:var(--gold); font-size:11px; }

/* ══ JADWAL ══ */
.grid-jadwal { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; }
.item-jadwal {
    background:var(--glass); border:1px solid var(--glass-border);
    border-radius:8px; padding:14px 16px; display:flex; align-items:center; gap:14px;
    transition:all 0.3s;
}
.item-jadwal:hover { border-color:var(--gold-border); }
.kotak-jam {
    background:var(--gold-dim); border:1px solid var(--gold-border);
    border-radius:6px; padding:8px 10px; text-align:center; flex-shrink:0;
}
.kotak-jam .jam { font-family:'Barlow Condensed', sans-serif; font-weight:900; font-size:15px; color:var(--gold); }
.kotak-jam .hari { font-size:9px; color:var(--muted); margin-top:1px; }
.info-jadwal h4 { font-weight:700; font-size:13px; margin-bottom:2px; }
.info-jadwal p { color:var(--muted); font-size:11px; }
.level-badge { display:inline-block; background:var(--gold-dim); color:var(--gold); padding:2px 8px; border-radius:2px; font-size:10px; font-weight:700; letter-spacing:0.5px; margin-top:4px; }

/* ══ TESTIMONI ══ */
.grid-testi { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; }
.kartu-testi {
    background:var(--glass); border:1px solid var(--glass-border);
    border-radius:10px; padding:22px; transition:all 0.3s;
}
.kartu-testi:hover { border-color:var(--gold-border); }
.bintang { color:var(--gold); font-size:13px; margin-bottom:10px; letter-spacing:2px; }
.isi-testi { color:rgba(255,255,255,0.65); font-size:13px; line-height:1.7; margin-bottom:16px; font-style:italic; }
.penulis { display:flex; align-items:center; gap:10px; }
.avatar {
    width:36px; height:36px; border-radius:50%;
    background:linear-gradient(135deg, #8a6a10, var(--gold));
    display:flex; align-items:center; justify-content:center;
    font-weight:800; color:#000; font-size:14px; font-family:'Barlow Condensed',sans-serif;
}
.penulis h5 { font-weight:700; font-size:13px; }
.penulis p { font-size:11px; color:var(--muted); }

/* ══ LOKASI ══ */
.grid-lokasi { display:grid; grid-template-columns:1fr 1.2fr; gap:40px; align-items:start; width:100%; }
.baris-info { display:flex; gap:14px; margin-bottom:18px; align-items:flex-start; }
.ikon-info {
    width:38px; height:38px; border-radius:6px; flex-shrink:0;
    background:var(--gold-dim); border:1px solid var(--gold-border);
    display:flex; align-items:center; justify-content:center;
    color:var(--gold); font-size:14px;
}
.baris-info h4 { font-weight:700; font-size:14px; margin-bottom:3px; font-family:'Barlow Condensed',sans-serif; letter-spacing:0.5px; }
.baris-info p { color:var(--muted); font-size:13px; line-height:1.6; }
.kotak-peta { position:relative; display:block; border-radius:10px; overflow:hidden; border:1px solid var(--gold-border); height:280px; cursor:pointer; }
.kotak-peta iframe { width:100%; height:100%; border:none; filter:grayscale(90%) invert(88%) contrast(1.1); }
.peta-overlay {
    position:absolute; left:50%; bottom:16px; transform:translateX(-50%);
    background:var(--gold); color:#000; font-weight:700; font-size:12px;
    padding:8px 16px; border-radius:30px; display:flex; align-items:center; gap:6px;
    box-shadow:0 4px 14px rgba(0,0,0,0.4); transition:transform 0.2s;
}
.kotak-peta:hover .peta-overlay { transform:translateX(-50%) scale(1.05); }

/* ══ PANAH — kiri / kanan ══ */
.panah {
    position:fixed; top:50%; transform:translateY(-50%); z-index:998;
    background:rgba(201,168,76,0.1); border:1px solid var(--gold-border);
    color:var(--gold); width:44px; height:44px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    cursor:pointer; transition:all 0.3s; font-size:16px;
    backdrop-filter:blur(8px);
}
.panah:hover { background:var(--gold); color:#000; }
.panah-kiri  { left:16px; }
.panah-kanan { right:16px; }

/* ══ BAR BAWAH — DOT INDIKATOR ══ */
.bar-bawah {
    position:fixed; bottom:0; left:0; width:100%; height:44px; z-index:998;
    background:linear-gradient(to top, rgba(8,8,8,0.8) 0%, rgba(8,8,8,0.25) 70%, transparent 100%);
    backdrop-filter:blur(3px);
    border-top:1px solid rgba(201,168,76,0.08);
    display:flex; align-items:center; justify-content:center; gap:10px;
}

/* dot / garis indikator */
.dot-indikator {
    width:24px; height:3px; border-radius:2px;
    background:rgba(255,255,255,0.18);
    cursor:pointer;
    transition:all 0.3s ease;
    flex-shrink:0;
}
.dot-indikator:hover { background:rgba(201,168,76,0.5); }
.dot-indikator.aktif {
    width:40px; /* lebih panjang saat aktif */
    background:var(--gold);
    box-shadow:0 0 8px rgba(201,168,76,0.5);
}

/* label pojok kanan bawah */
.label-pojok {
    position:fixed; bottom:10px; right:20px; z-index:999;
    font-family:'Barlow Condensed', sans-serif; font-size:13px;
    font-weight:700; color:var(--muted); letter-spacing:1px;
}
.label-pojok span { color:var(--gold); }

/* animasi masuk */
@keyframes fadeUp { from { opacity:0; transform:translateY(22px); } to { opacity:1; transform:translateY(0); } }
.isi { animation:fadeUp 0.6s ease both; }

/* ══ HAMBURGER BUTTON (mobile) ══ */
.nav-ham {
    display:none; flex-direction:column; gap:5px;
    background:none; border:none; cursor:pointer; padding:6px; border-radius:6px;
}
.nav-ham span { display:block; width:22px; height:2px; background:#fff; border-radius:2px; transition:all 0.3s; }
.nav-ham.open span:nth-child(1) { transform:translateY(7px) rotate(45deg); }
.nav-ham.open span:nth-child(2) { opacity:0; }
.nav-ham.open span:nth-child(3) { transform:translateY(-7px) rotate(-45deg); }

/* ══ MOBILE NAV DRAWER ══ */
.nav-drawer {
    display:none; position:fixed; top:64px; left:0; right:0;
    background:rgba(8,8,8,0.97); z-index:998;
    border-bottom:1px solid var(--gold-border);
    backdrop-filter:blur(12px);
    flex-direction:column; gap:2px; padding:10px 0 16px;
    transform:translateY(-10px); opacity:0;
    transition:all 0.25s ease;
    pointer-events:none;
}
.nav-drawer.buka {
    display:flex; opacity:1; transform:translateY(0); pointer-events:all;
}
.nav-drawer .nav-item {
    padding:13px 24px; font-size:15px; border-radius:0;
    border-left:3px solid transparent;
}
.nav-drawer .nav-item.aktif { border-left-color:var(--gold); }
.nav-drawer .nav-login-mobile {
    margin:10px 24px 0;
    background:var(--gold); color:#000; padding:12px;
    border-radius:5px; font-family:'Barlow Condensed',sans-serif;
    font-weight:800; font-size:15px; letter-spacing:1px;
    text-align:center; text-decoration:none; display:block;
}

/* ══ RESPONSIVE: TABLET (max 1024px) ══ */
@media (max-width:1024px) {
    .slide { padding:80px 40px 60px; }
    .dua-kolom { gap:32px; }
    .grid-fas { grid-template-columns:repeat(2,1fr); }
    .grid-produk { grid-template-columns:repeat(2,1fr); }
    .grid-paket { grid-template-columns:repeat(2,1fr); }
    .grid-testi { grid-template-columns:repeat(2,1fr); }
    .grid-lokasi { grid-template-columns:1fr; gap:24px; }
    .kotak-peta { height:220px; }
}

/* ══ RESPONSIVE: MOBILE (max 768px) ══ */
@media (max-width:768px) {
    /* navbar */
    nav { padding:0 16px; height:56px; }
    .nav-brand { font-size:17px; letter-spacing:1px; }
    .nav-menu { display:none !important; }
    .nav-login { display:none; }
    .nav-ham { display:flex; }

    /* panah tetap tampil di mobile (diperkecil) — swipe tetap bisa dipakai juga */
    .panah { width:34px; height:34px; font-size:13px; }
    .panah-kiri  { left:8px; }
    .panah-kanan { right:8px; }

    /* label pojok */
    .label-pojok { bottom:50px; right:14px; font-size:11px; }

    /* bar bawah */
    .bar-bawah { height:40px; }
    .dot-indikator { width:18px; }
    .dot-indikator.aktif { width:30px; }

    /* slide padding */
    .slide { padding:70px 16px 56px; }

    /* layout */
    .dua-kolom { grid-template-columns:1fr; gap:20px; }
    .stat-row { flex-direction:row !important; flex-wrap:wrap; gap:16px; }
    .stat { border-left:none; border-top:2px solid var(--gold); padding:10px 0 0; min-width:80px; }
    .stat-angka { font-size:28px; }

    .judul { font-size:clamp(32px, 9vw, 48px) !important; }
    .judul-dalam { font-size:clamp(26px, 7vw, 38px) !important; }
    .sub { font-size:13px; margin-bottom:20px; }
    .tag { font-size:10px; padding:4px 12px; }

    /* grid semua jadi 1 kolom */
    .grid-fas { grid-template-columns:1fr 1fr; gap:8px; }
    .kartu-fas { padding:14px 12px; }
    .ikon-fas { font-size:20px; margin-bottom:6px; }
    .kartu-fas h4 { font-size:12px; }
    .kartu-fas p { font-size:11px; }

    .grid-produk { grid-template-columns:1fr 1fr; gap:8px; }
    .img-produk { height:75px; }
    .body-produk { padding:6px 8px; }
    .body-produk h4 { font-size:11px; }

    .grid-paket { grid-template-columns:1fr; gap:14px; max-width:360px; }
    .kartu-paket { padding:18px 16px; }

    .grid-jadwal { grid-template-columns:1fr; gap:8px; }

    .grid-testi { grid-template-columns:1fr; gap:10px; }
    .kartu-testi { padding:16px; }
    .isi-testi { font-size:12px; }

    .grid-lokasi { grid-template-columns:1fr; gap:16px; }
    .kotak-peta { height:180px; }
    .baris-info { gap:10px; margin-bottom:12px; }
    .baris-info h4 { font-size:13px; }
    .baris-info p { font-size:12px; }

    .grup-tombol { gap:8px; }
    .btn-utama, .btn-kosong { padding:10px 20px; font-size:14px; }
}

/* ══ RESPONSIVE: SMALL MOBILE (max 480px) ══ */
@media (max-width:480px) {
    .grid-fas { grid-template-columns:1fr; }
    .grid-produk { grid-template-columns:1fr 1fr; }
    .slide { padding:64px 12px 50px; }
    .judul { font-size:clamp(28px, 10vw, 40px) !important; }
    .stat-row { gap:12px; }
    .stat-angka { font-size:24px; }
    .grup-tombol { flex-direction:column; }
    .btn-utama, .btn-kosong { text-align:center; }
}

</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="nav-brand">NAZRIELL.<em>A</em> FITNESS</div>
    <div class="nav-menu" id="navMenu"></div>
    <div style="display:flex;align-items:center;gap:12px;">
        <a href="<?= base_url('index.php/Auth') ?>" class="nav-login">STAFF LOGIN</a>
        <button class="nav-ham" id="navHam" onclick="toggleDrawer()" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>
<!-- MOBILE DRAWER -->
<div class="nav-drawer" id="navDrawer"></div>

<!-- SLIDER — vertikal -->
<div class="slider-luar">
    <div class="slider-dalam" id="slider">

        <!-- SLIDE 1: BERANDA -->
        <div class="slide s1">
            <div class="slide-bg"></div>
            <div class="isi">
                <div class="dua-kolom">
                    <div>
                        <div class="tag">⚡ Premium Gym — Kabupaten Probolinggo</div>
                        <h1 class="judul">Bentuk Tubuh<br>Terbaik<br><em>Versi Kamu</em></h1>
                        <div class="garis"></div>
                        <p class="sub">Fasilitas lengkap, pelatih profesional, dan komunitas yang suportif. Mulai perjalanan fitness-mu hari ini.</p>
                        <div class="grup-tombol">
                            <a href="#" onclick="goTo(2)" class="btn-utama">LIHAT LAYANAN</a>
                            <a href="#" onclick="goTo(1)" class="btn-kosong">LOKASI KAMI</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SLIDE 2: LOKASI -->
        <div class="slide s2">
            <div class="slide-bg"></div>
            <div class="isi">
                <div class="tag">Lokasi</div>
                <h2 class="judul-dalam">Temukan <em>Kami</em></h2>
                <div class="garis"></div>
                <div class="grid-lokasi">
                    <div>
                        <div class="baris-info">
                            <div class="ikon-info"><i class="fas fa-map-marker-alt"></i></div>
                            <div><h4>ALAMAT</h4><p>Krajan II, Jorongan, Kecamatan Leces<br> Kabupaten Probolinggo, Jawa Timur</p></div>
                        </div>
                        <div class="baris-info">
                            <div class="ikon-info"><i class="fas fa-clock"></i></div>
                            <div><h4>JAM BUKA</h4><p>Senin-Sabtu: 06.00–21.00 WIB<br>Minggu: 06.00–12.00 WIB</p></div>
                        </div>
                        <div class="baris-info">
                            <div class="ikon-info"><i class="fas fa-phone"></i></div>
                            <div><h4>TELEPON / WA</h4><p>+62 896-016-247-47</p></div>
                        </div>
                    </div>
                    <a class="kotak-peta" href="https://www.google.com/maps/search/?api=1&query=Krajan+II%2C+Jorongan%2C+Kecamatan+Leces%2C+Kabupaten+Probolinggo%2C+Jawa+Timur" target="_blank" rel="noopener" title="Buka lokasi di Google Maps">
                        <iframe src="https://maps.google.com/maps?q=Krajan%20II%2C%20Jorongan%2C%20Kecamatan%20Leces%2C%20Kabupaten%20Probolinggo%2C%20Jawa%20Timur&output=embed" allowfullscreen="" loading="lazy" style="pointer-events:none;"></iframe>
                        <div class="peta-overlay"><i class="fas fa-map-marker-alt"></i> Buka di Google Maps</div>
                    </a>
                </div>
            </div>
        </div>

        <!-- SLIDE 3: LAYANAN -->
        <div class="slide s3">
            <div class="slide-bg"></div>
            <div class="isi">
                <div class="tag">Membership</div>
                <h2 class="judul-dalam">Pilih <em>Paket</em> Kamu</h2>
                <div class="garis"></div>
                <p class="sub" style="margin-bottom:20px;">Harga terjangkau, fasilitas premium. Investasi terbaik untuk kesehatanmu.</p>
                <div class="grid-paket">
                    <?php if (empty($layanan_list)): ?>
                        <p class="sub" style="grid-column:1/-1; text-align:center; opacity:0.6;">Belum ada layanan tersedia.</p>
                    <?php else: foreach ($layanan_list as $l):
                        $nm   = strtolower($l->nm_produk);
                        $is_harian  = strpos($nm, 'harian') !== false;
                        $is_2bulan  = strpos($nm, '2 bulan') !== false || strpos($nm, '2bulan') !== false;
                        $unggulan   = $is_2bulan;
                    ?>
                    <div class="kartu-paket <?= $unggulan ? 'unggulan' : '' ?>">
                        <?php if ($unggulan): ?>
                        <div class="badge-unggulan">★ TERPOPULER</div>
                        <?php endif; ?>
                        <div class="nama-paket"><?= htmlspecialchars(strtoupper($l->nm_produk)) ?></div>
                        <div class="harga-paket">Rp <?= number_format($l->harga_jual, 0, ',', '.') ?>
                            <small>/ <?= $is_harian ? 'hari' : ($is_2bulan ? '2 bln' : 'bulan') ?></small>
                        </div>
                        <div class="garis-tipis"></div>
                        <ul class="fitur-list">
                            <?php if ($is_harian): ?>
                                <li><i class="fas fa-check"></i> Akses gym bebas</li>
                                <li><i class="fas fa-check"></i> Locker & shower</li>
                                <li><i class="fas fa-check"></i> WiFi gratis</li>
                            <?php elseif ($is_2bulan): ?>
                                <li><i class="fas fa-check"></i> Akses gym bebas</li>
                                <li><i class="fas fa-check"></i> Locker & shower</li>
                                <li><i class="fas fa-check"></i> WiFi gratis</li>
                                <li><i class="fas fa-check"></i> Akses semua kelas</li>
                                <li><i class="fas fa-check"></i> Diskon 10%</li>
                            <?php else: ?>
                                <li><i class="fas fa-check"></i> Akses gym bebas</li>
                                <li><i class="fas fa-check"></i> Locker & shower</li>
                                <li><i class="fas fa-check"></i> WiFi gratis</li>
                                <li><i class="fas fa-check"></i> Akses semua kelas</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>

        <!-- SLIDE 4: FASILITAS -->
        <div class="slide s4">
            <div class="slide-bg"></div>
            <div class="isi">
                <div class="tag">Fasilitas</div>
                <h2 class="judul-dalam">Fasilitas <em>Premium</em> Kami</h2>
                <div class="garis"></div>
                <p class="sub" style="margin-bottom:20px;">Semua yang kamu butuhkan untuk latihan optimal tersedia di sini.</p>
                <div class="grid-fas">
                    <div class="kartu-fas"><div class="ikon-fas">🏋️</div><h4>Alat Angkat Beban</h4><p>Berbagai alat modern untuk latihan otot dan kekuatan tubuh</p></div>
                    <div class="kartu-fas"><div class="ikon-fas">🚴</div><h4>Alat Kardio (Bakar Kalori)</h4><p>Treadmill, sepeda statis, dan alat lari untuk membakar lemak</p></div>
                    <div class="kartu-fas"><div class="ikon-fas">🥊</div><h4>Latihan Fungsional</h4><p>Alat bantu latihan bebas seperti TRX untuk melatih seluruh tubuh</p></div>
                    <div class="kartu-fas"><div class="ikon-fas">🧘</div><h4>Ruang Yoga & Peregangan</h4><p>Ruang tenang untuk yoga, pilates, dan peregangan otot</p></div>
                    <div class="kartu-fas"><div class="ikon-fas">🚿</div><h4>Loker & Kamar Mandi</h4><p>Tempat ganti baju dan kamar mandi yang bersih dan nyaman</p></div>
                    <div class="kartu-fas"><div class="ikon-fas">📶</div><h4>WiFi Gratis</h4><p>Internet cepat tersedia di seluruh area gym</p></div>
                </div>
            </div>
        </div>

        <!-- SLIDE 5: PRODUK -->
        <div class="slide s5">
            <div class="slide-bg"></div>
            <div class="isi">
                <div class="tag">Produk</div>
                <h2 class="judul-dalam">Produk <em>Tersedia</em></h2>
                <div class="garis"></div>
                <p class="sub" style="margin-bottom:20px;">Suplemen & perlengkapan fitness berkualitas tersedia di gym kami.</p>
                <div class="grid-produk">
                    <?php if (empty($produk_list)): ?>
                        <p class="sub" style="grid-column:1/-1; text-align:center; opacity:0.6;">Belum ada produk tersedia.</p>
                    <?php else: foreach ($produk_list as $p): ?>
                    <div class="kartu-produk">
                        <div class="img-produk">
                            <?php if (!empty($p->foto)): ?>
                                <img src="<?= base_url('assets/img/produk/' . $p->foto) ?>" alt="<?= htmlspecialchars($p->nm_produk) ?>" loading="lazy">
                            <?php else: ?>
                                <i class="fas fa-box"></i>
                            <?php endif; ?>
                        </div>
                        <div class="body-produk">
                            <h4><?= htmlspecialchars($p->nm_produk) ?></h4>
                        </div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>



    </div>
</div>

<!-- PANAH KIRI / KANAN -->
<div class="panah panah-kiri"  onclick="geser(-1)"><i class="fas fa-chevron-left"></i></div>
<div class="panah panah-kanan" onclick="geser(1)"><i class="fas fa-chevron-right"></i></div>

<!-- BAR BAWAH — DOT INDIKATOR -->
<div class="bar-bawah" id="barBawah"></div>

<!-- LABEL POJOK -->
<div class="label-pojok"><span id="nomorAktif">01</span> / 05</div>

<script>
const SLIDES = ['Beranda','Lokasi','Layanan','Fasilitas','Produk'];
const TOTAL  = SLIDES.length;
let aktif = 0;
let sedangGeser = false; // throttle biar tidak double-fire

const slider   = document.getElementById('slider');
const navMenu  = document.getElementById('navMenu');
const barBawah = document.getElementById('barBawah');
const nomorEl  = document.getElementById('nomorAktif');

// ── Build navbar atas (nama halaman) ──
SLIDES.forEach((nama, i) => {
    const a = document.createElement('div');
    a.className = 'nav-item' + (i===0?' aktif':'');
    a.textContent = nama;
    a.onclick = () => goTo(i);
    navMenu.appendChild(a);
});

// ── Build bar bawah (dot/garis indikator) ──
SLIDES.forEach((_, i) => {
    const d = document.createElement('div');
    d.className = 'dot-indikator' + (i===0?' aktif':'');
    d.title = SLIDES[i]; // tooltip saat hover
    d.onclick = () => goTo(i);
    barBawah.appendChild(d);
});

// ── Samakan tinggi background dengan tinggi konten (biar ga kepotong kalau kartu nambah) ──
function syncTinggiBg() {
    document.querySelectorAll('.slide').forEach(slide => {
        const bg = slide.querySelector('.slide-bg');
        if (bg) bg.style.height = Math.max(slide.scrollHeight, window.innerHeight) + 'px';
    });
}
window.addEventListener('load', syncTinggiBg);
window.addEventListener('resize', syncTinggiBg);

// ── Fungsi tampilkan slide ──
function tampilkan(idx) {
    aktif = (idx + TOTAL) % TOTAL;

    // gerak horizontal
    slider.style.transform = `translate3d(-${aktif * (100 / TOTAL)}%, 0, 0)`;

    // update navbar atas + drawer
    document.querySelectorAll('.nav-item').forEach((el,i) =>
        el.classList.toggle('aktif', i===aktif));

    // update dot bawah
    document.querySelectorAll('.dot-indikator').forEach((el,i) =>
        el.classList.toggle('aktif', i===aktif));

    nomorEl.textContent = String(aktif+1).padStart(2,'0');

    // reset animasi fadeUp (pakai requestAnimationFrame agar tidak ganggu transisi geser)
    requestAnimationFrame(() => {
        document.querySelectorAll('.isi').forEach(el => {
            el.style.animation = 'none';
            void el.offsetHeight;
            el.style.animation = '';
        });
        syncTinggiBg();
    });

    // throttle: blokir input selama durasi transisi
    sedangGeser = true;
    setTimeout(() => { sedangGeser = false; }, 850);
}

function geser(arah) {
    if (sedangGeser) return;
    tampilkan(aktif + arah);
}

function goTo(idx) {
    if (sedangGeser) return;
    tampilkan(idx);
}

// ── Keyboard: ArrowLeft / ArrowRight ──
document.addEventListener('keydown', e => {
    if (e.key === 'ArrowRight') geser(1);
    if (e.key === 'ArrowLeft')  geser(-1);
});

// ── Swipe horizontal (touch) ──
let txStart = 0;
document.addEventListener('touchstart', e => { txStart = e.touches[0].clientX; });
document.addEventListener('touchend', e => {
    const dx = txStart - e.changedTouches[0].clientX;
    // hanya geser slide kalau swipe horizontal cukup jauh
    if (Math.abs(dx) > 50) geser(dx > 0 ? 1 : -1);
});

// TIDAK ada auto-slide — slider hanya bergerak atas permintaan user

// ── Build mobile drawer ──
const drawer = document.getElementById('navDrawer');
const ham    = document.getElementById('navHam');
SLIDES.forEach((nama, i) => {
    const a = document.createElement('div');
    a.className = 'nav-item' + (i===0?' aktif':'');
    a.textContent = nama;
    a.onclick = () => { goTo(i); tutupDrawer(); };
    drawer.appendChild(a);
});
const loginMobile = document.createElement('a');
loginMobile.href = '<?= base_url("index.php/Auth") ?>';
loginMobile.className = 'nav-login-mobile';
loginMobile.textContent = 'STAFF LOGIN';
drawer.appendChild(loginMobile);

function toggleDrawer() {
    drawer.classList.toggle('buka');
    ham.classList.toggle('open');
}
function tutupDrawer() {
    drawer.classList.remove('buka');
    ham.classList.remove('open');
}

// Update aktif di drawer saat slide berubah
const origTampilkan = tampilkan;
// Patch nav-item update agar drawer ikut update
const origTampilkanFn = window.tampilkan;

// ── Star Rating Interaktif ──
(function() {
    const stars = document.querySelectorAll('#starRating span');
    const ratingInput = document.getElementById('ratingVal');
    if (!stars.length) return;

    let selectedRating = 5;

    function setStars(val, isSelected) {
        stars.forEach((s, i) => {
            s.style.color = i < val ? 'var(--gold)' : 'rgba(255,255,255,0.2)';
        });
        if (isSelected) {
            selectedRating = val;
            ratingInput.value = val;
        }
    }

    // Default: 5 bintang
    setStars(5, true);

    stars.forEach((star, idx) => {
        star.addEventListener('mouseenter', () => setStars(idx + 1, false));
        star.addEventListener('mouseleave', () => setStars(selectedRating, false));
        star.addEventListener('click', () => setStars(idx + 1, true));
    });
})();
</script>
</body>
</html>