<?php 
include "atas.php";
?>
<style type="text/css">
    .video-item {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 24px;
        background: #fff;
    }
    .video-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .video-container {
        position: relative;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
    }
    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }
</style>

<!-- Header Start -->
<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px; background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(15, 118, 110, 0.9)), url(img/desa.jpg) center center no-repeat; background-size: cover;">
    <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
            <h1 class="display-4 text-white animated zoomIn">Video Desa</h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white">Video</span>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Content Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="section-title position-relative pb-3 mb-5">
                    <h5 class="fw-bold text-primary text-uppercase">Galeri Video</h5>
                    <h1 class="mb-0">Video Informasi & Dokumentasi</h1>
                </div>
                <div class="row g-4">
                    <?php 
                    try {
                        $v = mysqli_query($koneksi, "SELECT * FROM video WHERE ket='1'");
                        if (mysqli_num_rows($v) > 0) {
                            while ($vv = mysqli_fetch_array($v)) {
                    ?>
                    <div class="col-md-6 wow slideInUp" data-wow-delay="0.1s">
                        <div class="video-item">
                            <div class="video-container">
                                <iframe src="<?= htmlspecialchars($vv['judul']); ?>" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                            <div class="p-3 bg-white text-center">
                                <h6 class="mb-0 text-dark"><?= htmlspecialchars($vv['gambar'] ?? 'Video Desa'); ?></h6>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo '<div class="col-12"><p class="alert alert-info">Belum ada video tersedia.</p></div>';
                        }
                    } catch (Exception $e) {}
                    ?>
                </div>
            </div>

            <!-- Sidebar Start -->
            <div class="col-lg-4">
                <!-- Category Start -->
                <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                    <div class="section-title position-relative pb-3 mb-4">
                        <h4 class="mb-0 text-dark">Layanan Desa</h4>
                    </div>
                    <div class="d-flex flex-column justify-content-start">
                        <?php 
                        try {
                            $m2 = mysqli_query($koneksi, "SELECT * FROM layanan LIMIT 5");
                            while ($m12 = mysqli_fetch_array($m2)) {
                        ?>
                            <a class="d-flex align-items-center text-decoration-none text-dark mb-3 pb-2 border-bottom hover-primary" href="layanan.php?id=<?= urlencode(encrypt($m12['id'])); ?>">
                                <i class="bi bi-chevron-right text-primary me-3"></i>
                                <span class="text-capitalize"><?= ucwords(strtolower(htmlspecialchars($m12['judul']))); ?></span>
                            </a>
                        <?php 
                            }
                        } catch(Exception $e) {}
                        ?>
                    </div>
                </div>
                <!-- Category End -->

                <!-- Recent Post Start -->
                <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                    <div class="section-title position-relative pb-3 mb-4">
                        <h4 class="mb-0 text-dark">Berita Terbaru</h4>
                    </div>
                    <?php 
                    try {
                        $b = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC LIMIT 4");
                        while ($bb = mysqli_fetch_array($b)) {
                    ?>
                    <div class="d-flex rounded overflow-hidden mb-3 bg-white shadow-sm align-items-center">
                        <img loading="lazy" class="img-fluid" src="img/<?= htmlspecialchars($bb['gambar']); ?>" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                        <a href="detail.php?id=<?= urlencode(encrypt($bb['id'])); ?>" class="h6 fw-semi-bold text-decoration-none px-3 mb-0 text-dark lh-base">
                            <?= htmlspecialchars(substr($bb['judul'], 0, 45) . '...'); ?>
                        </a>
                    </div>
                    <?php 
                        }
                    } catch(Exception $e) {}
                    ?>
                </div>
                <!-- Recent Post End -->

                <!-- Tags Start -->
                <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                    <div class="section-title position-relative pb-3 mb-4">
                        <h4 class="mb-0 text-dark">Tagar</h4>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" class="btn btn-outline-primary btn-sm">Desa <?= htmlspecialchars($aa['nama']); ?></a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Pemerintahan</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Infrastruktur</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Sosial</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Pelayanan</a>
                    </div>
                </div>
                <!-- Tags End -->

                <!-- Visi Start -->
                <div class="wow slideInUp bg-white shadow-sm rounded p-4 text-center mt-4" data-wow-delay="0.1s">
                    <img loading="lazy" src="img/sragen.ico" alt="Logo" style="width: 80px;" class="mb-3">
                    <h4 class="mb-3 text-dark">Visi Desa <?= htmlspecialchars($aa['nama']); ?></h4>
                    <p class="fst-italic text-muted">"Terwujudnya tata kelola pemerintahan desa yang akuntabel dan transparan menuju desa yang mandiri dan sejahtera."</p>
                </div>
                <!-- Visi End -->
            </div>
            <!-- Sidebar End -->
        </div>
    </div>
</div>
<!-- Content End -->

<?php include "bawah.php"; ?>hp";
?>
