<script>
// Profil Dropdown
function toggleProfil() {
    const dd = document.getElementById('profilDropdown');
    const arrow = document.getElementById('profilArrow');
    if (dd) { dd.classList.toggle('buka'); }
    if (arrow) { arrow.classList.toggle('buka'); }
}
document.addEventListener('click', function(e) {
    const wrap = document.getElementById('profilWrap');
    if (wrap && !wrap.contains(e.target)) {
        const dd = document.getElementById('profilDropdown');
        const arrow = document.getElementById('profilArrow');
        if (dd) dd.classList.remove('buka');
        if (arrow) arrow.classList.remove('buka');
    }
});

// Mobile Menu Toggle
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    const overlay = document.getElementById('mobileOverlay');
    const btn = document.getElementById('hamburgerBtn');
    if (menu) { menu.classList.toggle('buka'); }
    if (overlay) { overlay.classList.toggle('tampil'); }
    if (btn) { btn.classList.toggle('open'); }
    // Prevent body scroll when menu open
    document.body.style.overflow = menu && menu.classList.contains('buka') ? 'hidden' : '';
}
// Close mobile menu on resize to desktop
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        const menu = document.getElementById('mobileMenu');
        const overlay = document.getElementById('mobileOverlay');
        const btn = document.getElementById('hamburgerBtn');
        if (menu) menu.classList.remove('buka');
        if (overlay) overlay.classList.remove('tampil');
        if (btn) btn.classList.remove('open');
        document.body.style.overflow = '';
    }
});
</script>