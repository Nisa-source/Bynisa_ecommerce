// assets/js/app.js

document.addEventListener('DOMContentLoaded', () => {
    const themeToggleBtn = document.getElementById('theme-toggle');
    const mainHeader = document.getElementById('main-header');

    // 1. LOGIKA SWITCH MODE GELAP/TERANG
    if (themeToggleBtn) {
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        updateToggleIcon(savedTheme);

        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateToggleIcon(newTheme);
        });
    }

    function updateToggleIcon(theme) {
        themeToggleBtn.innerHTML = theme === 'dark' ? '☀️ Light Mode' : '🌙 Dark Mode';
    }

    // 2. KUNCI EMAS: TRANSISI NAVBAR HANYA BERAKSI DI BERANDA (ANTI-BLENDING BUG)
    window.addEventListener('scroll', () => {
        // Hanya jalankan pencopotan class jika header memiliki dasar 'navbar-transparent' (Halaman Beranda)
        if (mainHeader && mainHeader.classList.contains('navbar-transparent')) {
            if (window.scrollY > 50) {
                mainHeader.classList.add('scrolled');
            } else {
                mainHeader.classList.remove('scrolled');
            }
        }
    });

    // 3. BULLETPROOF MODAL TAB SWITCHER ENGINE
    const tabButtons = document.querySelectorAll('.modal-tab-btn');
    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            tabButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.modal-tab-panel').forEach(panel => {
                panel.classList.remove('active');
            });
            
            const targetId = btn.getAttribute('data-target');
            const targetPanel = document.getElementById(targetId);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }
        });
    });

    // 4. SMART AUTO-OPEN DETECTOR FOR REGISTER ERRORS
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    const msg = urlParams.get('msg');

    if (status === 'error') {
        window.openAuthModal();
        if (msg && (msg.includes('pendaftaran') || msg.includes('daftar') || msg.includes('terdaftar'))) {
            const regTab = document.querySelector('.modal-tab-btn[data-target="m-reg"]');
            if (regTab) {
                regTab.click();
            }
        }
    }
});

// 5. GLOBAL BINDING UNTUK FUNGSI BUKA-TUTUP MODAL
window.openAuthModal = function() {
    const modal = document.getElementById('auth-modal');
    if (modal) modal.style.display = 'flex';
}

window.closeAuthModal = function() {
    const modal = document.getElementById('auth-modal');
    if (modal) modal.style.display = 'none';
}

// 6. GLOBAL BINDING USER PROFILE DROPDOWN
window.toggleProfileDropdown = function() {
    const dropdownMenu = document.getElementById("profileMenu");
    if (dropdownMenu) {
        dropdownMenu.style.display = dropdownMenu.style.display === "block" ? "none" : "block";
    }
}

window.addEventListener('click', (e) => {
    const modal = document.getElementById('auth-modal');
    if (e.target === modal) {
        modal.style.display = 'none';
    }
    
    const trigger = document.querySelector('.btn-profile-trigger');
    const dropdownMenu = document.getElementById("profileMenu");
    if (dropdownMenu && trigger && !trigger.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownMenu.style.display = "none";
    }
});