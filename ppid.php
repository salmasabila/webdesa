<?php
include "atas.php";
include_once  "config.php";
try {
    $id = isset($_REQUEST['id']) ? urldecode(decrypt($_REQUEST['id'])) : '';
    $kk = ['judul' => 'PPID Desa', 'gambar' => 'default.jpg', 'isi' => 'Konten tidak ditemukan.'];
    if (!empty($id)) {
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM profil_ppid WHERE id=?");
        mysqli_stmt_bind_param($stmt, "s", $id);
        mysqli_stmt_execute($stmt);
        $k = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($k) > 0) {
            $kk = mysqli_fetch_array($k);
        }
    }
} catch (Exception $e) {
}
?>

<!-- Header Start -->
<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px; background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(15, 118, 110, 0.9)), url(img/desa.jpg) center center no-repeat; background-size: cover;">
    <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
            <h1 class="display-4 text-white animated zoomIn"><?= htmlspecialchars($kk['judul']); ?></h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white">PPID</span>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Content Start -->
<?php if (isset($kk['id']) && $kk['id'] == 3) : ?>
    <!-- CUSTOM UI TUGAS DAN WEWENANG PPID -->
    <style>
        :root {
            --db-primary: #0F766E;
            --db-secondary: #14B8A6;
            --db-bg: #ffffff;
            --db-text: #000000;
            --db-text-muted: #4b5563;
            --db-shadow: 0 10px 30px rgba(15, 118, 110, 0.08);
            --db-hover-shadow: 0 15px 40px rgba(15, 118, 110, 0.15);
            --db-radius: 20px;
        }

        .resp-card {
            background: #ffffff;
            border-radius: var(--db-radius);
            padding: 30px;
            border: 1px solid rgba(78, 52, 46, 0.05);
            box-shadow: var(--db-shadow);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .resp-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--db-primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .resp-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--db-hover-shadow);
        }

        .resp-card:hover::before {
            transform: scaleX(1);
        }

        .resp-icon {
            font-size: 2.5rem;
            color: var(--db-secondary);
            margin-bottom: 20px;
            display: inline-block;
        }

        .resp-card h4 {
            font-size: 1.15rem;
            margin-bottom: 15px;
            color: var(--db-primary);
            font-weight: 700;
        }

        .resp-card p {
            color: var(--db-text-muted);
            margin: 0;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .highlight-section {
            background: var(--db-primary);
            color: #ffffff;
            padding: 60px 0;
            border-radius: 40px;
            margin: 60px 0;
        }

        .wewenang-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--db-radius);
            padding: 25px;
            height: 100%;
            transition: all 0.3s ease;
        }

        .wewenang-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-5px);
        }

        .wewenang-card .w-icon {
            font-size: 2rem;
            color: #ffffff;
            margin-bottom: 15px;
        }

        .wewenang-card h4 {
            color: #ffffff;
            font-size: 1.15rem;
            font-weight: 700;
        }

        .wewenang-card p {
            color: rgba(255, 255, 255, 0.85);
            margin: 0;
            font-size: 0.9rem;
        }
    </style>

    <div class="container-fluid py-5" style="background-color: var(--db-bg);">
        <div class="container py-4">

            <div class="text-center mb-5 wow fadeInUp">
                <h2 class="fw-bold" style="color: var(--db-primary);">Tanggung Jawab PPID Desa</h2>
                <p style="color: var(--db-text-muted);">Tugas utama dalam proses penyimpanan, pendokumentasian, penyediaan, dan pelayanan Informasi Publik.</p>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="resp-card">
                        <i class="bi bi-folder-check resp-icon"></i>
                        <h4>Penyimpanan & Pendokumentasian</h4>
                        <p>Mengkoordinasikan penyimpanan dan pendokumentasian seluruh Informasi Publik Desa yang berada di Badan Publik Desa.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="resp-card">
                        <i class="bi bi-diagram-3 resp-icon"></i>
                        <h4>Koordinasi Pengelolaan</h4>
                        <p>Berkoordinasi dengan Pemerintah Kabupaten dalam hal pengelolaan seluruh Informasi Publik Desa secara terintegrasi.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="resp-card">
                        <i class="bi bi-collection resp-icon"></i>
                        <h4>Pengumpulan Informasi</h4>
                        <p>Mengkoordinasikan pengumpulan seluruh Informasi Publik secara fisik dari setiap Badan Publik Desa.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="resp-card">
                        <i class="bi bi-arrow-repeat resp-icon"></i>
                        <h4>Pemutakhiran Daftar</h4>
                        <p>Pendataan Informasi Publik untuk pembuatan dan pemutakhiran Daftar Informasi Publik Desa paling sedikit sebulan sekali.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="resp-card">
                        <i class="bi bi-person-lines-fill resp-icon"></i>
                        <h4>Penyediaan & Pelayanan</h4>
                        <p>Mengkoordinasikan penyediaan dan pelayanan seluruh Informasi Publik Desa di bawah penguasaan Badan Publik.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="resp-card">
                        <i class="bi bi-megaphone resp-icon"></i>
                        <h4>Pengumuman Publik</h4>
                        <p>Penyediaan dan pelayanan Informasi Publik Desa melalui media pengumuman yang efektif dan mudah dipahami.</p>
                    </div>
                </div>
            </div>

            <!-- Highlight Wewenang -->
            <div class="highlight-section px-4 px-md-5 shadow-lg wow fadeInUp" data-wow-delay="0.2s">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-3 text-white">Wewenang Utama PPID</h2>
                    <p class="opacity-75">Otoritas dalam melaksanakan tugas dan tanggung jawab Keterbukaan Informasi Publik.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="wewenang-card">
                            <i class="bi bi-people-fill w-icon"></i>
                            <h4>Koordinasi Pelayanan</h4>
                            <p>Mengkoordinasikan setiap Badan Publik Desa dalam melaksanakan pelayanan Informasi Publik terpadu.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="wewenang-card">
                            <i class="bi bi-search w-icon"></i>
                            <h4>Penetapan Keterbukaan</h4>
                            <p>Memutuskan suatu Informasi Publik dapat diakses publik atau tidak berdasarkan pengujian konsekuensi.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="wewenang-card">
                            <i class="bi bi-x-circle w-icon"></i>
                            <h4>Penolakan Permohonan</h4>
                            <p>Menolak permohonan secara tertulis apabila Informasi yang dimohon termasuk informasi yang dikecualikan/rahasia.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="wewenang-card">
                            <i class="bi bi-person-workspace w-icon"></i>
                            <h4>Penugasan Petugas</h4>
                            <p>Menugaskan pejabat fungsional/petugas informasi untuk membuat dan memutakhirkan Daftar Informasi Publik.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
