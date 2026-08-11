<?php 
include "atas.php";

try {
    $id = isset($_REQUEST['id']) ? urldecode(decrypt($_REQUEST['id'])) : '';
} catch (Exception $e) {
    $id = '';
}
?>

<!-- Header Start -->
<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px; background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(15, 118, 110, 0.9)), url(img/desa.jpg) center center no-repeat; background-size: cover;">
    <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
            <h1 class="display-4 text-white animated zoomIn">Produk Hukum</h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white">Produk Hukum</span>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Content Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-8">
                <!-- Detail Start -->
                <div class="mb-5 bg-white shadow-sm p-4 p-md-5 rounded-3">
                    <h2 class="mb-4 text-dark fw-bold border-bottom pb-3">Daftar <?= htmlspecialchars($id); ?></h2>
                    
                    <div class="accordion accordion-flush" id="accordionProdukHukum">
                        <?php 
                        try {
                            $kat = mysqli_query($koneksi, "SELECT * FROM artikel WHERE judul='$id' GROUP BY tahun ORDER BY tahun DESC");
                            if(mysqli_num_rows($kat) > 0) {
                                $index = 0;
                                while ($kat2 = mysqli_fetch_array($kat)) {
                                    $index++;
                                    $collapseId = "collapse" . $index;
                                    $headingId = "heading" . $index;
                                    $isFirst = ($index === 1);
                        ?>
                        <div class="accordion-item border shadow-sm mb-3 rounded">
                            <h2 class="accordion-header" id="<?= $headingId; ?>">
                                <button class="accordion-button <?= $isFirst ? '' : 'collapsed'; ?> fw-bold bg-light text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId; ?>" aria-expanded="<?= $isFirst ? 'true' : 'false'; ?>" aria-controls="<?= $collapseId; ?>">
                                    <i class="bi bi-folder2-open text-primary me-2"></i><?= htmlspecialchars($id); ?> Tahun <?= htmlspecialchars($kat2['tahun']); ?>
                                </button>
                            </h2>
                            <div id="<?= $collapseId; ?>" class="accordion-collapse collapse <?= $isFirst ? 'show' : ''; ?>" aria-labelledby="<?= $headingId; ?>" data-bs-parent="#accordionProdukHukum">
                                <div class="accordion-body">
                                    <ul class="list-group list-group-flush">
                                        <?php 
                                        $kat2x = mysqli_query($koneksi, "SELECT * FROM artikel WHERE judul='{$kat2['judul']}' AND tahun='{$kat2['tahun']}' ORDER BY id DESC");
                                        if(mysqli_num_rows($kat2x) > 0) {
                                            while ($kat22x = mysqli_fetch_array($kat2x)) {
                                        ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                                <div class="d-flex align-items-start">
                                                    <i class="bi bi-file-earmark-text text-primary fs-4 me-3 mt-1"></i>
                                                    <div>
                                                        <h6 class="mb-1 text-dark"><?= htmlspecialchars($kat22x['isi']); ?></h6>
                                                        <small class="text-muted">Dokumen Resmi</small>
                                                    </div>
                                                </div>
                                                <a href="file/<?= htmlspecialchars($kat22x['gambar']); ?>" target="_blank" class="btn btn-sm btn-outline-primary shadow-sm rounded-pill px-3">
                                                    <i class="bi bi-download me-1"></i> Unduh
                                                </a>
                                            </li>
                                        <?php 
                                            }
                                        } else {
                                            echo '<li class="list-group-item text-muted px-0">Tidak ada dokumen.</li>';
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <?php
                                }
                            } else {
                        ?>
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x display-4 mb-3"></i>
                                <p>Belum ada produk hukum yang diunggah.</p>
                            </div>
                        <?php
                            }
                        } catch(Exception $e) {}
                        ?>
                    </div>
                </div>
                <!-- Detail End -->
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
                        <a href="#" class="btn btn-outline-primary btn-sm">Produk Hukum</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Peraturan</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Dokumen</a>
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

<style>
.hover-primary:hover {
    color: var(--bs-primary) !important;
}
.accordion-button:not(.collapsed) {
    background-color: var(--bs-primary);
    color: white !important;
}
.accordion-button:not(.collapsed) i {
    color: white !important;
}
</style>

<?php include "bawah.php"; ?>hp";
?>
