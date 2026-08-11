<!-- Facts/Stats Start -->
<div class="container-fluid py-5 position-relative z-index-10">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <?php 
            try {
                $p = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk");
                $pp = mysqli_fetch_array($p);
                $pl = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE jk='L'");
                $ppl = mysqli_fetch_array($pl);
                $ppp = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE jk='P'");
                $pppp = mysqli_fetch_array($ppp);
            } catch (Exception $e) {
                $pp['jum'] = $ppl['jum'] = $pppp['jum'] = 0;
            }
            ?>
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.1s">
                <div class="stat-box card-modern d-flex align-items-center p-4">
                    <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded-circle me-4 shadow" style="width: 70px; height: 70px;">
                        <i class="bi bi-people-fill fs-2"></i>
                    </div>
                    <div>
                        <h2 class="display-5 text-dark fw-bold mb-1" data-toggle="counter-up"><?= $pp['jum'] ?? 0; ?></h2>
                        <p class="mb-0 text-muted fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">Total Penduduk</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.3s">
                <div class="stat-box card-modern d-flex align-items-center p-4">
                    <div class="text-white d-flex align-items-center justify-content-center rounded-circle me-4 shadow" style="width: 70px; height: 70px; background-color: var(--secondary);">
                        <i class="bi bi-gender-male fs-2"></i>
                    </div>
                    <div>
                        <h2 class="display-5 text-dark fw-bold mb-1" data-toggle="counter-up"><?= $ppl['jum'] ?? 0; ?></h2>
                        <p class="mb-0 text-muted fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">Laki-Laki</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.6s">
                <div class="stat-box card-modern d-flex align-items-center p-4">
                    <div class="text-white d-flex align-items-center justify-content-center rounded-circle me-4 shadow" style="width: 70px; height: 70px; background-color: var(--accent);">
                        <i class="bi bi-gender-female fs-2"></i>
                    </div>
                    <div>
                        <h2 class="display-5 text-dark fw-bold mb-1" data-toggle="counter-up"><?= $pppp['jum'] ?? 0; ?></h2>
                        <p class="mb-0 text-muted fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">Perempuan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Facts End -->
