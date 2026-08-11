<!-- Blog Start -->
<div class="container-fluid bg-white py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="text-uppercase" style="color: var(--secondary); font-weight: 600; letter-spacing: 2px;">Kabar Terbaru</h5>
            <h1 class="mb-0 fw-bold">Berita & Informasi Desa</h1>
        </div>
        <div class="row g-4 justify-content-center">
            <?php 
            try {
                $a4 = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC LIMIT 3");
                if(mysqli_num_rows($a4) > 0) {
                    $idx = 0;
                    while ($aa4 = mysqli_fetch_array($a4)) {
                        $tanggal = date('d M Y', strtotime($aa4['tanggal']));
                        $judul = htmlspecialchars($aa4['judul']);
                        
                        $clean_isi = strip_tags($aa4['isi']);
                        $clean_isi = str_replace(['&mdash;', '&ndash;', '&nbsp;', '&quot;', '&#39;', '&rdquo;', '&ldquo;'], ['-', '-', ' ', '"', "'", '"', '"'], $clean_isi);
                        $clean_isi = html_entity_decode($clean_isi, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        
                        $isi = cutText2($clean_isi, 120, 1) . '...';
                        $gambar = htmlspecialchars($aa4['gambar']);
                        $id_encrypt = urlencode(encrypt($aa4['id']));
                        $colorClass = 'bg-white';
                        $idx++;
            ?>
            <div class="col-lg-4 col-md-6 wow slideInUp" data-wow-delay="0.3s">
                <div class="card-modern <?= $colorClass; ?> blog-item h-100 d-flex flex-column overflow-hidden transition-all">
                    <div class="position-relative overflow-hidden" style="height: 250px;">
                        <img class="img-fluid w-100 h-100 object-fit-cover" src="img/<?= $gambar; ?>" alt="<?= $judul; ?>" style="transition: 0.5s;">
                        <div class="position-absolute top-0 start-0 bg-primary text-white mt-3 py-1 px-3 fw-bold shadow-sm" style="border-radius: 0 20px 20px 0; font-size: 0.85rem;">
                            Info Desa
                        </div>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex text-muted mb-3" style="font-size: 0.85rem;">
                            <small class="me-3 d-flex align-items-center"><i class="bi bi-person me-2 fs-5" style="color: #0F766E !important;"></i>Admin</small>
                            <small class="d-flex align-items-center"><i class="bi bi-calendar-date text-primary me-2 fs-5"></i><?= $tanggal; ?></small>
                        </div>
                        <h5 class="fw-bold mb-3 lh-base text-dark"><?= cutText2($judul, 50, 1) . (strlen($judul)>50 ? '...' : ''); ?></h5>
                        <p class="text-muted flex-grow-1"><?= $isi; ?></p>
                        <a class="fw-bold text-decoration-none mt-auto text-uppercase d-inline-flex align-items-center" href="detail.php?id=<?= $id_encrypt; ?>" style="color: #0F766E !important;">
                            Baca Selengkapnya <i class="bi bi-arrow-right ms-2 fs-5 transition-all"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php 
                    }
                } else {
                    echo "<div class='col-12 text-center text-muted'>Belum ada berita.</div>";
                }
            } catch (Exception $e) {}
            ?>
        </div>
        <div class="text-center mt-5 wow fadeInUp" data-wow-delay="0.5s">
            <a href="berita.php" class="btn btn-outline-primary py-3 px-5 rounded-pill fw-bold">Lihat Semua Berita</a>
        </div>
    </div>
</div>
<!-- Blog End -->
<style>
    .blog-item {
        border: 1px solid rgba(0,0,0,0.05);
    }
    .blog-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .blog-item:hover img {
        transform: scale(1.1);
    }
    .blog-item a i {
        transition: transform 0.3s;
    }
    .blog-item:hover a i {
        transform: translateX(5px);
    }
</style>
