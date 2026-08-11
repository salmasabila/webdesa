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
            <h1 class="display-4 text-white animated zoomIn">Perpustakaan Desa</h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white">Perpustakaan</span>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Content Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="row g-4">
                    <!-- Library Items Start -->
                    <?php 
                    $no = 0;
                    try {
                        $query = empty($id) ? "SELECT * FROM perpus ORDER BY id DESC" : "SELECT * FROM perpus WHERE kategori='$id' ORDER BY id DESC";
                        $a4 = mysqli_query($koneksi, $query);
                        if(mysqli_num_rows($a4) > 0) {
                            while ($aa4 = mysqli_fetch_array($a4)) {
                                $no++;
                                $tanggal = isset($aa4['tanggal']) ? $aa4['tanggal'] : date('Y-m-d');
                    ?>
                    <div class="col-md-6 wow slideInUp" data-wow-delay="0.1s">
                        <div class="card h-100 border-0 shadow-sm rounded overflow-hidden">
                            <div class="position-relative">
                                <img loading="lazy" class="img-fluid w-100" src="img/<?= htmlspecialchars($aa4['gambar']); ?>" alt="<?= htmlspecialchars($aa4['judul']); ?>" style="height: 250px; object-fit: cover;">
                                <div class="position-absolute top-0 end-0 bg-primary text-white px-3 py-1 m-2 rounded-pill small">
                                    <i class="bi bi-book me-1"></i>Koleksi
                                </div>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex mb-3 text-muted small">
                                    <span class="me-3"><i class="bi bi-calendar-event text-primary me-2"></i><?= date('d M Y', strtotime($tanggal)); ?></span>
                                    <span><i class="bi bi-person text-primary me-2"></i>Admin</span>
                                </div>
                                <h5 class="card-title mb-3 fw-bold"><?= htmlspecialchars($aa4['judul']); ?></h5>
                                <div class="card-text text-muted mb-4 flex-grow-1">
                                    <?= strip_tags(substr($aa4['ket'], 0, 100)) . '...'; ?>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm mt-auto w-100" data-bs-toggle="modal" data-bs-target="#modalPerpus<?= $aa4['id']; ?>">
                                    Detail Buku
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal for Book Details -->
                    <div class="modal fade" id="modalPerpus<?= $aa4['id']; ?>" tabindex="-1" aria-labelledby="modalLabel<?= $aa4['id']; ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-primary text-white border-0">
                                    <h5 class="modal-title" id="modalLabel<?= $aa4['id']; ?>"><?= htmlspecialchars($aa4['judul']); ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-5 text-center">
                                            <img loading="lazy" class="img-fluid rounded shadow-sm" src="img/<?= htmlspecialchars($aa4['gambar']); ?>" alt="<?= htmlspecialchars($aa4['judul']); ?>">
                                        </div>
                                        <div class="col-md-7">
                                            <h4 class="mb-3 fw-bold"><?= htmlspecialchars($aa4['judul']); ?></h4>
                                            <div class="d-flex mb-3 text-muted small border-bottom pb-2">
                                                <span class="me-3"><i class="bi bi-calendar-event text-primary me-2"></i><?= date('d F Y', strtotime($tanggal)); ?></span>
                                                <span><i class="bi bi-person text-primary me-2"></i>Admin</span>
                                            </div>
                                            <div class="lh-lg text-secondary">
                                                <?= $aa4['ket']; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-light border-0">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                    ?>
                        <div class="col-12 text-center py-5">
                            <div class="p-5 bg-light rounded shadow-sm">
                                <i class="bi bi-journal-x display-1 text-muted mb-3"></i>
                                <h4 class="text-muted">Belum ada koleksi buku di perpustakaan.</h4>
                            </div>
                        </div>
                    <?php
                        }
                    } catch(Exception $e) {}
                    ?>
                    <!-- Library Items End -->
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
                        <a href="#" class="btn btn-outline-primary btn-sm">Perpustakaan</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Buku</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Membaca</a>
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
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
</style>

<?php include "bawah.php"; ?>hp";
?>
