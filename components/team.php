<!-- Team Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" style="background-color: #ffffff;">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="text-uppercase" style="color: var(--secondary); font-weight: 600; letter-spacing: 2px;">Struktur Organisasi</h5>
            <h1 class="mb-0 fw-bold">Perangkat Desa <?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?></h1>
        </div>
        <div class="row g-4 justify-content-center">
            <?php 
            try {
                $a5 = mysqli_query($koneksi, "SELECT * FROM dokter ORDER BY id ASC LIMIT 4");
                if (mysqli_num_rows($a5) > 0) {
                    while ($aa5 = mysqli_fetch_array($a5)) {
            ?>
            <div class="col-lg-3 col-md-6 wow slideInUp" data-wow-delay="0.3s">
                <div class="team-item bg-white text-center rounded-4 overflow-hidden shadow-sm h-100 transition-all border">
                    <div class="position-relative overflow-hidden" style="height: 300px;">
                        <?php $img_src = !empty($aa5['gambar']) ? htmlspecialchars($aa5['gambar']) : 'user.png'; ?>
                        <img class="img-fluid w-100 h-100 object-fit-cover" src="img/<?= $img_src; ?>" alt="<?= htmlspecialchars($aa5['judul']); ?>">
                    </div>
                    <div class="p-4">
                        <h5 class="text-dark fw-bold mb-1"><?= htmlspecialchars($aa5['judul']); ?></h5>
                        <p class="mb-0 fw-medium" style="color: var(--secondary);"><?= htmlspecialchars($aa5['ket']); ?></p>
                    </div>
                </div>
            </div>
            <?php 
                    }
                } else {
                    echo "<div class='col-12 text-center text-muted'>Data perangkat desa belum tersedia.</div>";
                }
            } catch (Exception $e) {}
            ?>
        </div>
        <div class="text-center mt-5 wow fadeInUp" data-wow-delay="0.5s">
            <a href="perangkat.php" class="btn btn-outline-primary py-3 px-5 rounded-pill fw-bold">Lihat Seluruh Perangkat</a>
        </div>
    </div>
</div>
<!-- Team End -->
<style>
    .team-item {
        border-color: rgba(0,0,0,0.05) !important;
    }
    .team-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .team-item img {
        transition: transform 0.5s ease;
    }
    .team-item:hover img {
        transform: scale(1.05);
    }
</style>
