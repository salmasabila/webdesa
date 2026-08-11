<!-- About Start -->
<?php 
try {
    $b = mysqli_query($koneksi, "SELECT * FROM about LIMIT 1");
    $bb = mysqli_fetch_array($b);
} catch (Exception $e) {}
?>
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" style="background-color: #ffffff;">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="position-relative h-100 card-modern">
                    <img class="w-100 h-100 object-fit-cover" src="img/<?= htmlspecialchars($bb['gambar'] ?? 'desa.jpg'); ?>" alt="Tentang Desa" style="min-height: 400px;">
                    <div class="position-absolute bottom-0 end-0 bg-primary text-white p-4 m-4 rounded-4 shadow-sm" style="background: rgba(15, 118, 110, 0.9) !important; backdrop-filter: blur(5px);">
                        <h4 class="text-white mb-0 fw-bold">Profil Desa</h4>
                        <p class="mb-0 text-white-50"><?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="section-title position-relative pb-3 mb-4">
                    <h5 class="text-uppercase" style="color: var(--secondary); font-weight: 600; letter-spacing: 2px;">Tentang <?= htmlspecialchars($aa['nama'] ?? 'Desa'); ?></h5>
                    <h1 class="mb-0 fw-bold" style="color: var(--dark-text); font-size: 2.5rem;"><?= htmlspecialchars($bb['judul'] ?? 'Mengenal Lebih Dekat'); ?></h1>
                </div>
                <p class="mb-4 text-muted fs-6 lh-lg">
                    <?php
                    $ket = $bb['ket'] ?? '';
                    echo cutText2(strip_tags($ket), 400, 1) . '...';
                    ?>
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center card-modern p-3">
                            <i class="bi bi-people-fill text-primary fs-3 me-3"></i>
                            <h6 class="mb-0 fw-bold">Masyarakat Ramah</h6>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center card-modern p-3">
                            <i class="bi bi-house-door-fill text-primary fs-3 me-3"></i>
                            <h6 class="mb-0 fw-bold">Infrastruktur Maju</h6>
                        </div>
                    </div>
                </div>
                <?php
                // Fetch the ID for Strategi
                $q_prof = mysqli_query($koneksi, "SELECT id FROM konten WHERE judul LIKE '%strategi%' LIMIT 1");
                $row_prof = mysqli_fetch_array($q_prof);
                $id_prof = $row_prof ? $row_prof['id'] : 1;
                ?>
                <a href="konten.php?id=<?= urlencode(encrypt($id_prof)); ?>" class="btn btn-primary py-3 px-5 rounded-pill shadow-sm fw-bold transition-all">Baca Selengkapnya <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
</div>
<!-- About End -->
