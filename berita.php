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
?>

<!-- Header Start -->
<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px; background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(15, 118, 110, 0.9)), url(img/desa.jpg) center center no-repeat; background-size: cover;">
    <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
            <h1 class="display-4 text-white animated zoomIn">Berita Desa</h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white">Berita</span>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Blog Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Blog list Start -->
            <div class="col-lg-8">
                <div class="row g-4">
                    <?php 
                    try {
                        $halamanx = isset($_REQUEST['halaman']) ? urldecode(decrypt($_REQUEST['halaman'])) : 1;
                        $batas = 6;
                        $halaman = (int)$halamanx;
                        if ($halaman < 1) $halaman = 1;
                        
                        $halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;    
                        $previous = $halaman - 1;
                        $next = $halaman + 1;
                        
                        $datax = mysqli_query($koneksi, "SELECT * FROM berita");
                        $jumlah_data = mysqli_num_rows($datax);
                        $total_halaman = ceil($jumlah_data / $batas);
         
                        $a4 = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC LIMIT $halaman_awal, $batas");
                        
                        if ($jumlah_data > 0) {
                            $idx = 0;
                            while($aa4 = mysqli_fetch_array($a4)) {
                                $tanggal = date('d M Y', strtotime($aa4['tanggal']));
                    ?>
                    <div class="col-md-6 wow slideInUp" data-wow-delay="0.1s">
                        <div class="card card-modern h-100 d-flex flex-column">
                            <div class="position-relative overflow-hidden" style="border-radius: 12px 12px 0 0;">
                                <img loading="lazy" class="img-fluid w-100" src="img/<?= htmlspecialchars($aa4['gambar']); ?>" alt="Berita" style="height: 250px; object-fit: cover;">
                                <div class="position-absolute top-0 start-0 bg-primary text-white mt-3 py-1 px-3 shadow-sm" style="border-radius: 0 20px 20px 0;">
                                    Berita
                                </div>
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex text-muted mb-3 fs-6">
                                    <small class="me-3"><i class="bi bi-person text-primary me-2"></i>Admin</small>
                                    <small><i class="bi bi-calendar-date text-primary me-2"></i><?= $tanggal; ?></small>
                                </div>
                                <?php
                                    $clean_isi = strip_tags($aa4['isi']);
                                    $clean_isi = str_replace(['&mdash;', '&ndash;', '&nbsp;', '&quot;', '&#39;', '&rdquo;', '&ldquo;'], ['-', '-', ' ', '"', "'", '"', '"'], $clean_isi);
                                    $clean_isi = html_entity_decode($clean_isi, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                ?>
                                <h5 class="fw-bold mb-3 text-dark"><?= htmlspecialchars(cutText2($aa4['judul'], 50, 1) . '...'); ?></h5>
                                <p class="text-muted flex-grow-1"><?= htmlspecialchars(cutText2($clean_isi, 100, 1) . '...'); ?></p>
                                <a class="text-primary fw-bold text-decoration-none mt-auto text-uppercase" href="detail.php?id=<?= urlencode(encrypt($aa4['id'])); ?>">
                                    Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo '<div class="col-12"><div class="alert alert-info">Belum ada berita saat ini.</div></div>';
                        }
                    } catch (Exception $e) {}
                    ?>

                    <!-- Pagination -->
                    <?php if (isset($total_halaman) && $total_halaman > 1) { ?>
                    <div class="col-12 wow slideInUp mt-5" data-wow-delay="0.1s">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-lg justify-content-center m-0">
                                <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link rounded-start" href="?halaman=<?= urlencode(encrypt($previous)); ?>" aria-label="Previous">
                                        <span aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
                                    </a>
                                </li>
                                <?php 
                                for($x = 1; $x <= $total_halaman; $x++) {
                                    $active = ($halaman == $x) ? 'active' : '';
                                ?> 
                                <li class="page-item <?= $active; ?>"><a class="page-link" href="?halaman=<?= urlencode(encrypt($x)); ?>"><?= $x; ?></a></li>
                                <?php } ?>              
                                <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : ''; ?>">
                                    <a class="page-link rounded-end" href="?halaman=<?= urlencode(encrypt($next)); ?>" aria-label="Next">
                                        <span aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <!-- Blog list End -->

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
