<nav class="navbar">
    <div class="navbar-inner">
        <!-- Brand + Hamburger -->
        <div class="navbar-left">
            <button class="hamburger" id="hamburgerBtn" onclick="toggleMobileMenu()" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <div class="brand-wrap">
                <span class="brand-nama">NAZRIELL.<em>A</em> FITNESS</span>
                <span class="brand-badge"><?= $level === 'owner' ? '👑 Owner' : '🧾 Kasir' ?></span>
            </div>
        </div>

        <!-- Nav Links Desktop -->
        <div class="navbar-links" id="navLinks">
            <a href="<?= base_url('index.php/Dashboard') ?>" class="nav-link <?= ($active_menu==='dashboard')?'aktif':'' ?>">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </a>
            <?php if ($level === 'owner'): ?>
            <div class="nav-divider"></div>
            <a href="<?= base_url('index.php/Produk') ?>" class="nav-link <?= ($active_menu==='produk')?'aktif':'' ?>">
                <i class="fas fa-box"></i> <span>Master Produk</span>
            </a>
            <a href="<?= base_url('index.php/User') ?>" class="nav-link <?= ($active_menu==='user')?'aktif':'' ?>">
                <i class="fas fa-users-cog"></i> <span>Kelola User</span>
            </a>
            <div class="nav-divider"></div>
            <a href="<?= base_url('index.php/Laporan') ?>" class="nav-link <?= ($active_menu==='laporan')?'aktif':'' ?>">
                <i class="fas fa-chart-bar"></i> <span>Laporan</span>
            </a>
            <?php endif; ?>
            <?php if ($level === 'kasir'): ?>
            <div class="nav-divider"></div>
            <a href="<?= base_url('index.php/Member') ?>" class="nav-link <?= ($active_menu==='member')?'aktif':'' ?>">
                <i class="fas fa-id-card"></i> <span>Keanggotaan</span>
            </a>
            <a href="<?= base_url('index.php/Transaksi') ?>" class="nav-link <?= ($active_menu==='transaksi')?'aktif':'' ?>">
                <i class="fas fa-cash-register"></i> <span>Transaksi</span>
            </a>
            <div class="nav-divider"></div>
            <a href="<?= base_url('index.php/Laporan') ?>" class="nav-link <?= ($active_menu==='laporan')?'aktif':'' ?>">
                <i class="fas fa-chart-bar"></i> <span>Laporan</span>
            </a>
            <?php endif; ?>
        </div>

        <!-- Profil Dropdown -->
        <div class="navbar-right">
            <div class="profil-wrap" id="profilWrap">
                <div class="profil-btn" onclick="toggleProfil()">
                    <?php
                    $foto_sesi = $this->session->userdata('foto_profil');
                    $nama_sesi = $this->session->userdata('nama_lengkap');
                    ?>
                    <div class="profil-avatar">
                        <?php if ($foto_sesi): ?>
                            <img src="<?= base_url('assets/foto_profil/' . $foto_sesi) ?>" alt="foto" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                        <?php else: ?>
                            <i class="fas fa-user"></i>
                        <?php endif; ?>
                    </div>
                    <div class="profil-info">
                        <div class="profil-role"><?= ucfirst($level) ?></div>
                        <div class="profil-nama"><?= $nama_sesi ? htmlspecialchars($nama_sesi) : ucfirst($username) ?></div>
                    </div>
                    <i class="fas fa-chevron-down profil-arrow" id="profilArrow"></i>
                </div>
                <div class="profil-dropdown" id="profilDropdown">
                    <div class="dropdown-header">
                        <div class="profil-avatar-lg">
                            <?php if ($foto_sesi): ?>
                                <img src="<?= base_url('assets/foto_profil/' . $foto_sesi) ?>" alt="foto" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                            <?php else: ?>
                                <i class="fas fa-user"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="dropdown-role"><?= ucfirst($level) ?></div>
                            <div class="dropdown-nama"><?= $nama_sesi ? htmlspecialchars($nama_sesi) : ucfirst($username) ?></div>
                            <div style="font-size:11px;color:var(--muted);margin-top:2px;">@<?= htmlspecialchars($username) ?></div>
                        </div>
                    </div>
                    <div class="dropdown-garis"></div>
                    <a href="<?= base_url('index.php/Auth/ganti_password') ?>" class="dropdown-item">
                        <i class="fas fa-key"></i> Ganti Password
                    </a>
                    <div class="dropdown-garis"></div>
                    <a href="<?= base_url('index.php/Auth/logout') ?>" class="dropdown-item dropdown-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Drawer -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-inner">
            <div class="mobile-page-title"><?= $page_title ?></div>
            <div class="mobile-breadcrumb">Nazriell.A Fitness · <?= $page_breadcrumb ?></div>
            <div class="mobile-divider"></div>
            <a href="<?= base_url('index.php/Dashboard') ?>" class="mobile-link <?= ($active_menu==='dashboard')?'aktif':'' ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <?php if ($level === 'owner'): ?>
            <div class="mobile-label">Manajemen</div>
            <a href="<?= base_url('index.php/Produk') ?>" class="mobile-link <?= ($active_menu==='produk')?'aktif':'' ?>">
                <i class="fas fa-box"></i> Master Produk
            </a>
            <a href="<?= base_url('index.php/User') ?>" class="mobile-link <?= ($active_menu==='user')?'aktif':'' ?>">
                <i class="fas fa-users-cog"></i> Kelola User
            </a>
            <div class="mobile-label">Laporan</div>
            <a href="<?= base_url('index.php/Laporan') ?>" class="mobile-link <?= ($active_menu==='laporan')?'aktif':'' ?>">
                <i class="fas fa-chart-bar"></i> Laporan
            </a>
            <?php endif; ?>
            <?php if ($level === 'kasir'): ?>
            <div class="mobile-label">Transaksi</div>
            <a href="<?= base_url('index.php/Member') ?>" class="mobile-link <?= ($active_menu==='member')?'aktif':'' ?>">
                <i class="fas fa-id-card"></i> Keanggotaan Member
            </a>
            <a href="<?= base_url('index.php/Transaksi') ?>" class="mobile-link <?= ($active_menu==='transaksi')?'aktif':'' ?>">
                <i class="fas fa-cash-register"></i> Transaksi
            </a>
            <div class="mobile-label">Laporan</div>
            <a href="<?= base_url('index.php/Laporan') ?>" class="mobile-link <?= ($active_menu==='laporan')?'aktif':'' ?>">
                <i class="fas fa-chart-bar"></i> Laporan
            </a>
            <?php endif; ?>
        </div>
    </div>
    <!-- Overlay mobile menu -->
    <div class="mobile-overlay" id="mobileOverlay" onclick="toggleMobileMenu()"></div>
</nav>

<!-- Page Header (bawah navbar, hanya tampil di desktop) -->
<div class="page-header">
    <div class="page-title"><?= $page_title ?></div>
    <div class="breadcrumb-nav">Nazriell.A Fitness · <?= $page_breadcrumb ?></div>
</div>