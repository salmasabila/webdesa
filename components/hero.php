<!-- Hero Carousel Start -->
<div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php 
        try {
            $no=0;
            $b = mysqli_query($koneksi, "SELECT * FROM tema LIMIT 3");
            if (mysqli_num_rows($b) > 0) {
                while ($bb = mysqli_fetch_array($b)) {
                    $no++;
                    $active = ($no == 1) ? 'active' : '';
            ?>
            <div class="carousel-item <?= $active; ?>">   
                <img class="w-100" src="img/<?= htmlspecialchars($bb['gambar'] ?? 'desa.jpg'); ?>" alt="Hero Image">
                <div class="hero-overlay"></div>
                <div class="carousel-caption container d-flex flex-column justify-content-center h-100">
                    <div class="row">
                        <div class="col-lg-8 text-start">
                            <h5 class="text-white text-uppercase mb-3 animated slideInDown" style="letter-spacing: 2px; color: var(--secondary) !important;"><?= htmlspecialchars($bb['judul']); ?></h5>
                            <h1 class="display-3 text-white mb-4 animated zoomIn fw-bold" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);"><?= htmlspecialchars($bb['ket']); ?></h1>
                            
                            <div class="hero-quick-links mt-4 animated slideInUp d-flex flex-wrap gap-3">
                                <?php
                                $q_prof = mysqli_query($koneksi, "SELECT id FROM konten WHERE judul LIKE '%profil%' OR judul LIKE '%sejarah%' LIMIT 1");
                                $row_prof = mysqli_fetch_array($q_prof);
                                $id_prof = $row_prof ? $row_prof['id'] : 1;
                                ?>
                                <a href="konten.php?id=<?= urlencode(encrypt($id_prof)); ?>" class="btn btn-primary py-3 px-4 shadow-sm rounded-pill fw-bold">
                                    <i class="bi bi-info-circle me-2"></i> Lihat Profil Desa
                                </a>
                                <a href="layanan.php?id=<?= urlencode(encrypt(17)); ?>" class="btn btn-light py-3 px-4 shadow-sm text-primary rounded-pill fw-bold">
                                    <i class="bi bi-laptop me-2"></i> Layanan Online
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                }
            } else {
                // Fallback jika tidak ada data tema
            ?>
            <div class="carousel-item active">   
                <img class="w-100" src="img/desa.jpg" alt="Hero Image" style="height: 100vh; min-height: 600px; object-fit: cover;">
                <div class="hero-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to right, rgba(15, 118, 110, 0.9), rgba(20, 184, 166, 0.4)); z-index: 1;"></div>
                <div class="carousel-caption container d-flex flex-column justify-content-center h-100" style="z-index: 2; text-align: left;">
                    <div class="row">
                        <div class="col-lg-8 text-start">
                            <h5 class="text-uppercase mb-3 animated slideInDown" style="letter-spacing: 2px; color: var(--secondary) !important;">Selamat Datang di</h5>
                            <h1 class="display-3 text-white mb-4 animated zoomIn fw-bold" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">Website Resmi <?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?></h1>
                            
                            <div class="hero-quick-links mt-4 animated slideInUp d-flex flex-wrap gap-3">
                                <?php
                                $q_prof2 = mysqli_query($koneksi, "SELECT id FROM konten WHERE judul LIKE '%profil%' OR judul LIKE '%sejarah%' LIMIT 1");
                                $row_prof2 = mysqli_fetch_array($q_prof2);
                                $id_prof2 = $row_prof2 ? $row_prof2['id'] : 1;
                                ?>
                                <a href="konten.php?id=<?= urlencode(encrypt($id_prof2)); ?>" class="btn btn-primary py-3 px-4 shadow-sm rounded-pill fw-bold">
                                    <i class="bi bi-info-circle me-2"></i> Lihat Profil Desa
                                </a>
                                <a href="layanan.php?id=<?= urlencode(encrypt(17)); ?>" class="btn btn-light py-3 px-4 shadow-sm text-primary rounded-pill fw-bold">
                                    <i class="bi bi-laptop me-2"></i> Layanan Online
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            }
        } catch (Exception $e) {}
        ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev" style="z-index: 5;">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next" style="z-index: 5;">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
<!-- Hero Carousel End -->

<style>
    .hero-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to right, rgba(15, 118, 110, 0.9), rgba(20, 184, 166, 0.4));
        z-index: 1;
    }
    .carousel-item img {
        height: 100vh;
        min-height: 600px;
        object-fit: cover;
    }
    .carousel-caption {
        z-index: 2;
        bottom: auto;
        top: 50%;
        transform: translateY(-50%);
    }
    .btn.rounded-pill {
        transition: all 0.3s ease;
    }
    .btn.rounded-pill:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>
