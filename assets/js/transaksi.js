// ===== JAVASCRIPT UNTUK VIEW TRANSAKSI =====
// Letakkan di akhir file transaksi/index.php atau di file script terpisah

// ---- KERANJANG ITEM DENGAN JENIS ----
let keranjang = [];

// Ketika pilih produk
function pilihProduk(el) {
    const id = el.dataset.id;
    const nama = el.dataset.nama;
    const harga = parseInt(el.dataset.harga);
    const jenis = 'produk';  // TAMBAHAN: tandai sebagai produk
    
    el.classList.toggle('terpilih');
    
    if (el.classList.contains('terpilih')) {
        // Tambah ke keranjang
        const item = { id, nama, harga, jenis, jumlah: 1 };
        keranjang.push(item);
    } else {
        // Hapus dari keranjang
        keranjang = keranjang.filter(k => !(k.id === id && k.jenis === 'produk'));
    }
    
    updateKeranjang();
}

// Ketika pilih layanan
function pilihLayanan(el) {
    const id = el.dataset.id;
    const nama = el.dataset.nama;
    const harga = parseInt(el.dataset.harga);
    const tipe = el.dataset.tipe;  // 'member_baru', 'perpanjang', 'layanan_harian'
    const durasi = parseInt(el.dataset.durasi);
    const jenis = 'layanan';  // TAMBAHAN: tandai sebagai layanan
    
    // Kalau perpanjang, harus pilih member dulu
    if (tipe === 'perpanjang') {
        if (!memberTerpilihId) {
            alert('Pilih member terlebih dahulu!');
            return;
        }
    }
    
    // Unselect layanan lain dan clear keranjang layanan
    document.querySelectorAll('.layanan-card').forEach(card => {
        card.classList.remove('terpilih');
    });
    el.classList.add('terpilih');
    
    // Clear keranjang, hanya boleh 1 layanan
    keranjang = [];
    
    // Buat form data khusus untuk layanan
    const item = { 
        id, 
        nama, 
        harga: harga || 0,
        jenis: jenis,  // TAMBAHAN: tandai sebagai layanan
        jumlah: 1,
        tipe_layanan: tipe,
        durasi_bulan: durasi
    };
    
    if (tipe === 'member_baru') {
        // Tampilkan form member baru
        document.getElementById('formMemberBaru').style.display = 'block';
        document.getElementById('wrapDurasiPerpanjang').style.display = 'none';
        document.getElementById('wrapCariMember').style.display = 'none';
        tipeTransaksiAktif = 'member_baru';
    } else if (tipe === 'perpanjang') {
        // Tampilkan daftar durasi
        document.getElementById('wrapDurasiPerpanjang').style.display = 'block';
        document.getElementById('formMemberBaru').style.display = 'none';
        document.getElementById('wrapCariMember').style.display = 'block';
        tipeTransaksiAktif = 'perpanjang';
    } else {
        // layanan_harian
        document.getElementById('formMemberBaru').style.display = 'none';
        document.getElementById('wrapDurasiPerpanjang').style.display = 'none';
        document.getElementById('wrapCariMember').style.display = 'none';
        tipeTransaksiAktif = 'layanan_harian';
    }
    
    keranjang.push(item);
    updateKeranjang();
}

function updateKeranjang() {
    const tbody = document.getElementById('keranjangTbody');
    const totalEl = document.getElementById('grandTotal');
    
    tbody.innerHTML = '';
    let total = 0;
    
    keranjang.forEach((item, idx) => {
        const subtotal = item.jumlah * item.harga;
        total += subtotal;
        
        // Badge jenis untuk visual pembeda
        const badgeJenis = item.jenis === 'layanan' 
            ? '<span class="badge-jenis layanan">Layanan</span>'
            : '<span class="badge-jenis produk">Produk</span>';
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${badgeJenis}</td>
            <td>${htmlEscape(item.nama)}</td>
            <td class="text-right">
                <button class="qty-btn" onclick="kurangiJumlah(${idx})">−</button>
                <span class="qty-display">${item.jumlah}</span>
                <button class="qty-btn" onclick="tambahJumlah(${idx})">+</button>
            </td>
            <td class="text-right">Rp ${formatCurrency(item.harga)}</td>
            <td class="text-right">Rp ${formatCurrency(subtotal)}</td>
            <td class="text-center">
                <button class="btn-hapus" onclick="hapusItem(${idx})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
    
    totalEl.textContent = 'Rp ' + formatCurrency(total);
}

function hapusItem(idx) {
    keranjang.splice(idx, 1);
    
    // Clear layanan selection jika kosong
    if (keranjang.length === 0) {
        document.querySelectorAll('.layanan-card').forEach(el => {
            el.classList.remove('terpilih');
        });
        document.querySelectorAll('.produk-card').forEach(el => {
            el.classList.remove('terpilih');
        });
    }
    
    updateKeranjang();
}

function tambahJumlah(idx) {
    keranjang[idx].jumlah++;
    updateKeranjang();
}

function kurangiJumlah(idx) {
    if (keranjang[idx].jumlah > 1) {
        keranjang[idx].jumlah--;
    }
    updateKeranjang();
}

// ---- SUBMIT TRANSAKSI ----
function submitTransaksi() {
    if (keranjang.length === 0) {
        alert('Keranjang kosong!');
        return;
    }
    
    // Validasi spesifik per tipe
    if (tipeTransaksiAktif === 'member_baru') {
        if (!document.getElementById('inputNamaMember').value) {
            alert('Nama member harus diisi!');
            return;
        }
    } else if (tipeTransaksiAktif === 'perpanjang') {
        if (!memberTerpilihId) {
            alert('Pilih member yang akan diperpanjang!');
            return;
        }
    }
    
    // Format keranjang untuk dikirim
    const itemsToSend = keranjang.map(k => ({
        id: k.id,
        nama: k.nama,
        harga: k.harga,
        jumlah: k.jumlah,
        jenis: k.jenis  // PENTING: kirim jenis untuk ditrack di database
    }));
    
    const formData = new FormData();
    formData.append('items', JSON.stringify(itemsToSend));
    formData.append('tipe_transaksi', tipeTransaksiAktif);
    
    if (tipeTransaksiAktif === 'member_baru') {
        formData.append('nm_member', document.getElementById('inputNamaMember').value);
        formData.append('jns_kelamin', document.getElementById('selectJK').value);
        formData.append('no_hp', document.getElementById('inputHP').value);
        formData.append('alamat', document.getElementById('inputAlamat').value);
        formData.append('durasi_bulan', document.getElementById('selectDurasi').value);
    } else if (tipeTransaksiAktif === 'perpanjang') {
        formData.append('id_member', memberTerpilihId);
        formData.append('durasi_bulan', document.getElementById('selectDurasiPerpanjang').value);
    }
    
    // Append member jika ada
    if (kdMemberTerpilih && kdMemberTerpilih !== '-') {
        formData.append('kd_member', kdMemberTerpilih);
    }
    
    // Submit via fetch
    fetch('<?= base_url("index.php/Transaksi/simpan") ?>', {
        method: 'POST',
        body: formData
    })
    .then(() => {
        // Redirect akan ditangani oleh server
        window.location.href = '<?= base_url("index.php/Transaksi") ?>';
    })
    .catch(err => {
        alert('Error: ' + err);
    });
}

function htmlEscape(str) {
    return str.replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[c]));
}

function formatCurrency(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}