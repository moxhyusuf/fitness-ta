<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Nazriell.A Fitness</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<link rel="stylesheet" href="<?= base_url('assets/css/main.css') . '?v=' . time() ?>">
<style>
/* ══ KHUSUS DASHBOARD ══ */
.banner {
    border-radius:16px; margin-bottom:24px; overflow:hidden;
    position:relative; height:140px;
    background:url('https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=1400&q=80') center/cover no-repeat;
    box-shadow:0 4px 20px rgba(0,0,0,0.15);
}
.banner::before {
    content:''; position:absolute; inset:0;
    background:linear-gradient(90deg, rgba(5,3,0,0.88) 0%, rgba(20,15,0,0.7) 50%, rgba(5,3,0,0.5) 100%);
}
.banner-inner {
    position:relative; z-index:1; height:100%;
    display:flex; align-items:center; justify-content:space-between; padding:0 32px;
}
.banner-kiri h2 { font-size:24px; font-weight:900; color:#fff; margin-bottom:4px; }
.banner-kiri h2 em { color:var(--gold); font-style:normal; }
.banner-kiri p { color:rgba(255,255,255,0.55); font-size:13px; font-weight:500; }
.banner-kanan { text-align:right; }
.banner-kanan .tgl { font-size:30px; font-weight:900; color:var(--gold); line-height:1; }
.banner-kanan .hari { color:rgba(255,255,255,0.45); font-size:12px; margin-top:4px; font-weight:600; letter-spacing:1px; text-transform:uppercase; }

/* Grid 5 kolom untuk card stat */
.grid-stat { display:grid; grid-template-columns:repeat(5,1fr); gap:14px; margin-bottom:24px; }
.kartu-stat {
    background:var(--card); border-radius:14px; padding:20px;
    position:relative; overflow:hidden;
    box-shadow:0 1px 3px rgba(0,0,0,0.07), 0 4px 12px rgba(0,0,0,0.04);
    transition:all 0.25s; border:1px solid var(--border);
}
.kartu-stat:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,0,0,0.1); }
.kartu-stat::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; }
.stat-green::before  { background:linear-gradient(90deg, var(--green), #4ade80); }
.stat-red::before    { background:linear-gradient(90deg, var(--red), #f87171); }
.stat-blue::before   { background:linear-gradient(90deg, var(--blue), #60a5fa); }
.stat-purple::before { background:linear-gradient(90deg, #8b5cf6, #a78bfa); }
.stat-gold::before   { background:linear-gradient(90deg, var(--gold), var(--gold-light)); }
.stat-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; }
.stat-ikon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; }
.ikon-green  { background:var(--green-dim);  color:var(--green); }
.ikon-red    { background:var(--red-dim);    color:var(--red); }
.ikon-blue   { background:var(--blue-dim);   color:var(--blue); }
.ikon-purple { background:rgba(139,92,246,0.12); color:#8b5cf6; }
.ikon-gold   { background:var(--gold-dim);   color:var(--gold); }
.stat-angka  { font-size:28px; font-weight:900; line-height:1; }
.angka-green  { color:var(--green); }
.angka-red    { color:var(--red); }
.angka-blue   { color:var(--blue); }
.angka-purple { color:#8b5cf6; }
.angka-gold   { color:var(--gold); }
.stat-label  { font-size:11px; color:var(--muted); font-weight:600; margin-top:2px; }
.stat-footer {
    margin-top:12px; padding-top:10px; border-top:1px solid var(--border);
    font-size:11px; color:var(--muted); font-weight:600;
    display:flex; align-items:center; gap:5px;
}

.chart-wrap { height:300px; position:relative; }

/* Tombol filter grafik */
.filter-grafik { display:flex; gap:8px; }
.btn-filter {
    padding:6px 16px; border-radius:8px; border:1px solid var(--border);
    background:transparent; font-family:'Nunito',sans-serif; font-size:12px;
    font-weight:700; color:var(--muted); cursor:pointer; transition:all 0.2s;
}
.btn-filter:hover { border-color:var(--gold); color:var(--gold); }
.btn-filter.aktif { background:var(--gold); border-color:var(--gold); color:#fff; }

</style>
</head>
<body>

<?php $this->load->view('templates/sidebar') ?>

<div class="konten">

    <!-- Banner -->
    <div class="banner">
        <div class="banner-inner">
            <div class="banner-kiri">
                <h2>Halo, <em><?= ucfirst($username) ?>!</em></h2>
                <p>Selamat datang di panel manajemen Nazriell.A Fitness</p>
            </div>
            <div class="banner-kanan">
                <div class="tgl"><?= date('d M Y') ?></div>
                <div class="hari"><?= date('l') ?></div>
            </div>
        </div>
    </div>

    <div class="section-label"><i class="fas fa-chart-pie" style="color:var(--gold);"></i> Ringkasan Hari Ini</div>

    <div class="grid-stat">
        <!-- Member Aktif -->
        <div class="kartu-stat stat-green">
            <div class="stat-top">
                <div>
                    <div class="stat-angka angka-green"><?= $total_member_aktif ?></div>
                    <div class="stat-label">Member Aktif</div>
                </div>
                <div class="stat-ikon ikon-green"><i class="fas fa-user-check"></i></div>
            </div>
            <div class="stat-footer"><i class="fas fa-circle" style="color:var(--green);font-size:7px;"></i> Membership berjalan</div>
        </div>

        <!-- Member Tidak Aktif -->
        <div class="kartu-stat stat-red">
            <div class="stat-top">
                <div>
                    <div class="stat-angka angka-red"><?= $total_member_nonaktif ?></div>
                    <div class="stat-label">Member Tidak Aktif</div>
                </div>
                <div class="stat-ikon ikon-red"><i class="fas fa-user-times"></i></div>
            </div>
            <div class="stat-footer"><i class="fas fa-circle" style="color:var(--red);font-size:7px;"></i> Perlu perpanjangan</div>
        </div>

        <!-- Transaksi Layanan Hari Ini -->
        <div class="kartu-stat stat-blue">
            <div class="stat-top">
                <div>
                    <div class="stat-angka angka-blue"><?= $total_transaksi_layanan ?></div>
                    <div class="stat-label">Transaksi Layanan</div>
                </div>
                <div class="stat-ikon ikon-blue"><i class="fas fa-id-card"></i></div>
            </div>
            <div class="stat-footer"><i class="fas fa-circle" style="color:var(--blue);font-size:7px;"></i> Member & harian hari ini</div>
        </div>

        <!-- Transaksi Produk Hari Ini -->
        <div class="kartu-stat stat-purple">
            <div class="stat-top">
                <div>
                    <div class="stat-angka angka-purple"><?= $total_transaksi_produk ?></div>
                    <div class="stat-label">Transaksi Produk</div>
                </div>
                <div class="stat-ikon ikon-purple"><i class="fas fa-box-open"></i></div>
            </div>
            <div class="stat-footer"><i class="fas fa-circle" style="color:#8b5cf6;font-size:7px;"></i> Penjualan produk hari ini</div>
        </div>

        <!-- Kas Hari Ini -->
        <div class="kartu-stat stat-gold">
            <div class="stat-top">
                <div>
                    <div class="stat-angka angka-gold" style="font-size:17px;">Rp <?= number_format($kas_hari_ini,0,',','.') ?></div>
                    <div class="stat-label">Kas Hari Ini</div>
                </div>
                <div class="stat-ikon ikon-gold"><i class="fas fa-money-bill-wave"></i></div>
            </div>
            <div class="stat-footer"><i class="fas fa-circle" style="color:var(--gold);font-size:7px;"></i> Total pendapatan</div>
        </div>
    </div>

    <div class="section-label"><i class="fas fa-chart-line" style="color:var(--gold);"></i> Grafik Transaksi</div>

    <div class="kartu" style="margin-bottom:20px;">
        <div class="kartu-head">
            <h3><i class="fas fa-chart-line"></i> Perkembangan Transaksi Layanan & Produk</h3>
            <div class="filter-grafik">
                <button class="btn-filter aktif" data-filter="minggu">Per Minggu</button>
                <button class="btn-filter" data-filter="bulan">Per Bulan</button>
                <button class="btn-filter" data-filter="tahun">Per Tahun</button>
            </div>
        </div>
        <div class="kartu-body">
            <div class="chart-wrap">
                <canvas id="grafikTransaksi"></canvas>
            </div>
        </div>
    </div>

</div>

<script>
const BASE_URL = '<?= base_url() ?>';
let grafikInstance = null;

function buatGrafik(labels, dataLayanan, dataProduk) {
    const ctx = document.getElementById('grafikTransaksi').getContext('2d');
    if (grafikInstance) grafikInstance.destroy();

    grafikInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    type: 'bar',
                    label: 'Transaksi Layanan',
                    data: dataLayanan,
                    backgroundColor: 'rgba(201,168,76,0.85)',
                    hoverBackgroundColor: '#C9A84C',
                    borderRadius: 6,
                    borderSkipped: false,
                    barPercentage: 0.6,
                    categoryPercentage: 0.7,
                    order: 2,
                },
                {
                    type: 'line',
                    label: 'Transaksi Produk',
                    data: dataProduk,
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139,92,246,0.15)',
                    pointBackgroundColor: '#8b5cf6',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    order: 1,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: { family: 'Nunito', size: 12 },
                        color: '#6b7280',
                        boxWidth: 12,
                        borderRadius: 4,
                        useBorderRadius: true,
                    }
                },
                tooltip: {
                    backgroundColor: '#1a1a1a',
                    titleColor: '#C9A84C',
                    bodyColor: '#e5e7eb',
                    borderColor: 'rgba(201,168,76,0.3)',
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: ctx => '  ' + ctx.dataset.label + ': ' + ctx.parsed.y + ' transaksi'
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Nunito', size: 11 }, color: '#6b7280', maxRotation: 45 }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)', drawBorder: false },
                    ticks: { stepSize: 1, font: { family: 'Nunito', size: 12 }, color: '#6b7280', padding: 6 }
                }
            }
        }
    });
}

// Inisialisasi awal dari PHP
buatGrafik(
    <?= json_encode($label_grafik) ?>,
    <?= json_encode($data_layanan) ?>,
    <?= json_encode($data_produk) ?>
);

// Tombol filter
document.querySelectorAll('.btn-filter').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.btn-filter').forEach(b => b.classList.remove('aktif'));
        this.classList.add('aktif');
        fetch(BASE_URL + 'index.php/Dashboard/grafik_data?filter=' + this.dataset.filter)
            .then(r => r.json())
            .then(res => buatGrafik(res.labels, res.layanan, res.produk));
    });
});
</script>

<?php $this->load->view('templates/scripts') ?>

</body>
</html>