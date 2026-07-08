    <!-- ================= FOOTER ================= -->
    <footer class="site-footer">
        <div class="container">
            <div class="row gy-4 align-items-center">
                <div class="col-lg-4 text-center text-lg-start">
                    <h5 class="footer-brand"><?php echo $data_pribadi['nama']; ?></h5>
                    <p class="footer-tagline">Web Developer &amp; UI Designer</p>
                </div>

                <div class="col-lg-4 text-center">
                    <div class="footer-social">
                        <a href="https://wa.me/<?php echo $data_pribadi['whatsapp']; ?>" target="_blank" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="<?php echo $data_pribadi['instagram']; ?>" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($data_pribadi['lokasi']); ?>" target="_blank" title="Google Maps"><i class="fa-solid fa-map-location-dot"></i></a>
                        <a href="<?php echo $data_pribadi['facebook']; ?>" target="_blank" title="Facebook"> <i class="fa-brands fa-facebook-f"></i></a>
                        <a href="mailto:<?php echo $data_pribadi['email']; ?>" title="Email"><i class="fa-solid fa-envelope"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 text-center text-lg-end">
                    <!-- Copyright otomatis menggunakan tahun berjalan dari PHP -->
                    <p class="footer-copy mb-0">
                        &copy; <?php echo date('Y'); ?> <?php echo $data_pribadi['nama']; ?>. All rights reserved.
                    </p>
                </div>
            </div>
        </div>

        <!-- Tombol Back to Top -->
        <button id="backToTop" title="Kembali ke atas">
            <i class="fa-solid fa-arrow-up"></i>
        </button>
    </footer>

    <!-- ================= JAVASCRIPT ================= -->
    <!-- Bootstrap 5 JS Bundle (termasuk Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS (Animate On Scroll) -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- JavaScript Kustom -->
    <script src="js/script.js"></script>
</body>
</html>
