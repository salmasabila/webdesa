<!-- Services Start -->
<div id="layanan" class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" style="background-color: #ffffff;">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="text-uppercase" style="color: var(--secondary); font-weight: 600; letter-spacing: 2px;">Layanan</h5>
            <h1 class="mb-0 fw-bold">Layanan Masyarakat</h1>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $query_layanan = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY id ASC");
            $icons = ['bi-file-earmark-text', 'bi-shield-check', 'bi-heart-pulse', 'bi-shop', 'bi-building', 'bi-people', 'bi-globe'];
            $delay = 0.2;
            $i = 0;
            while($data_layanan = mysqli_fetch_array($query_layanan)){
                $icon = $icons[$i % count($icons)];
            ?>
            <div class="col-lg-3 col-md-6 wow zoomIn" data-wow-delay="<?= $delay ?>s">
                <div class="card card-modern border-0 text-center p-4 h-100 service-item shadow-sm">
                    <div class="service-icon mb-4 mx-auto rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background-color: var(--light);">
                        <i class="bi <?= $icon ?> text-primary fs-1"></i>
                    </div>
                    <h5 class="fw-bold mb-3"><?= htmlspecialchars($data_layanan['judul'] ?? ''); ?></h5>
                    <?php
                        $raw_isi = $data_layanan['isi'] ?? '';
                        $clean_isi = strip_tags(html_entity_decode($raw_isi, ENT_QUOTES, 'UTF-8'));
                        $clean_isi = str_replace(["\xc2\xa0", "&nbsp;"], ' ', $clean_isi);
                        $clean_isi = trim(preg_replace('/\s+/', ' ', $clean_isi));
                    ?>
                    <p class="text-muted mb-3" style="font-size: 0.9rem;"><?= htmlspecialchars(cutText2($clean_isi, 60)) . '...'; ?></p>
                    <div class="d-flex flex-wrap justify-content-center gap-2 mt-auto">
                        <span class="badge badge-modern badge-info"><i class="bi bi-clock"></i> 1 Hari Kerja</span>
                        <span class="badge badge-modern badge-success"><i class="bi bi-check2-circle"></i> Gratis</span>
                    </div>
                    <a href="layanan.php?id=<?= urlencode(encrypt($data_layanan['id'])); ?>" class="stretched-link"></a>
                </div>
            </div>
            <?php 
                $delay += 0.2;
                if($delay > 0.8) $delay = 0.2;
                $i++;
            } 
            ?>
        </div>
    </div>
</div>
<!-- Services End -->
<style>
    .service-item {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .service-item:hover {
        transform: translateY(-10px);
    }
    .service-item .service-icon {
        transition: all 0.4s ease;
    }
    .service-item:hover .service-icon {
        background-color: var(--primary) !important;
    }
    .service-item:hover .service-icon i {
        color: white !important;
    }
</style>
