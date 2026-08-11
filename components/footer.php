    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light mt-5 pt-5 pb-4 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <a href="index.php" class="navbar-brand d-flex align-items-center mb-4">
                        <img src="img/sragen.ico" alt="Logo" class="me-2" style="max-height: 40px;">
                        <h4 class="m-0 text-white fw-bold"><?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?></h4>
                    </a>
                    <p class="mb-4 lh-lg" style="font-size: 0.95rem;">Website resmi <?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?>. Dikelola oleh Pemerintah Desa untuk memberikan informasi dan layanan publik terbaik kepada masyarakat.</p>
                    <div class="d-flex pt-2 mt-auto">
                        <a class="btn btn-outline-light btn-social btn-sm-square me-2 rounded-circle" href="<?= htmlspecialchars($aa['twit'] ?? '#'); ?>"><i class="bi bi-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social btn-sm-square me-2 rounded-circle" href="<?= htmlspecialchars($aa['fb'] ?? '#'); ?>"><i class="bi bi-facebook"></i></a>
                        <a class="btn btn-outline-light btn-social btn-sm-square me-2 rounded-circle" href="<?= htmlspecialchars($aa['ig'] ?? '#'); ?>"><i class="bi bi-instagram"></i></a>
                        <a class="btn btn-outline-light btn-social btn-sm-square rounded-circle" href="<?= htmlspecialchars($aa['ig'] ?? '#'); ?>"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-4">Kontak Kami</h4>
                    <div class="d-flex mb-3 align-items-center">
                        <i class="bi bi-geo-alt text-primary me-3 fs-5"></i>
                        <?php $alamat_clean = str_replace(['â€“', 'â€"', 'â€', 'Ã¢â‚¬â€œ', ''], '-', $aa['alamat'] ?? ''); ?>
                        <p class="mb-0" style="font-size: 0.95rem;"><?= htmlspecialchars($alamat_clean !== '-' ? $alamat_clean : ''); ?></p>
                    </div>
                    <div class="d-flex mb-3 align-items-center">
                        <i class="bi bi-telephone text-primary me-3 fs-5"></i>
                        <p class="mb-0" style="font-size: 0.95rem;"><?= htmlspecialchars(!empty($aa['telp']) ? $aa['telp'] : '(0271) 8821034'); ?></p>
                    </div>
                    <div class="d-flex mb-3 align-items-center">
                        <i class="bi bi-envelope-open text-primary me-3 fs-5"></i>
                        <p class="mb-0" style="font-size: 0.95rem;"><?= htmlspecialchars($aa['email'] ?? '-'); ?></p>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h4 class="text-white mb-4">Profil</h4>
                    <div class="d-flex flex-column justify-content-start">
                        <?php 
                        try {
                            $a4 = mysqli_query($koneksi, "SELECT * FROM konten ORDER BY id DESC LIMIT 5");
                            while ($aa4 = mysqli_fetch_array($a4)) {
                        ?>
                        <a class="text-light mb-3 text-decoration-none footer-link d-flex align-items-center" href="konten.php?id=<?= urlencode(encrypt($aa4['id'])); ?>"><i class="bi bi-chevron-right text-primary me-2"></i><span><?= htmlspecialchars($aa4['judul']); ?></span></a>
                        <?php 
                            }
                        } catch (Exception $e) {}
                        ?>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h4 class="text-white mb-4">Layanan</h4>
                    <div class="d-flex flex-column justify-content-start">
                        <?php 
                        try {
                            $m2 = mysqli_query($koneksi, "SELECT * FROM layanan LIMIT 5");
                            while ($m12 = mysqli_fetch_array($m2)) {
                        ?>
                        <a class="text-light mb-3 text-decoration-none footer-link d-flex align-items-center" href="layanan.php?id=<?= urlencode(encrypt($m12['id'])); ?>"><i class="bi bi-chevron-right text-primary me-2"></i><span><?= htmlspecialchars($m12['judul']); ?></span></a>
                        <?php 
                            }
                        } catch (Exception $e) {}
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Copyright -->
    <div class="container-fluid text-white py-4" style="background: var(--dark);">
        <div class="container text-center">
            <p class="mb-0">&copy; <?= date('Y'); ?> <a class="text-primary text-decoration-none fw-bold" href="index.php"><?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?></a>. All Rights Reserved.</p>
        </div>
    </div>
    <!-- Footer End -->
    <style>
        .footer-link, .btn-social { transition: all 0.3s ease; }
        .footer-link:hover, .btn-social:hover, .text-primary:hover, .footer-link:hover span, .footer-link:hover i { color: #0d6efd !important; border-color: #0d6efd !important; }
        .footer-link { line-height: 1.5; font-size: 0.95rem; }
    </style>
