/**
 * ==========================================================
 * SCRIPT.JS — Portofolio Pribadi
 * Berisi seluruh interaksi JavaScript:
 * 1. Loading screen
 * 2. Navbar berubah saat scroll + active menu
 * 3. Dark mode / Light mode
 * 4. Typing animation profesi
 * 5. Animasi progress bar skill
 * 6. Back to top button
 * 7. Validasi form kontak
 * 8. Inisialisasi AOS (scroll reveal)
 * ==========================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    /* ---------------------------------------------------
       1. LOADING SCREEN
       Menyembunyikan layar loading setelah halaman siap
    --------------------------------------------------- */
    const loadingScreen = document.getElementById('loading-screen');
    window.addEventListener('load', function () {
        setTimeout(function () {
            if (loadingScreen) loadingScreen.classList.add('hide');
        }, 500);
    });

    /* ---------------------------------------------------
       2. INISIALISASI AOS (Animate On Scroll)
    --------------------------------------------------- */
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 80,
        });
    }

    /* ---------------------------------------------------
       3. NAVBAR: berubah tampilan saat discroll
    --------------------------------------------------- */
    const navbar = document.getElementById('mainNavbar');
    function handleNavbarScroll() {
        if (!navbar) return;
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
    window.addEventListener('scroll', handleNavbarScroll);
    handleNavbarScroll(); // Panggil sekali saat load, jaga-jaga jika halaman sudah discroll

    /* ---------------------------------------------------
       4. DARK MODE / LIGHT MODE
       Preferensi disimpan di localStorage agar konsisten
       ketika user pindah halaman.
    --------------------------------------------------- */
    const themeToggleBtn = document.getElementById('theme-toggle');
    const htmlEl = document.documentElement;

    // Terapkan tema tersimpan (default: light)
    const savedTheme = localStorage.getItem('portfolio-theme') || 'light';
    if (savedTheme === 'dark') {
        htmlEl.setAttribute('data-theme', 'dark');
        updateThemeIcon(true);
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', function () {
            const isDark = htmlEl.getAttribute('data-theme') === 'dark';
            if (isDark) {
                htmlEl.removeAttribute('data-theme');
                localStorage.setItem('portfolio-theme', 'light');
                updateThemeIcon(false);
            } else {
                htmlEl.setAttribute('data-theme', 'dark');
                localStorage.setItem('portfolio-theme', 'dark');
                updateThemeIcon(true);
            }
        });
    }

    function updateThemeIcon(isDark) {
        if (!themeToggleBtn) return;
        const icon = themeToggleBtn.querySelector('i');
        if (!icon) return;
        icon.className = isDark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }

    /* ---------------------------------------------------
       5. TYPING ANIMATION untuk teks profesi di Home
       Data profesi diambil dari atribut data-profesi
       yang berisi JSON array (diisi dari PHP).
    --------------------------------------------------- */
    const typingEl = document.getElementById('typing-text');
    if (typingEl) {
        let daftarProfesi = [];
        try {
            daftarProfesi = JSON.parse(typingEl.getAttribute('data-profesi'));
        } catch (e) {
            daftarProfesi = ['Web Developer'];
        }

        let indexKata = 0;
        let indexHuruf = 0;
        let sedangMenghapus = false;

        function ketikTeks() {
            const kataSaatIni = daftarProfesi[indexKata];

            if (!sedangMenghapus) {
                // Menambahkan huruf satu per satu
                typingEl.textContent = kataSaatIni.substring(0, indexHuruf + 1);
                indexHuruf++;

                if (indexHuruf === kataSaatIni.length) {
                    sedangMenghapus = true;
                    setTimeout(ketikTeks, 1500); // Jeda sebelum menghapus
                    return;
                }
            } else {
                // Menghapus huruf satu per satu
                typingEl.textContent = kataSaatIni.substring(0, indexHuruf - 1);
                indexHuruf--;

                if (indexHuruf === 0) {
                    sedangMenghapus = false;
                    indexKata = (indexKata + 1) % daftarProfesi.length;
                }
            }

            const kecepatan = sedangMenghapus ? 60 : 110;
            setTimeout(ketikTeks, kecepatan);
        }

        ketikTeks();
    }

    /* ---------------------------------------------------
       6. BACK TO TOP BUTTON
    --------------------------------------------------- */
    const backToTopBtn = document.getElementById('backToTop');
    if (backToTopBtn) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 400) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });

        backToTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ---------------------------------------------------
       7. ACTIVE MENU SAAT SCROLL (untuk section di index.php)
       Menandai menu navbar aktif berdasarkan section yang
       sedang terlihat (khusus halaman one-page seperti Home).
    --------------------------------------------------- */
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

    if (sections.length > 0 && navLinks.length > 0) {
        window.addEventListener('scroll', function () {
            let currentSection = '';
            sections.forEach(function (sec) {
                const sectionTop = sec.offsetTop - 120;
                if (window.scrollY >= sectionTop) {
                    currentSection = sec.getAttribute('id');
                }
            });

            navLinks.forEach(function (link) {
                const href = link.getAttribute('href') || '';
                if (href.includes('#' + currentSection) && currentSection !== '') {
                    link.classList.add('active');
                } else if (href.startsWith('#')) {
                    link.classList.remove('active');
                }
            });
        });
    }

    /* ---------------------------------------------------
       8. VALIDASI FORM KONTAK (Client-side)
       Validasi dilakukan sebelum form dikirim ke server.
       Pesan sukses akan ditampilkan oleh PHP setelah submit.
    --------------------------------------------------- */
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            let valid = true;

            const nama = document.getElementById('nama');
            const email = document.getElementById('email');
            const subjek = document.getElementById('subjek');
            const pesan = document.getElementById('pesan');

            // Reset status error sebelumnya
            [nama, email, subjek, pesan].forEach(function (field) {
                field.classList.remove('is-invalid');
                const feedback = field.parentElement.querySelector('.invalid-feedback-custom');
                if (feedback) feedback.style.display = 'none';
            });

            // Validasi Nama (tidak boleh kosong, minimal 3 karakter)
            if (nama.value.trim().length < 3) {
                showError(nama, 'Nama minimal 3 karakter.');
                valid = false;
            }

            // Validasi Email (format email harus benar)
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email.value.trim())) {
                showError(email, 'Masukkan alamat email yang valid.');
                valid = false;
            }

            // Validasi Subjek
            if (subjek.value.trim().length < 3) {
                showError(subjek, 'Subjek minimal 3 karakter.');
                valid = false;
            }

            // Validasi Pesan
            if (pesan.value.trim().length < 10) {
                showError(pesan, 'Pesan minimal 10 karakter.');
                valid = false;
            }

            // Jika ada yang tidak valid, batalkan pengiriman form
            if (!valid) {
                e.preventDefault();
            }
        });
    }

    function showError(field, message) {
        field.classList.add('is-invalid');
        const feedback = field.parentElement.querySelector('.invalid-feedback-custom');
        if (feedback) {
            feedback.textContent = message;
            feedback.style.display = 'block';
        }
    }

});
