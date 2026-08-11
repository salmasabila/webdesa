<?php 
include "atas.php";

if(!function_exists('cutText2')){
    function cutText2($text, $length, $mode = 2) {
        if ($mode != 1) {
            $char = substr($text, $length - 1, 1);
            if ($mode == 2) {
                while($char != ' ' && $length > 0) {
                    $length--;
                    $char = substr($text, $length - 1, 1);
                }
            }
        }
        return substr($text, 0, $length);
    }
}

try {
    $id = urldecode(decrypt($_REQUEST['id']));
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM berita WHERE id=?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $k = mysqli_stmt_get_result($stmt);
    $kk = mysqli_fetch_array($k);
} catch (Exception $e) {}
?>
<!-- Header Start -->
<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px; background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(15, 118, 110, 0.9)), url(img/desa.jpg) center center no-repeat; background-size: cover;">
    <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
            <h1 class="display-4 text-white animated zoomIn">Detail Berita</h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <a href="berita.php" class="h5 text-white">Berita</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white"><?= htmlspecialchars(cutText2($kk['judul'] ?? '', 40, 1)) . '...'; ?></span>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Blog Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-8">
                <!-- Blog Detail Start -->
                <div class="mb-5 bg-white shadow-sm p-4 rounded-3">
                    <?php if (!empty($kk['gambar'])) { ?>
                    <img loading="lazy" class="img-fluid w-100 rounded mb-5" src="img/<?= htmlspecialchars($kk['gambar']); ?>" alt="<?= htmlspecialchars($kk['judul']); ?>">
                    <?php } ?>
                    
                    <h1 class="mb-4 text-dark fw-bold"><?= htmlspecialchars($kk['judul'] ?? 'Berita Tidak Ditemukan'); ?></h1>
                    
                    <div class="d-flex text-muted mb-4 pb-4 border-bottom">
                        <small class="me-3"><i class="bi bi-person text-primary me-2"></i>Admin</small>
                        <small><i class="bi bi-calendar-date text-primary me-2"></i><?= date('d M Y', strtotime($kk['tanggal'] ?? date('Y-m-d'))); ?></small>
                    </div>

                    <div class="lh-lg text-secondary fs-5">
                        <?= $kk['isi'] ?? '<p>Maaf, detail berita tidak tersedia.</p>'; ?>
                    </div>
                </div>
                <!-- Blog Detail End -->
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
                            <?= htmlspecialchars(cutText2($bb['judul'], 45, 1) . '...'); ?>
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
<!-- Blog End -->

<?php include "bawah.php"; ?>
