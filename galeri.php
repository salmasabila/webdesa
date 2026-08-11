<?php 
include "atas.php";
?>
<style type="text/css">
    .gallery-item {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 24px;
        background: #fff;
    }
    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .gallery-item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .gallery-item:hover img {
        transform: scale(1.05);
    }
</style>

<!-- Header Start -->
<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px; background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(15, 118, 110, 0.9)), url(img/desa.jpg) center center no-repeat; background-size: cover;">
    <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
            <h1 class="display-4 text-white animated zoomIn">Galeri Desa</h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white">Galeri</span>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Gallery Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="fw-bold text-primary text-uppercase">Dokumentasi</h5>
            <h1 class="mb-0">Galeri Foto Desa <?= htmlspecialchars($aa['nama']); ?></h1>
        </div>
        <div class="row g-4">
            <?php 
            try {
                $b = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id DESC");
                if(mysqli_num_rows($b) > 0) {
                    while ($bb = mysqli_fetch_array($b)) {
            ?>
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.2s">
                <div class="gallery-item position-relative">
                    <img loading="lazy" src="galeri/<?= htmlspecialchars($bb['gambar']); ?>" alt="<?= htmlspecialchars($bb['judul'] ?? 'Galeri'); ?>">
                    <?php if (!empty($bb['judul'])) { ?>
                    <div class="p-3 bg-white text-center">
                        <h6 class="mb-0 text-dark"><?= htmlspecialchars($bb['judul']); ?></h6>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <?php 
                    }
                } else {
                    echo '<div class="col-12 text-center"><p class="alert alert-info">Belum ada foto galeri.</p></div>';
                }
            } catch (Exception $e) {}
            ?>
        </div>
    </div>
</div>
<!-- Gallery End -->

<?php include "bawah.php"; ?>";
?>
