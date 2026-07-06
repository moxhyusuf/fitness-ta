<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Struk — <?= htmlspecialchars($header->kd_transaksi ?? '') ?></title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body {
    font-family: 'Courier New', Courier, monospace;
    font-size: 12px;
    background: #f0f0f0;
    display: flex;
    justify-content: center;
    padding: 20px;
}
.struk {
    background: #fff;
    width: 300px;
    padding: 16px 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,.15);
}
.struk-center { text-align: center; }
.toko-nama { font-size: 15px; font-weight: 700; letter-spacing: 1px; }
.toko-sub  { font-size: 11px; color: #555; margin-top: 2px; }
.garis-solid  { border: none; border-top: 2px solid #222; margin: 8px 0; }
.garis-dashed { border: none; border-top: 1px dashed #888; margin: 8px 0; }

.info-row { display:flex; justify-content:space-between; margin:3px 0; font-size:11px; }
.info-row span:first-child { color:#555; }
.info-row span:last-child  { font-weight:700; text-align:right; max-width:60%; }

table.item-tabel { width:100%; border-collapse:collapse; margin:4px 0; }
table.item-tabel td { padding:3px 0; font-size:11px; vertical-align:top; }
table.item-tabel td:last-child { text-align:right; white-space:nowrap; }
.item-nama  { font-weight:700; }
.item-detail{ color:#555; font-size:10px; }

.total-baris { display:flex; justify-content:space-between; font-size:13px; font-weight:900; margin:4px 0; }
.footer-text { font-size:10px; color:#666; text-align:center; margin-top:8px; line-height:1.6; }

/* ── Tombol cetak ── */
.print-actions {
    width:300px;
    display:flex;
    gap:8px;
    margin-bottom:14px;
}
.btn-print {
    flex:1; padding:10px;
    background:#1a1a1a; color:#fff;
    border:none; border-radius:8px;
    font-family:'Courier New',monospace;
    font-size:13px; font-weight:700;
    cursor:pointer; transition:opacity .2s;
}
.btn-print:hover { opacity:.85; }
.btn-close {
    flex:1; padding:10px;
    background:#eee; color:#333;
    border:none; border-radius:8px;
    font-family:'Courier New',monospace;
    font-size:13px; font-weight:700;
    cursor:pointer; transition:background .2s;
}
.btn-close:hover { background:#ddd; }

@media print {
    body { background:#fff; padding:0; }
    .print-actions { display:none; }
    .struk { box-shadow:none; width:100%; }
}
</style>
</head>
<body>

<div>
    <div class="print-actions">
        <button class="btn-print" onclick="window.print()">🖨 Cetak Struk</button>
        <button class="btn-close" onclick="window.close()">✕ Tutup</button>
    </div>

    <?php if ($header): ?>
    <div class="struk">

        <!-- Header toko -->
        <div class="struk-center">
            <div class="toko-nama">NAZRIELL.A FITNESS</div>
            <div class="toko-sub">Pusat Kebugaran & Kesehatan</div>
        </div>

        <hr class="garis-solid">

        <!-- Info transaksi -->
        <div class="info-row">
            <span>No. Struk</span>
            <span><?= htmlspecialchars($header->kd_transaksi) ?></span>
        </div>
        <div class="info-row">
            <span>Tanggal</span>
            <span><?= date('d/m/Y', strtotime($header->tgl_transaksi)) ?></span>
        </div>
        <div class="info-row">
            <span>Waktu</span>
            <span><?= date('H:i') ?></span>
        </div>
        <div class="info-row">
            <span>Kasir</span>
            <span><?= htmlspecialchars($header->username ?? '-') ?></span>
        </div>
        <?php if ($header->kd_member && $header->kd_member !== '-'): ?>
        <div class="info-row">
            <span>Member</span>
            <span><?= htmlspecialchars($header->kd_member) ?></span>
        </div>
        <?php if (!empty($header->nm_member)): ?>
        <div class="info-row">
            <span>Nama</span>
            <span><?= htmlspecialchars($header->nm_member) ?></span>
        </div>
        <?php endif; ?>
        <?php if (!empty($header->jatuh_tempo) && in_array($header->tipe_transaksi, ['perpanjang','member_baru'])): ?>
        <div class="info-row">
            <span>Aktif s/d</span>
            <span style="font-weight:900;"><?= date('d/m/Y', strtotime($header->jatuh_tempo)) ?></span>
        </div>
        <?php endif; ?>
        <?php endif; ?>

        <hr class="garis-dashed">

        <!-- Items -->
        <table class="item-tabel">
            <tbody>
                <?php foreach ($detail as $d): ?>
                <tr>
                    <td>
                        <div class="item-nama"><?= htmlspecialchars($d->nm_item) ?></div>
                        <div class="item-detail">
                            <?= $d->jumlah ?> x Rp <?= number_format($d->harga_satuan, 0, ',', '.') ?>
                        </div>
                    </td>
                    <td>Rp <?= number_format($d->total, 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <hr class="garis-dashed">

        <!-- Total -->
        <div class="total-baris">
            <span>TOTAL</span>
            <span>Rp <?= number_format($header->total, 0, ',', '.') ?></span>
        </div>

        <hr class="garis-solid">

        <!-- Footer -->
        <div class="footer-text">
            Terima kasih telah berbelanja<br>
            di Nazriell.A Fitness!<br>
            Selamat berolahraga 💪
        </div>

    </div>
    <?php else: ?>
    <div style="text-align:center;padding:40px;color:#999;">
        Data transaksi tidak ditemukan.
    </div>
    <?php endif; ?>
</div>

</body>
</html>