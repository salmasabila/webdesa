<!-- Gallery & Potensi Start -->
<div class="container-fluid bg-white py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="text-uppercase" style="color: var(--secondary); font-weight: 600; letter-spacing: 2px;">Galeri & Potensi</h5>
            <h1 class="mb-0 fw-bold">Jelajahi Desa Kami</h1>
        </div>
        <div class="row g-4 justify-content-center">
            <?php 
            try {
                $gal = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id DESC LIMIT 6");
                if (mysqli_num_rows($gal) > 0) {
                    while ($gg = mysqli_fetch_array($gal)) {
            ?>
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.3s">
                <div class="position-relative rounded-4 overflow-hidden shadow-sm h-100 gallery-item">
                    <img class="img-fluid w-100 h-100 object-fit-cover" src="img/<?= htmlspecialchars($gg['gambar'] ?? 'desa.jpg'); ?>" alt="<?= htmlspecialchars($gg['judul'] ?? 'Galeri'); ?>" style="transition: 0.5s; min-height: 250px;">
                    <div class="gallery-overlay d-flex align-items-center justify-content-center">
                        <div class="text-center p-3">
                            <h5 class="text-white mb-2"><?= htmlspecialchars($gg['judul'] ?? ''); ?></h5>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                    }
                } else {
                    echo "<div class='col-12 text-center text-muted'>Galeri belum tersedia.</div>";
                }
            } catch (Exception $e) {}
            ?>
        </div>
        <div class="text-center mt-5 wow fadeInUp" data-wow-delay="0.5s">
            <a href="galeri.php" class="btn btn-primary py-3 px-5 rounded-pill fw-bold shadow-sm">Lihat Semua Galeri</a>
        </div>
    </div>
</div>
<!-- Gallery & Potensi End -->
<style>
    .gallery-item:hover img {
        transform: scale(1.1);
    }
    .gallery-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(15, 118, 110, 0.8);
        opacity: 0;
        transition: 0.3s;
    }
    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }
</style>