<?php else : ?>
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-8">
                    <!-- Detail Start -->
                    <div class="mb-5 bg-white shadow-sm p-4 p-md-5 rounded-3">
                        <?php if (!empty($kk['gambar']) && file_exists("img/" . $kk['gambar'])) : ?>
                            <div class="position-relative overflow-hidden rounded mb-5 shadow-sm">
                                <img loading="lazy" class="img-fluid w-100" src="img/<?= htmlspecialchars($kk['gambar']); ?>" alt="<?= htmlspecialchars($kk['judul']); ?>" style="object-fit: cover; max-height: 500px;">
                            </div>
                        <?php endif; ?>

                        <h2 class="mb-4 text-dark fw-bold"><?= htmlspecialchars($kk['judul']); ?></h2>

                        <div class="d-flex mb-4 text-muted small border-bottom pb-3">
                            <span class="me-3"><i class="bi bi-person text-primary me-2"></i>Admin PPID</span>
                            <span><i class="bi bi-folder2-open text-primary me-2"></i>Informasi Publik</span>
                        </div>

                        <div class="content-body lh-lg" style="color: #000 !important; font-size: 1.05rem;">
                            <?php
                            $judul_lower = strtolower($kk['judul'] ?? '');
                            $is_tata_cara = strpos($judul_lower, 'tata cara permohonan informasi') !== false;
                            $is_keberatan = strpos($judul_lower, 'keberatan') !== false;
                            $is_pengaduan = strpos($judul_lower, 'pengaduan') !== false;
                            $is_sengketa = strpos($judul_lower, 'sengketa') !== false;
                            $is_alur = !$is_tata_cara && !$is_keberatan && !$is_pengaduan && !$is_sengketa && (strpos($judul_lower, 'alur') !== false || strpos($judul_lower, 'mekanisme') !== false || strpos($judul_lower, 'tata cara') !== false) && strpos($judul_lower, 'informasi') !== false;

                            if ($is_pengaduan) :
                                $plain_text = strip_tags(html_entity_decode($kk['isi'] ?? ''));
                                $fb = preg_match('/Facebook\s*:\s*([^\n\r]+)/i', $plain_text, $m) ? trim($m[1]) : 'Pemerintah Desa Purwosuman';
                                $ig = preg_match('/Instagram\s*:\s*([^\n\r]+)/i', $plain_text, $m) ? trim($m[1]) : 'Pemerintah Desa Purwosuman';
                                $tiktok = preg_match('/Tiktok\s*:\s*([^\n\r]+)/i', $plain_text, $m) ? trim($m[1]) : 'Pemerintah Desa Purwosuman';
                                $email = preg_match('/Email\s*:\s*([^\n\r]+)/i', $plain_text, $m) ? trim($m[1]) : 'surat-desa@purwosuman-sragen.desa.id';
                                $website = preg_match('/Website\s*:\s*([^\n\r]+)/i', $plain_text, $m) ? trim($m[1]) : 'https://purwosuman.desa.id/';
                                $whatsapp = preg_match('/nomor\s*([+0-9\-\s]+)/i', $plain_text, $m) ? trim($m[1]) : '+62 852-9315-5333';
                                $link_aduan = preg_match('/href=["\']([^"\']+)["\']/i', $kk['isi'], $m) ? trim($m[1]) : 'https://shorturl.at/FGAx8';
                            ?>
                                <style>
                                    .pengaduan-banner {
                                        background: #0F766E;
                                        color: #ffffff;
                                        border-radius: 20px;
                                        padding: 40px;
                                        margin-bottom: 40px;
                                        box-shadow: 0 10px 25px rgba(15, 118, 110, 0.2);
                                    }

                                    .stat-box {
                                        background: #fff;
                                        border-radius: 15px;
                                        padding: 25px 20px;
                                        text-align: center;
                                        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
                                        transition: transform 0.3s;
                                        border-bottom: 4px solid #0F766E;
                                        height: 100%;
                                    }

                                    .stat-box:hover {
                                        transform: translateY(-5px);
                                    }

                                    .stat-box i {
                                        font-size: 2.5rem;
                                        color: #0F766E;
                                        margin-bottom: 15px;
                                        display: block;
                                    }

                                    .stat-box p {
                                        font-weight: 700;
                                        color: #333;
                                        margin: 0;
                                    }

                                    .kanal-card {
                                        background: #fff;
                                        border-radius: 20px;
                                        padding: 25px;
                                        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
                                        border: 1px solid rgba(15, 118, 110, 0.1);
                                        transition: all 0.3s;
                                        height: 100%;
                                        display: flex;
                                        flex-direction: column;
                                    }

                                    .kanal-card:hover {
                                        transform: translateY(-5px);
                                        box-shadow: 0 10px 25px rgba(15, 118, 110, 0.15);
                                        border-color: rgba(15, 118, 110, 0.3);
                                    }

                                    .kanal-card p {
                                        word-break: break-word;
                                        overflow-wrap: anywhere;
                                    }

                                    .stepper-container {
                                        display: flex;
                                        justify-content: space-between;
                                        align-items: flex-start;
                                        position: relative;
                                        margin: 40px 0;
                                    }

                                    .stepper-line {
                                        position: absolute;
                                        top: 35px;
                                        left: 10%;
                                        right: 10%;
                                        height: 4px;
                                        background: rgba(2, 132, 199, 0.2);
                                        z-index: 1;
                                    }

                                    .stepper-item {
                                        text-align: center;
                                        position: relative;
                                        z-index: 2;
                                        width: 18%;
                                    }

                                    .stepper-icon {
                                        width: 70px;
                                        height: 70px;
                                        background: #ffffff;
                                        border: 4px solid #14B8A6;
                                        border-radius: 50%;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        font-size: 1.8rem;
                                        color: #14B8A6;
                                        margin: 0 auto 15px auto;
                                        box-shadow: 0 5px 15px rgba(2, 132, 199, 0.2);
                                        transition: all 0.3s;
                                    }

                                    .stepper-item:hover .stepper-icon {
                                        background: #14B8A6;
                                        color: #ffffff;
                                        transform: scale(1.1);
                                    }

                                    .stepper-item h6 {
                                        color: #0F766E;
                                        font-weight: 700;
                                        line-height: 1.4;
                                    }

                                    @media (max-width: 991px) {
                                        .stepper-container {
                                            flex-direction: column;
                                            align-items: flex-start;
                                            padding-left: 30px;
                                        }

                                        .stepper-line {
                                            left: 63px;
                                            top: 0;
                                            bottom: 0;
                                            width: 4px;
                                            height: 100%;
                                            right: auto;
                                        }

                                        .stepper-item {
                                            width: 100%;
                                            display: flex;
                                            align-items: center;
                                            text-align: left;
                                            margin-bottom: 30px;
                                        }

                                        .stepper-icon {
                                            margin: 0 20px 0 0;
                                        }
                                    }

                                    .cta-card {
                                        background: #0F766E;
                                        border-radius: 20px;
                                        position: relative;
                                        overflow: hidden;
                                        padding: 50px 30px;
                                        text-align: center;
                                        box-shadow: 0 15px 35px rgba(15, 118, 110, 0.3);
                                    }

                                    .cta-card::after {
                                        content: '\F334';
                                        font-family: 'bootstrap-icons';
                                        position: absolute;
                                        right: -20px;
                                        bottom: -30px;
                                        font-size: 15rem;
                                        color: rgba(255, 255, 255, 0.1);
                                        z-index: 1;
                                        pointer-events: none;
                                    }

                                    .cta-card>* {
                                        position: relative;
                                        z-index: 2;
                                    }

                                    .cta-btn {
                                        background: #ffffff;
                                        color: #0F766E;
                                        border-radius: 50px;
                                        padding: 15px 40px;
                                        font-weight: 800;
                                        font-size: 1.2rem;
                                        transition: all 0.3s;
                                        border: none;
                                        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
                                        text-decoration: none;
                                        display: inline-flex;
                                        align-items: center;
                                        gap: 10px;
                                    }

                                    .cta-btn:hover {
                                        transform: translateY(-3px);
                                        box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
                                        color: #14B8A6;
                                    }
                                </style>

                                <div class="pengaduan-banner wow fadeInUp">
                                    <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
                                        <i class="bi bi-megaphone-fill" style="font-size: 3.5rem; color: #fff;"></i>
                                        <div>
                                            <h4 class="text-white mb-2 fw-bold">Layanan Pengaduan Masyarakat</h4>
                                            <p class="mb-0" style="color: #ffffff !important; font-style: italic; opacity: 0.9; font-size: 1.05rem; line-height: 1.6;">"Masyarakat dapat menyampaikan pengaduan, kritik, saran, maupun laporan terkait pelayanan publik Pemerintah Desa Purwosuman melalui kanal resmi yang tersedia."</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-5 wow fadeInUp">
                                    <div class="col-md-3 col-6">
                                        <div class="stat-box"><i class="bi bi-phone"></i>
                                            <p>6 Kanal Pengaduan</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="stat-box"><i class="bi bi-lightning-charge"></i>
                                            <p>Respon Cepat</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="stat-box"><i class="bi bi-shield-lock"></i>
                                            <p>Data Terjaga</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="stat-box"><i class="bi bi-people"></i>
                                            <p>Pelayanan Transparan</p>
                                        </div>
                                    </div>
                                </div>

                                <h4 class="mb-4 fw-bold" style="color:#0F766E;">Kanal Pengaduan</h4>
                                <div class="row g-4 mb-5 wow fadeInUp">
                                    <div class="col-lg-4 col-md-6">
                                        <div class="kanal-card">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <i class="bi bi-facebook" style="color:#1877F2; font-size: 2rem;"></i>
                                                <h5 class="m-0 fw-bold" style="color:#0F766E;">Facebook</h5>
                                            </div>
                                            <p class="mb-0 flex-grow-1" style="font-size:0.95rem; font-weight:600; color:#000 !important;"><?= htmlspecialchars($fb) ?></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="kanal-card">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <i class="bi bi-instagram" style="color:#E4405F; font-size: 2rem;"></i>
                                                <h5 class="m-0 fw-bold" style="color:#0F766E;">Instagram</h5>
                                            </div>
                                            <p class="mb-0 flex-grow-1" style="font-size:0.95rem; font-weight:600; color:#000 !important;"><?= htmlspecialchars($ig) ?></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="kanal-card">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <i class="bi bi-tiktok" style="color:#000000; font-size: 2rem;"></i>
                                                <h5 class="m-0 fw-bold" style="color:#0F766E;">TikTok</h5>
                                            </div>
                                            <p class="mb-0 flex-grow-1" style="font-size:0.95rem; font-weight:600; color:#000 !important;"><?= htmlspecialchars($tiktok) ?></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="kanal-card">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <i class="bi bi-envelope-fill" style="color:#EA4335; font-size: 2rem;"></i>
                                                <h5 class="m-0 fw-bold" style="color:#0F766E;">Email</h5>
                                            </div>
                                            <p class="mb-4 flex-grow-1" style="font-size:0.95rem; font-weight:600; color:#000 !important;"><?= htmlspecialchars($email) ?></p>
                                            <a href="mailto:<?= htmlspecialchars($email) ?>" class="btn btn-outline-primary rounded-pill w-100">Kirim Email</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="kanal-card">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <i class="bi bi-globe2" style="color:#14B8A6; font-size: 2rem;"></i>
                                                <h5 class="m-0 fw-bold" style="color:#0F766E;">Website</h5>
                                            </div>
                                            <p class="mb-4 flex-grow-1" style="font-size:0.95rem; font-weight:600; color:#000 !important;"><?= htmlspecialchars($website) ?></p>
                                            <a href="<?= htmlspecialchars($website) ?>" target="_blank" class="btn btn-outline-primary rounded-pill w-100">Kunjungi Website</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="kanal-card">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <i class="bi bi-whatsapp" style="color:#25D366; font-size: 2rem;"></i>
                                                <h5 class="m-0 fw-bold" style="color:#0F766E;">WhatsApp</h5>
                                            </div>
                                            <p class="mb-4 flex-grow-1" style="font-size:0.95rem; font-weight:600; color:#000 !important;"><?= htmlspecialchars($whatsapp) ?></p>
                                            <?php
                                            $wa_clean = preg_replace('/[^0-9]/', '', $whatsapp);
                                            if (substr($wa_clean, 0, 2) !== '62' && substr($wa_clean, 0, 1) === '0') $wa_clean = '62' . substr($wa_clean, 1);
                                            ?>
                                            <a href="https://wa.me/<?= $wa_clean ?>" target="_blank" class="btn btn-outline-primary rounded-pill w-100">Hubungi Kami</a>
                                        </div>
                                    </div>
                                </div>

                                <h4 class="mb-4 fw-bold" style="color:#0F766E;">Alur Pengaduan</h4>
                                <div class="stepper-container wow fadeInUp mb-5">
                                    <div class="stepper-line d-none d-lg-block"></div>
                                    <div class="stepper-item">
                                        <div class="stepper-icon"><i class="bi bi-send-fill"></i></div>
                                        <h6>Sampaikan Pengaduan</h6>
                                    </div>
                                    <div class="stepper-item">
                                        <div class="stepper-icon"><i class="bi bi-inbox-fill"></i></div>
                                        <h6>Aduan Diterima</h6>
                                    </div>
                                    <div class="stepper-item">
                                        <div class="stepper-icon"><i class="bi bi-search"></i></div>
                                        <h6>Verifikasi Aduan</h6>
                                    </div>
                                    <div class="stepper-item">
                                        <div class="stepper-icon"><i class="bi bi-gear-fill"></i></div>
                                        <h6>Tindak Lanjut</h6>
                                    </div>
                                    <div class="stepper-item">
                                        <div class="stepper-icon"><i class="bi bi-check-circle-fill"></i></div>
                                        <h6>Penyelesaian Aduan</h6>
                                    </div>
                                </div>

                                <div class="cta-card wow fadeInUp mb-5">
                                    <h2 class="fw-bold mb-3" style="color: #ffffff !important;">🚨 Aduan Masyarakat Online</h2>
                                    <p class="mb-4 lead" style="color: #ffffff !important;">Sampaikan laporan Anda secara resmi melalui sistem terpadu kami.</p>
                                    <a href="layanan.php?id=<?= urlencode(encrypt('16')) ?>" class="cta-btn">
                                        <i class="bi bi-pencil-square"></i> Buat Pengaduan
                                    </a>
                                </div>

                            <?php elseif ($is_sengketa) :
                                $plain_text = strip_tags(html_entity_decode($kk['isi'] ?? ''));
                                $t1 = preg_match('/(Upaya penyelesaian Sengketa Informasi Publik diajukan dalam waktu[^.]+14[^.]+hari kerja[^.]+)/i', $plain_text, $m) ? ucfirst(trim($m[1])) . '.' : 'Batas pengajuan sengketa setelah menerima tanggapan tertulis dari Atasan PPID.';
                                $t2 = preg_match('/(Komisi Informasi Pusat mulai mengupayakan[^.]+14[^.]+hari kerja[^.]+)/i', $plain_text, $m) ? ucfirst(trim($m[1])) . '.' : 'Komisi Informasi mulai memproses sengketa melalui mediasi atau ajudikasi nonlitigasi.';
                                $t3 = preg_match('/(Proses penyelesaian sengketa informasi[^.]+100[^.]+hari kerja[^.]*)/i', $plain_text, $m) ? ucfirst(trim($m[1])) . '.' : 'Maksimal waktu penyelesaian sengketa informasi.';
                                $hero_desc = preg_match('/(Upaya penyelesaian sengketa Informasi Publik diajukan kepada[^.]+memuaskan Pemohon Informasi Publik)/i', $plain_text, $m) ? ucfirst(trim($m[1])) . '.' : 'Pemohon informasi publik dapat menempuh penyelesaian sengketa informasi apabila tanggapan atas keberatan yang diajukan kepada Atasan PPID tidak memberikan hasil yang memuaskan.';
                            ?>
                                <style>
                                    .sengketa-banner {
                                        background: #0F766E;
                                        color: #ffffff;
                                        border-radius: 20px;
                                        padding: 40px;
                                        margin-bottom: 50px;
                                        box-shadow: 0 10px 25px rgba(15, 118, 110, 0.2);
                                    }

                                    .sengketa-flow {
                                        position: relative;
                                        padding: 20px 0;
                                    }

                                    .flow-card {
                                        background: #fff;
                                        border-radius: 15px;
                                        padding: 20px;
                                        text-align: center;
                                        border: 2px solid #14B8A6;
                                        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
                                        position: relative;
                                        z-index: 2;
                                        margin: 0 auto;
                                        max-width: 350px;
                                        transition: transform 0.3s;
                                    }

                                    .flow-card:hover {
                                        transform: translateY(-5px);
                                    }

                                    .flow-card.danger {
                                        border-color: #dc3545;
                                    }

                                    .flow-card.success {
                                        border-color: #0F766E;
                                        background: #fff;
                                        color: #000;
                                    }

                                    .flow-card.success h6 {
                                        color: #000 !important;
                                    }

                                    .flow-card.success i {
                                        color: #0F766E !important;
                                    }

                                    .flow-card h6 {
                                        margin: 0;
                                        font-weight: 700;
                                        font-size: 1.1rem;
                                    }

                                    .flow-card i {
                                        font-size: 2rem;
                                        margin-bottom: 10px;
                                        display: block;
                                    }

                                    .flow-arrow {
                                        text-align: center;
                                        color: #14B8A6;
                                        font-size: 2.5rem;
                                        margin: 5px 0;
                                        line-height: 1;
                                    }

                                    .flow-split {
                                        display: flex;
                                        justify-content: center;
                                        gap: 20px;
                                        margin: 0 auto;
                                        max-width: 600px;
                                    }

                                    .flow-split .flow-card {
                                        max-width: 280px;
                                        width: 100%;
                                    }

                                    @media (max-width: 767.98px) {
                                        .flow-split {
                                            flex-direction: column;
                                            align-items: center;
                                            gap: 10px;
                                        }

                                        .flow-split .flow-card {
                                            max-width: 350px;
                                        }
                                    }

                                    .time-card-horizontal {
                                        background: #fff;
                                        border-radius: 20px;
                                        padding: 25px 30px;
                                        border-left: 5px solid #0F766E;
                                        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
                                        transition: transform 0.3s;
                                        display: flex;
                                        align-items: center;
                                        gap: 30px;
                                    }

                                    .time-card-horizontal:hover {
                                        transform: translateY(-5px);
                                        box-shadow: 0 15px 30px rgba(15, 118, 110, 0.15);
                                    }

                                    .time-card-horizontal .time-left {
                                        text-align: center;
                                        min-width: 130px;
                                    }

                                    .time-card-horizontal .time-left h2 {
                                        color: #0F766E;
                                        font-weight: 800;
                                        font-size: 3rem;
                                        margin: 0;
                                        line-height: 1;
                                    }

                                    .time-card-horizontal .time-left span {
                                        font-size: 1rem;
                                        font-weight: 700;
                                        color: #333;
                                    }

                                    .time-card-horizontal .time-right {
                                        border-left: 2px dashed rgba(15, 118, 110, 0.2);
                                        padding-left: 30px;
                                    }

                                    .time-card-horizontal .time-right h5 {
                                        color: #0F766E;
                                        font-weight: 700;
                                        margin-bottom: 10px;
                                    }

                                    .time-card-horizontal .time-right p {
                                        color: #000 !important;
                                        margin: 0;
                                        line-height: 1.6;
                                        font-size: 0.95rem;
                                    }

                                    @media (max-width: 767.98px) {
                                        .time-card-horizontal {
                                            flex-direction: column;
                                            text-align: center;
                                            gap: 15px;
                                            padding: 20px;
                                        }

                                        .time-card-horizontal .time-right {
                                            border-left: none;
                                            border-top: 2px dashed rgba(15, 118, 110, 0.2);
                                            padding-left: 0;
                                            padding-top: 15px;
                                        }
                                    }

                                    .lembaga-card {
                                        background: #fff;
                                        border-radius: 20px;
                                        padding: 30px;
                                        text-align: center;
                                        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
                                        border: 1px solid rgba(15, 118, 110, 0.1);
                                        transition: all 0.3s;
                                        height: 100%;
                                    }

                                    .lembaga-card:hover {
                                        transform: translateY(-5px);
                                        border-color: #0F766E;
                                        box-shadow: 0 10px 25px rgba(15, 118, 110, 0.2);
                                    }

                                    .lembaga-icon {
                                        font-size: 3.5rem;
                                        color: #14B8A6;
                                        margin-bottom: 20px;
                                        display: block;
                                    }

                                    .lembaga-card h5 {
                                        color: #0F766E;
                                        font-weight: 700;
                                        margin-bottom: 10px;
                                    }
                                </style>

                                <div class="sengketa-banner wow fadeInUp">
                                    <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
                                        <i class="bi bi-briefcase-fill" style="font-size: 3.5rem; color: #fff;"></i>
                                        <div>
                                            <h4 class="text-white mb-2 fw-bold">Penyelesaian Sengketa Informasi Publik</h4>
                                            <p class="mb-0" style="color: #ffffff !important; font-style: italic; opacity: 0.9; font-size: 1.05rem; line-height: 1.6;">"<?= htmlspecialchars($hero_desc) ?>"</p>
                                        </div>
                                    </div>
                                </div>

                                <h4 class="mb-4 fw-bold text-center" style="color:#0F766E;">Alur Proses Penyelesaian</h4>
                                <div class="sengketa-flow mb-5 wow fadeInUp">
                                    <div class="flow-card">
                                        <i class="bi bi-file-earmark-text text-primary"></i>
                                        <h6 class="text-dark">Permohonan Informasi</h6>
                                    </div>
                                    <div class="flow-arrow"><i class="bi bi-arrow-down-short"></i></div>

                                    <div class="flow-card">
                                        <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                                        <h6 class="text-dark">Keberatan kepada Atasan PPID</h6>
                                    </div>
                                    <div class="flow-arrow"><i class="bi bi-arrow-down-short"></i></div>

                                    <div class="flow-card danger">
                                        <i class="bi bi-x-circle-fill text-danger"></i>
                                        <h6 class="text-dark">Tanggapan Tidak Memuaskan</h6>
                                    </div>
                                    <div class="flow-arrow"><i class="bi bi-arrow-down-short"></i></div>

                                    <div class="flow-card border-primary">
                                        <i class="bi bi-bank text-primary"></i>
                                        <h6 class="text-dark">Pengajuan Sengketa Informasi</h6>
                                    </div>
                                    <div class="flow-arrow"><i class="bi bi-arrow-down-short"></i></div>

                                    <div class="flow-split">
                                        <div class="flow-card">
                                            <i class="bi bi-people-fill text-info"></i>
                                            <h6 class="text-dark">Mediasi</h6>
                                        </div>
                                        <div class="flow-card">
                                            <i class="bi bi-hammer text-secondary"></i>
                                            <h6 class="text-dark">Ajudikasi Nonlitigasi</h6>
                                        </div>
                                    </div>
                                    <div class="flow-arrow"><i class="bi bi-arrow-down-short"></i></div>

                                    <div class="flow-card success">
                                        <i class="bi bi-check-circle-fill" style="color: #0F766E !important;"></i>
                                        <h6 style="color:#000 !important;">Penyelesaian Sengketa</h6>
                                    </div>
                                </div>

                                <h4 class="mb-4 fw-bold text-center" style="color:#0F766E;">Batas Waktu Layanan</h4>
                                <div class="row g-4 mb-5 wow fadeInUp">
                                    <div class="col-12">
                                        <div class="time-card-horizontal">
                                            <div class="time-left">
                                                <h2>14</h2>
                                                <span>Hari Kerja</span>
                                            </div>
                                            <div class="time-right">
                                                <h5><i class="bi bi-calendar-event me-2"></i>Batas Pengajuan</h5>
                                                <p><?= htmlspecialchars($t1) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="time-card-horizontal">
                                            <div class="time-left">
                                                <h2>14</h2>
                                                <span>Hari Kerja</span>
                                            </div>
                                            <div class="time-right">
                                                <h5><i class="bi bi-calendar-check me-2"></i>Proses Dimulai</h5>
                                                <p><?= htmlspecialchars($t2) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="time-card-horizontal">
                                            <div class="time-left">
                                                <h2>100</h2>
                                                <span>Hari Kerja</span>
                                            </div>
                                            <div class="time-right">
                                                <h5><i class="bi bi-hourglass-split me-2"></i>Waktu Maksimal</h5>
                                                <p><?= htmlspecialchars($t3) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h4 class="mb-4 fw-bold text-center" style="color:#0F766E;">Lembaga Penyelesaian Sengketa</h4>
                                <div class="row g-4 mb-5 wow fadeInUp">
                                    <div class="col-lg-4">
                                        <div class="lembaga-card">
                                            <i class="bi bi-building lembaga-icon"></i>
                                            <h5>Komisi Informasi Pusat</h5>
                                            <p class="text-muted mb-0">Tingkat Nasional</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="lembaga-card">
                                            <i class="bi bi-bank lembaga-icon"></i>
                                            <h5>Komisi Informasi Kabupaten Sragen</h5>
                                            <p class="text-muted mb-0">Tingkat Kabupaten</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="lembaga-card">
                                            <i class="bi bi-houses-fill lembaga-icon"></i>
                                            <h5>Komisi Informasi Desa</h5>
                                            <p class="text-muted mb-0">Tingkat Desa Sidoharjo</p>
                                        </div>
                                    </div>
                                </div>

                            <?php elseif ($is_keberatan) :
                                $html_content = $kk['isi'];
                                $dom = new DOMDocument();
                                @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html_content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
                                $xpath = new DOMXPath($dom);
                                $items = $xpath->query('//li');
                                $step_texts = [];
                                foreach ($items as $item) {
                                    $step_texts[] = trim($item->nodeValue);
                                }
                            ?>
                                <style>
                                    .kb-banner {
                                        background: #0F766E;
                                        color: #ffffff;
                                        border-radius: 20px;
                                        padding: 40px;
                                        margin-bottom: 40px;
                                        box-shadow: 0 10px 25px rgba(15, 118, 110, 0.2);
                                    }

                                    .content-body .kb-text .bg-danger {
                                        color: #ffffff !important;
                                    }

                                    .kb-highlight-card {
                                        background: #ffffff;
                                        border-radius: 15px;
                                        padding: 25px;
                                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                                        border-left: 5px solid #0F766E;
                                        display: flex;
                                        gap: 20px;
                                        height: 100%;
                                        transition: transform 0.3s ease;
                                    }

                                    .kb-highlight-card:hover {
                                        transform: translateY(-5px);
                                        box-shadow: 0 10px 25px rgba(15, 118, 110, 0.15);
                                    }

                                    .kb-icon i {
                                        font-size: 2.5rem;
                                        color: #0F766E;
                                    }

                                    .kb-text h5 {
                                        color: #0F766E;
                                        font-weight: 700;
                                        margin-bottom: 10px;
                                        font-size: 1.1rem;
                                    }

                                    .kb-text p {
                                        color: #4b5563;
                                        font-size: 0.95rem;
                                        margin: 0;
                                        line-height: 1.5;
                                    }

                                    .kb-timeline {
                                        position: relative;
                                        padding: 20px 0;
                                    }

                                    .kb-timeline::before {
                                        content: '';
                                        position: absolute;
                                        top: 0;
                                        left: 45px;
                                        height: 100%;
                                        width: 4px;
                                        background: #14B8A6;
                                        border-radius: 4px;
                                    }

                                    @media (max-width: 767.98px) {
                                        .kb-timeline::before {
                                            left: 30px;
                                        }
                                    }

                                    .kb-step-wrapper {
                                        position: relative;
                                        margin-bottom: 25px;
                                        padding-left: 100px;
                                    }

                                    @media (max-width: 767.98px) {
                                        .kb-step-wrapper {
                                            padding-left: 80px;
                                        }
                                    }

                                    .content-body .kb-step-num {
                                        position: absolute;
                                        left: 20px;
                                        top: 50%;
                                        transform: translateY(-50%);
                                        width: 54px;
                                        height: 54px;
                                        border-radius: 50%;
                                        background: #0F766E;
                                        color: #ffffff !important;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        font-size: 1.5rem;
                                        font-weight: bold;
                                        border: 6px solid #ffffff;
                                        box-shadow: 0 4px 10px rgba(15, 118, 110, 0.2);
                                        z-index: 2;
                                    }

                                    @media (max-width: 767.98px) {
                                        .content-body .kb-step-num {
                                            left: 6px;
                                            width: 48px;
                                            height: 48px;
                                            font-size: 1.2rem;
                                        }
                                    }

                                    .kb-card {
                                        background: #ffffff;
                                        border-radius: 20px;
                                        padding: 20px 25px;
                                        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
                                        border: 1px solid rgba(15, 118, 110, 0.1);
                                        transition: all 0.3s ease;
                                        display: flex;
                                        align-items: center;
                                        gap: 20px;
                                    }

                                    @media (max-width: 767.98px) {
                                        .kb-card {
                                            flex-direction: column;
                                            align-items: flex-start;
                                        }
                                    }

                                    .kb-card:hover {
                                        transform: translateY(-5px);
                                        border-color: rgba(2, 132, 199, 0.3);
                                        box-shadow: 0 10px 30px rgba(2, 132, 199, 0.1);
                                    }

                                    .kb-card-icon {
                                        font-size: 2.2rem;
                                        flex-shrink: 0;
                                    }

                                    .kb-card-content h4 {
                                        color: #14B8A6;
                                        font-weight: 700;
                                        margin-bottom: 8px;
                                        font-size: 1.15rem;
                                    }

                                    .kb-card-content p {
                                        color: #000000;
                                        margin: 0;
                                        font-size: 0.95rem;
                                        line-height: 1.6;
                                    }
                                </style>

                                <div class="kb-banner wow fadeInUp">
                                    <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
                                        <i class="bi bi-bank" style="font-size: 3.5rem; color: #fff;"></i>
                                        <div>
                                            <h4 class="text-white mb-2 fw-bold">Mekanisme Pengajuan Keberatan Informasi Publik</h4>
                                            <p class="mb-0" style="color: #ffffff !important; font-style: italic; opacity: 0.9; font-size: 1.05rem; line-height: 1.6;">"Setiap pemohon informasi publik berhak mengajukan keberatan apabila pelayanan informasi tidak sesuai dengan ketentuan peraturan perundang-undangan."</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-5 wow fadeInUp">
                                    <div class="col-md-6">
                                        <div class="kb-highlight-card">
                                            <div class="kb-icon"><i class="bi bi-stopwatch"></i></div>
                                            <div class="kb-text">
                                                <span class="badge bg-danger mb-2 px-3 py-2" style="font-size:0.8rem;">30 Hari Kerja</span>
                                                <h5>Batas Tanggapan</h5>
                                                <p>Apabila pemohon tidak memperoleh jawaban atau menerima jawaban yang tidak memuaskan.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="kb-highlight-card">
                                            <div class="kb-icon"><i class="bi bi-calendar-x"></i></div>
                                            <div class="kb-text">
                                                <span class="badge bg-warning text-dark mb-2 px-3 py-2" style="font-size:0.8rem;">14 Hari Kerja</span>
                                                <h5>Batas Pengajuan Sengketa</h5>
                                                <p>Setelah proses keberatan berakhir.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="kb-timeline wow fadeInUp">
                                    <div class="kb-step-wrapper">
                                        <div class="kb-step-num">1</div>
                                        <div class="kb-card">
                                            <div class="kb-card-icon">🚩</div>
                                            <div class="kb-card-content">
                                                <h4>Ajukan Keberatan</h4>
                                                <p><?= htmlspecialchars($step_texts[0] ?? 'Pemohon mengajukan permohonan keberatan ke Atasan PPID.'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kb-step-wrapper">
                                        <div class="kb-step-num">2</div>
                                        <div class="kb-card">
                                            <div class="kb-card-icon">📥</div>
                                            <div class="kb-card-content">
                                                <h4>Penerimaan Berkas</h4>
                                                <p><?= htmlspecialchars($step_texts[1] ?? 'Diterima Petugas Layanan Informasi di Badan Publik.'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kb-step-wrapper">
                                        <div class="kb-step-num">3</div>
                                        <div class="kb-card">
                                            <div class="kb-card-icon">📝</div>
                                            <div class="kb-card-content">
                                                <h4>Pengisian Formulir</h4>
                                                <p><?= htmlspecialchars($step_texts[2] ?? 'Petugas menulis dalam formulir permohonan Keberatan.'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kb-step-wrapper">
                                        <div class="kb-step-num">4</div>
                                        <div class="kb-card">
                                            <div class="kb-card-icon">📄</div>
                                            <div class="kb-card-content">
                                                <h4>Verifikasi Dokumen</h4>
                                                <p><?= htmlspecialchars($step_texts[3] ?? 'Petugas meminta bukti Permohonan Informasi Publik (beserta kelengkapannya).'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kb-step-wrapper">
                                        <div class="kb-step-num">5</div>
                                        <div class="kb-card">
                                            <div class="kb-card-icon">🔍</div>
                                            <div class="kb-card-content">
                                                <h4>Pemeriksaan Kelengkapan</h4>
                                                <p><?= htmlspecialchars($step_texts[4] ?? 'Pemeriksaan syarat kelengkapan administrasi.'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kb-step-wrapper">
                                        <div class="kb-step-num">6</div>
                                        <div class="kb-card">
                                            <div class="kb-card-icon">✍️</div>
                                            <div class="kb-card-content">
                                                <h4>Registrasi Keberatan</h4>
                                                <p><?= htmlspecialchars($step_texts[5] ?? 'Penandatanganan Formulir Permohonan Keberatan dan penulisan nomor register.'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kb-step-wrapper">
                                        <div class="kb-step-num">7</div>
                                        <div class="kb-card">
                                            <div class="kb-card-icon">📂</div>
                                            <div class="kb-card-content">
                                                <h4>Distribusi dan Arsip</h4>
                                                <p><?= htmlspecialchars($step_texts[6] ?? 'Petugas menyampaikan Formulir Keberatan kepada pihak terkait serta mengarsip.'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kb-step-wrapper">
                                        <div class="kb-step-num">8</div>
                                        <div class="kb-card">
                                            <div class="kb-card-icon">⚖️</div>
                                            <div class="kb-card-content">
                                                <h4>Penyelesaian Sengketa Informasi</h4>
                                                <p><?= htmlspecialchars($step_texts[7] ?? 'Proses penyelesaian apabila tidak mendapat jawaban memuaskan.'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kb-step-wrapper">
                                        <div class="kb-step-num">9</div>
                                        <div class="kb-card">
                                            <div class="kb-card-icon">🏛️</div>
                                            <div class="kb-card-content">
                                                <h4>Pengajuan ke Komisi Informasi</h4>
                                                <p>Apabila sengketa tidak selesai di tingkat PPID, pemohon dapat mengajukan ke Komisi Informasi.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php elseif ($is_tata_cara) :
                            ?>
                                <style>
                                    .tc-banner-card {
                                        background: #ffffff;
                                        border-radius: 15px;
                                        padding: 20px;
                                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                                        border-left: 4px solid #0F766E;
                                        display: flex;
                                        align-items: flex-start;
                                        gap: 15px;
                                        height: 100%;
                                    }

                                    .tc-banner-icon {
                                        font-size: 1.8rem;
                                        color: #0F766E;
                                        background: rgba(15, 118, 110, 0.1);
                                        width: 50px;
                                        height: 50px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        border-radius: 12px;
                                        flex-shrink: 0;
                                    }

                                    .tc-banner-text h5 {
                                        color: #0F766E;
                                        margin: 0 0 5px 0;
                                        font-size: 0.95rem;
                                        font-weight: 700;
                                    }

                                    .tc-banner-text p,
                                    .tc-banner-text a {
                                        margin: 0;
                                        font-size: 0.85rem;
                                        color: #4b5563;
                                        text-decoration: none;
                                        line-height: 1.5;
                                    }

                                    .tc-banner-text a:hover {
                                        color: #14B8A6;
                                    }

                                    .tc-container {
                                        position: relative;
                                        padding: 20px 0;
                                    }

                                    .tc-container::before {
                                        content: '';
                                        position: absolute;
                                        top: 0;
                                        left: 45px;
                                        height: 100%;
                                        width: 4px;
                                        background: rgba(15, 118, 110, 0.2);
                                        border-radius: 4px;
                                    }

                                    @media (max-width: 767.98px) {
                                        .tc-container::before {
                                            left: 30px;
                                        }
                                    }

                                    .tc-step-wrapper {
                                        position: relative;
                                        margin-bottom: 30px;
                                        padding-left: 100px;
                                    }

                                    @media (max-width: 767.98px) {
                                        .tc-step-wrapper {
                                            padding-left: 80px;
                                        }
                                    }

                                    .tc-step-wrapper:last-child {
                                        margin-bottom: 0;
                                    }

                                    .content-body .tc-step-num {
                                        position: absolute;
                                        left: 20px;
                                        top: 50%;
                                        transform: translateY(-50%);
                                        width: 54px;
                                        height: 54px;
                                        border-radius: 50%;
                                        background: #0F766E;
                                        color: #ffffff !important;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        font-size: 1.5rem;
                                        font-weight: bold;
                                        border: 6px solid #ffffff;
                                        box-shadow: 0 4px 10px rgba(15, 118, 110, 0.3);
                                        z-index: 2;
                                    }

                                    @media (max-width: 767.98px) {
                                        .content-body .tc-step-num {
                                            left: 6px;
                                            width: 48px;
                                            height: 48px;
                                            font-size: 1.2rem;
                                        }
                                    }

                                    .tc-card {
                                        background: #ffffff;
                                        border-radius: 20px;
                                        padding: 25px;
                                        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
                                        border: 1px solid rgba(15, 118, 110, 0.1);
                                        transition: all 0.3s ease;
                                        display: flex;
                                        align-items: center;
                                        gap: 20px;
                                    }

                                    @media (max-width: 767.98px) {
                                        .tc-card {
                                            flex-direction: column;
                                            align-items: flex-start;
                                            gap: 15px;
                                        }
                                    }

                                    .tc-card:hover {
                                        transform: translateY(-5px);
                                        box-shadow: 0 10px 30px rgba(15, 118, 110, 0.15);
                                        border-color: rgba(15, 118, 110, 0.3);
                                    }

                                    .tc-icon {
                                        font-size: 2.5rem;
                                        color: #14B8A6;
                                        background: rgba(2, 132, 199, 0.1);
                                        width: 70px;
                                        height: 70px;
                                        border-radius: 15px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        flex-shrink: 0;
                                    }

                                    .tc-content h4 {
                                        color: #0F766E;
                                        font-weight: 700;
                                        margin-bottom: 8px;
                                        font-size: 1.2rem;
                                    }

                                    .tc-content p {
                                        color: #000000;
                                        margin: 0;
                                        line-height: 1.6;
                                        font-size: 0.95rem;
                                    }

                                    .content-body .tc-badge {
                                        background: #14B8A6;
                                        color: #ffffff !important;
                                        padding: 5px 12px;
                                        border-radius: 20px;
                                        font-size: 0.8rem;
                                        font-weight: 600;
                                        display: inline-block;
                                        margin-top: 10px;
                                    }
                                </style>

                                <div class="mb-5 wow fadeInUp">
                                    <div class="row g-4">
                                        <div class="col-lg-4 col-md-12">
                                            <div class="tc-banner-card">
                                                <div class="tc-banner-icon"><i class="bi bi-building"></i></div>
                                                <div class="tc-banner-text">
                                                    <h5>Lokasi Pelayanan</h5>
                                                    <p>Kantor PPID Desa Sidoharjo</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-12">
                                            <div class="tc-banner-card">
                                                <div class="tc-banner-icon"><i class="bi bi-clock"></i></div>
                                                <div class="tc-banner-text">
                                                    <h5>Jam Pelayanan</h5>
                                                    <p>Senin – Jumat<br>08.30 – 12.00 WIB</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-12">
                                            <div class="tc-banner-card">
                                                <div class="tc-banner-icon"><i class="bi bi-globe"></i></div>
                                                <div class="tc-banner-text">
                                                    <h5>Layanan Online</h5><a href="https://purwosuman.desa.id/" target="_blank">purwosuman.desa.id</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tc-container wow fadeInUp">
                                    <div class="tc-step-wrapper">
                                        <div class="tc-step-num">1</div>
                                        <div class="tc-card">
                                            <div class="tc-icon"><i class="bi bi-geo-alt-fill"></i></div>
                                            <div class="tc-content">
                                                <h4>Pilih Metode Pengajuan</h4>
                                                <p class="mb-2">Pemohon dapat mengajukan permohonan melalui:</p>
                                                <ul style="margin:0; padding-left:20px; font-size:0.95rem; color:#000;">
                                                    <li>Datang langsung ke Kantor PPID Desa Sidoharjo</li>
                                                    <li>Website layanan informasi desa</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tc-step-wrapper">
                                        <div class="tc-step-num">2</div>
                                        <div class="tc-card">
                                            <div class="tc-icon"><i class="bi bi-pencil-square"></i></div>
                                            <div class="tc-content">
                                                <h4>Ajukan Permohonan</h4>
                                                <p>Sampaikan informasi yang dibutuhkan secara jelas dan lengkap.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tc-step-wrapper">
                                        <div class="tc-step-num">3</div>
                                        <div class="tc-card">
                                            <div class="tc-icon"><i class="bi bi-gear-fill"></i></div>
                                            <div class="tc-content">
                                                <h4>Permohonan Diproses</h4>
                                                <p>PPID mencatat dan memproses permohonan informasi yang diajukan.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tc-step-wrapper">
                                        <div class="tc-step-num">4</div>
                                        <div class="tc-card">
                                            <div class="tc-icon"><i class="bi bi-ticket-perforated-fill"></i></div>
                                            <div class="tc-content">
                                                <h4>Nomor Registrasi</h4>
                                                <p>Pemohon menerima tanda bukti permohonan beserta nomor pendaftaran.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tc-step-wrapper">
                                        <div class="tc-step-num">5</div>
                                        <div class="tc-card">
                                            <div class="tc-icon"><i class="bi bi-envelope-check-fill"></i></div>
                                            <div class="tc-content">
                                                <h4>Pemberitahuan Hasil</h4>
                                                <p>PPID memberikan pemberitahuan atas permohonan informasi.</p><span class="tc-badge"><i class="bi bi-stopwatch me-1"></i> Maksimal 10 Hari Kerja</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tc-step-wrapper">
                                        <div class="tc-step-num">6</div>
                                        <div class="tc-card">
                                            <div class="tc-icon"><i class="bi bi-file-earmark-check-fill"></i></div>
                                            <div class="tc-content">
                                                <h4>Informasi Diterima</h4>
                                                <p>Pemohon menerima informasi yang dimohon sesuai ketentuan yang berlaku.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php elseif ($is_alur) : ?>
                                <style>
                                    .timeline-container {
                                        position: relative;
                                        padding: 40px 0;
                                    }

                                    .timeline-container::before {
                                        content: '';
                                        position: absolute;
                                        top: 0;
                                        left: 40px;
                                        height: 100%;
                                        width: 4px;
                                        background: #0F766E;
                                        border-radius: 4px;
                                    }

                                    @media (max-width: 767.98px) {
                                        .timeline-container::before {
                                            left: 20px;
                                        }
                                    }

                                    .timeline-item {
                                        position: relative;
                                        margin-bottom: 40px;
                                        padding-left: 100px;
                                    }

                                    @media (max-width: 767.98px) {
                                        .timeline-item {
                                            padding-left: 60px;
                                        }
                                    }

                                    .timeline-item:last-child {
                                        margin-bottom: 0;
                                    }

                                    .content-body .timeline-step {
                                        position: absolute;
                                        left: 16px;
                                        top: 0;
                                        width: 52px;
                                        height: 52px;
                                        border-radius: 50%;
                                        background: #0F766E;
                                        color: #ffffff !important;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        font-size: 1.5rem;
                                        font-weight: bold;
                                        border: 6px solid #ffffff;
                                        box-shadow: 0 4px 10px rgba(15, 118, 110, 0.2);
                                        z-index: 2;
                                    }

                                    @media (max-width: 767.98px) {
                                        .content-body .timeline-step {
                                            left: -4px;
                                            width: 48px;
                                            height: 48px;
                                            font-size: 1.2rem;
                                        }
                                    }

                                    .timeline-card {
                                        background: #ffffff;
                                        border-radius: 20px;
                                        padding: 25px;
                                        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
                                        border: 1px solid rgba(15, 118, 110, 0.1);
                                        transition: all 0.3s ease;
                                        display: flex;
                                        gap: 20px;
                                        align-items: flex-start;
                                    }

                                    @media (max-width: 767.98px) {
                                        .timeline-card {
                                            flex-direction: column;
                                            gap: 15px;
                                        }
                                    }

                                    .timeline-card:hover {
                                        transform: translateY(-5px);
                                        box-shadow: 0 10px 30px rgba(15, 118, 110, 0.15);
                                        border-color: rgba(15, 118, 110, 0.3);
                                    }

                                    .timeline-icon {
                                        font-size: 2.5rem;
                                        color: #14B8A6;
                                        background: rgba(2, 132, 199, 0.1);
                                        width: 70px;
                                        height: 70px;
                                        border-radius: 15px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        flex-shrink: 0;
                                    }

                                    .timeline-content h4 {
                                        color: #0F766E;
                                        font-weight: 700;
                                        margin-bottom: 10px;
                                        font-size: 1.2rem;
                                    }

                                    .timeline-content p {
                                        color: #000000;
                                        margin: 0;
                                        line-height: 1.6;
                                        font-size: 0.95rem;
                                    }

                                    .content-body .timeline-badge {
                                        background: #0F766E;
                                        color: #ffffff !important;
                                        padding: 5px 12px;
                                        border-radius: 20px;
                                        font-size: 0.8rem;
                                        font-weight: 600;
                                        display: inline-block;
                                        margin-top: 12px;
                                    }

                                    .stat-summary-card {
                                        background: #ffffff;
                                        border-radius: 15px;
                                        padding: 20px;
                                        text-align: left;
                                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                                        border-left: 4px solid #0F766E;
                                        height: 100%;
                                        transition: transform 0.3s ease;
                                    }

                                    .stat-summary-card:hover {
                                        transform: translateY(-5px);
                                    }

                                    .stat-summary-card i {
                                        font-size: 2.2rem;
                                        color: #0F766E;
                                        margin-bottom: 12px;
                                        display: block;
                                        font-style: normal;
                                        font-weight: 800;
                                    }

                                    .stat-summary-card p {
                                        color: #000000;
                                        font-weight: 600;
                                        margin: 0;
                                        font-size: 0.95rem;
                                        line-height: 1.4;
                                    }
                                </style>

                                <div class="mb-5 wow fadeInUp">
                                    <h4 class="fw-bold mb-4" style="color: #0F766E;"><i class="bi bi-bar-chart-fill me-2"></i>Statistik Ringkas</h4>
                                    <div class="row g-3">
                                        <div class="col-6 col-md-3">
                                            <div class="stat-summary-card"><i class="bi bi-file-earmark-text"></i>
                                                <p>Permohonan Informasi</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="stat-summary-card"><i class="bi bi-stopwatch"></i>
                                                <p>Respon Maks. 10 Hari Kerja</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="stat-summary-card"><i class="bi bi-receipt"></i>
                                                <p>Bukti Registrasi</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="stat-summary-card"><i class="bi bi-calendar-plus"></i>
                                                <p>Perpanjangan Maks. 7 Hari Kerja</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="wow fadeInUp">
                                    <h4 class="fw-bold mb-4" style="color: #0F766E;"><i class="bi bi-diagram-3 me-2"></i>Alur Permohonan</h4>
                                    <div class="timeline-container">
                                        <div class="timeline-item">
                                            <div class="timeline-step">1</div>
                                            <div class="timeline-card">
                                                <div class="timeline-icon"><i class="bi bi-send-check"></i></div>
                                                <div class="timeline-content">
                                                    <h4>Ajukan Permohonan</h4>
                                                    <p>Pemohon dapat mengajukan permintaan informasi publik secara tertulis maupun tidak tertulis kepada Badan Publik.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="timeline-step">2</div>
                                            <div class="timeline-card">
                                                <div class="timeline-icon"><i class="bi bi-journal-text"></i></div>
                                                <div class="timeline-content">
                                                    <h4>Pencatatan Permohonan</h4>
                                                    <p>Badan Publik mencatat identitas pemohon, alamat, subjek informasi, format informasi, dan cara penyampaian informasi.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="timeline-step">3</div>
                                            <div class="timeline-card">
                                                <div class="timeline-icon"><i class="bi bi-hash"></i></div>
                                                <div class="timeline-content">
                                                    <h4>Registrasi Permohonan</h4>
                                                    <p>Badan Publik memberikan nomor registrasi dan bukti penerimaan permohonan informasi.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="timeline-step">4</div>
                                            <div class="timeline-card">
                                                <div class="timeline-icon"><i class="bi bi-search"></i></div>
                                                <div class="timeline-content">
                                                    <h4>Verifikasi Informasi</h4>
                                                    <p>Dilakukan pemeriksaan apakah informasi berada dalam penguasaan Badan Publik atau instansi lain.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="timeline-step">5</div>
                                            <div class="timeline-card">
                                                <div class="timeline-icon"><i class="bi bi-envelope-check"></i></div>
                                                <div class="timeline-content">
                                                    <h4>Pemberitahuan Hasil</h4>
                                                    <p>Maksimal 10 hari kerja sejak permohonan diterima. Pemberitahuan berisi status informasi, penerimaan/penolakan, alasan pengecualian, dan format penyampaian.</p><span class="timeline-badge"><i class="bi bi-clock me-1"></i> 10 Hari Kerja</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="timeline-step">6</div>
                                            <div class="timeline-card">
                                                <div class="timeline-icon"><i class="bi bi-check-circle-fill"></i></div>
                                                <div class="timeline-content">
                                                    <h4>Informasi Diberikan</h4>
                                                    <p>Apabila permohonan diterima, informasi disampaikan sesuai format yang diminta.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="timeline-step">7</div>
                                            <div class="timeline-card">
                                                <div class="timeline-icon"><i class="bi bi-clock-history"></i></div>
                                                <div class="timeline-content">
                                                    <h4>Perpanjangan Waktu</h4>
                                                    <p>Apabila diperlukan, Badan Publik dapat memperpanjang proses maksimal 7 hari kerja dengan pemberitahuan tertulis.</p><span class="timeline-badge"><i class="bi bi-plus-circle me-1"></i> +7 Hari Kerja</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php elseif (isset($kk['id']) && $kk['id'] == 5) :
                                $html_content = $kk['isi'];
                                $dom = new DOMDocument();
                                @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html_content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

                                $regulations = [];
                                $lis = $dom->getElementsByTagName('li');
                                foreach ($lis as $li) {
                                    $text = trim($li->textContent);
                                    if (!empty($text)) $regulations[] = $text;
                                }

                                if (empty($regulations)) {
                                    $ps = $dom->getElementsByTagName('p');
                                    foreach ($ps as $p) {
                                        $text = trim($p->textContent);
                                        if (preg_match('/^\d+\.\s*/', $text)) {
                                            $regulations[] = preg_replace('/^\d+\.\s*/', '', $text);
                                        }
                                    }
                                }

                                $categories = [
                                    'Undang-Undang' => ['icon' => 'bi-book-half', 'items' => []],
                                    'Peraturan Pemerintah' => ['icon' => 'bi-file-earmark-text', 'items' => []],
                                    'Peraturan Menteri' => ['icon' => 'bi-file-earmark-ruled', 'items' => []],
                                    'Peraturan Komisi Informasi' => ['icon' => 'bi-info-circle', 'items' => []],
                                    'Peraturan Provinsi' => ['icon' => 'bi-map', 'items' => []],
                                    'Peraturan Kabupaten' => ['icon' => 'bi-building', 'items' => []],
                                    'Peraturan Desa' => ['icon' => 'bi-house-door', 'items' => []],
                                    'Lainnya' => ['icon' => 'bi-folder', 'items' => []]
                                ];

                                foreach ($regulations as $reg) {
                                    $lower = trim(strtolower($reg));
                                    if (strpos($lower, 'peraturan pemerintah') === 0) {
                                        $categories['Peraturan Pemerintah']['items'][] = $reg;
                                    } elseif (strpos($lower, 'undang-undang') === 0 || strpos($lower, 'undang') === 0) {
                                        $categories['Undang-Undang']['items'][] = $reg;
                                    } elseif (strpos($lower, 'peraturan menteri') === 0) {
                                        $categories['Peraturan Menteri']['items'][] = $reg;
                                    } elseif (strpos($lower, 'peraturan komisi informasi') === 0) {
                                        $categories['Peraturan Komisi Informasi']['items'][] = $reg;
                                    } elseif (strpos($lower, 'provinsi') !== false || strpos($lower, 'gubernur') !== false) {
                                        $categories['Peraturan Provinsi']['items'][] = $reg;
                                    } elseif (strpos($lower, 'kabupaten') !== false || strpos($lower, 'bupati') !== false) {
                                        $categories['Peraturan Kabupaten']['items'][] = $reg;
                                    } elseif (strpos($lower, 'desa') !== false || strpos($lower, 'perdes') !== false) {
                                        $categories['Peraturan Desa']['items'][] = $reg;
                                    } else {
                                        $categories['Lainnya']['items'][] = $reg;
                                    }
                                }

                                $count_uu = count($categories['Undang-Undang']['items']);
                                $count_pp = count($categories['Peraturan Pemerintah']['items']);
                                $count_daerah = count($categories['Peraturan Provinsi']['items']) + count($categories['Peraturan Kabupaten']['items']);
                                $count_desa = count($categories['Peraturan Desa']['items']);
                            ?>

                                <style>
                                    .reg-stat-card {
                                        background: #ffffff;
                                        border-radius: 15px;
                                        padding: 20px;
                                        border-left: 4px solid #0F766E;
                                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                                        transition: transform 0.3s ease;
                                        height: 100%;
                                    }

                                    .reg-stat-card:hover {
                                        transform: translateY(-3px);
                                    }

                                    .reg-stat-card h3 {
                                        color: #0F766E;
                                        font-weight: 700;
                                        margin-bottom: 5px;
                                        font-size: 2rem;
                                    }

                                    .reg-stat-card p {
                                        color: #4b5563;
                                        margin: 0;
                                        font-size: 0.9rem;
                                        font-weight: 500;
                                    }

                                    .reg-card {
                                        background: #ffffff;
                                        border-radius: 20px;
                                        border: 1px solid rgba(15, 118, 110, 0.1);
                                        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
                                        margin-bottom: 20px;
                                        overflow: hidden;
                                        transition: all 0.3s ease;
                                    }

                                    .reg-card:hover {
                                        box-shadow: 0 8px 25px rgba(15, 118, 110, 0.1);
                                        border-color: rgba(15, 118, 110, 0.3);
                                    }

                                    .reg-header {
                                        background: rgba(15, 118, 110, 0.03);
                                        padding: 15px 20px;
                                        border-bottom: 1px solid rgba(15, 118, 110, 0.05);
                                        display: flex;
                                        align-items: center;
                                        justify-content: space-between;
                                    }

                                    .reg-header h4 {
                                        margin: 0;
                                        font-size: 1.1rem;
                                        color: #0F766E;
                                        font-weight: 600;
                                        display: flex;
                                        align-items: center;
                                        gap: 10px;
                                    }

                                    .content-body .reg-badge {
                                        background: #14B8A6;
                                        color: #ffffff !important;
                                        padding: 4px 12px;
                                        border-radius: 20px;
                                        font-size: 0.8rem;
                                        font-weight: 600;
                                    }

                                    .reg-body {
                                        padding: 20px;
                                    }

                                    .reg-item {
                                        display: flex;
                                        gap: 15px;
                                        margin-bottom: 15px;
                                        padding-bottom: 15px;
                                        border-bottom: 1px dashed #eee;
                                    }

                                    .reg-item:last-child {
                                        margin-bottom: 0;
                                        padding-bottom: 0;
                                        border-bottom: none;
                                    }

                                    .reg-icon-bullet {
                                        color: #14B8A6;
                                        margin-top: 2px;
                                        font-size: 1.1rem;
                                    }

                                    .reg-text {
                                        font-size: 0.95rem;
                                        line-height: 1.6;
                                        color: #000000;
                                    }
                                </style>

                                <div class="mb-5 mt-2">
                                    <h4 class="fw-bold mb-4" style="color: #0F766E;"><i class="bi bi-bar-chart-fill me-2"></i>Statistik Regulasi</h4>
                                    <div class="row g-3">
                                        <div class="col-6 col-md-3">
                                            <div class="reg-stat-card">
                                                <h3><?= $count_uu ?></h3>
                                                <p>Undang-Undang</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="reg-stat-card">
                                                <h3><?= $count_pp ?></h3>
                                                <p>Peraturan Pemerintah</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="reg-stat-card">
                                                <h3><?= $count_daerah ?></h3>
                                                <p>Peraturan Daerah</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="reg-stat-card">
                                                <h3><?= $count_desa ?></h3>
                                                <p>Peraturan Desa</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="fw-bold mb-4" style="color: #0F766E;"><i class="bi bi-journal-text me-2"></i>Daftar Dasar Hukum</h4>

                                    <?php foreach ($categories as $catName => $catData): ?>
                                        <?php if (count($catData['items']) > 0): ?>
                                            <div class="reg-card wow fadeInUp">
                                                <div class="reg-header">
                                                    <h4><i class="bi <?= $catData['icon'] ?>"></i> <?= $catName ?></h4>
                                                    <span class="reg-badge"><?= count($catData['items']) ?> Regulasi</span>
                                                </div>
                                                <div class="reg-body">
                                                    <?php foreach ($catData['items'] as $item): ?>
                                                        <div class="reg-item">
                                                            <i class="bi bi-check-circle-fill reg-icon-bullet"></i>
                                                            <div class="reg-text"><?= htmlspecialchars($item) ?></div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>

                            <?php else: ?>
                                <?= $kk['isi']; ?>
                            <?php endif; ?>
                        </div>

                        <?php if (isset($kk['berkas']) && !empty($kk['berkas']) && file_exists("download/" . $kk['berkas'])) : ?>
                            <div class="border p-3 d-flex justify-content-between align-items-center mt-5" style="border-radius: 0; border-color: #ddd !important;">
                                <div>
                                    <div class="mb-1" style="color: #000;">Lampiran File</div>
                                    <div class="fw-bold fs-5" style="color: #000;"><?= htmlspecialchars($kk['judul']); ?></div>
                                </div>
                                <a href="download/<?= htmlspecialchars($kk['berkas']); ?>" class="btn text-white px-4 py-2 d-flex align-items-center" style="background: linear-gradient(to right, #A93B7D, #16477A); border: none; border-radius: 4px;" download>
                                    <i class="bi bi-download me-2"></i>Unduh
                                </a>
                            </div>
                        <?php endif; ?>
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
                            } catch (Exception $e) {
                            }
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
                        } catch (Exception $e) {
                        }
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
                            <a href="#" class="btn btn-outline-primary btn-sm">Transparansi</a>
                            <a href="#" class="btn btn-outline-primary btn-sm">Informasi Publik</a>
                            <a href="#" class="btn btn-outline-primary btn-sm">PPID</a>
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
<?php endif; ?>
<!-- Content End -->

<style>
    .hover-primary:hover {
        color: var(--bs-primary) !important;
    }

    .content-body img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 15px 0;
    }

    .content-body td,
    .content-body th,
    .content-body tr {
        height: auto !important;
    }

    .content-body {
        color: #000 !important;
        text-align: justify;
    }

    .content-body p,
    .content-body li,
    .content-body span,
    .content-body div,
    .content-body strong,
    .content-body b {
        color: #000 !important;
    }

    .content-body ol,
    .content-body ul {
        padding-left: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .content-body li {
        margin-bottom: 0.5rem;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const title = "<?= addslashes($kk['judul'] ?? '') ?>";
        const contentBody = document.querySelector('.content-body');
        if (!contentBody) return;

        // [UI] Table Enhancements
        contentBody.querySelectorAll('table').forEach(table => {
            table.classList.add('table', 'table-bordered', 'table-hover', 'mt-4', 'mb-4');
            table.style.width = '100%';
            // Remove fixed widths/heights
            table.removeAttribute('width');
            table.removeAttribute('height');
            const wrapper = document.createElement('div');
            wrapper.className = 'table-responsive';
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        });
    });
</script>

<?php include "bawah.php"; ?>