<?php
$nav_current_id = null;
if (isset($_REQUEST['id'])) {
    try { $nav_current_id = urldecode(decrypt($_REQUEST['id'])); } catch (Exception $e) {}
}
?>
    <!-- Topbar Start -->
    <div class="topbar py-1 d-none d-lg-block" style="font-size: 13px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-9 text-start d-flex flex-wrap align-items-center gap-3">
                    <span class="d-inline-flex align-items-center"><i class="bi bi-telephone me-1"></i> <?= htmlspecialchars(!empty($aa['telp']) && $aa['telp'] != '-' ? $aa['telp'] : '(0271) 8821034'); ?></span>
                    <span class="d-inline-flex align-items-center"><i class="bi bi-envelope me-1"></i> <?= htmlspecialchars(!empty($aa['email']) && $aa['email'] != '-' ? $aa['email'] : 'surat-desa@purwosuman-sragen.desa.id'); ?></span>
                </div>
                <div class="col-lg-3 text-end">
                    <a href="<?= htmlspecialchars($aa['twit'] ?? '#'); ?>"><i class="bi bi-twitter"></i></a>
                    <a href="<?= htmlspecialchars($aa['fb'] ?? '#'); ?>"><i class="bi bi-facebook"></i></a>
                    <a href="<?= htmlspecialchars($aa['ig'] ?? '#'); ?>"><i class="bi bi-instagram"></i></a>
                    <a href="<?= htmlspecialchars($aa['ig'] ?? '#'); ?>"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a href="index.php" class="navbar-brand d-flex align-items-center">
                <img src="img/sragen.ico" alt="Logo" class="me-2">
                <h4 class="m-0 text-primary fw-bold"><?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?></h4>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="index.php" class="nav-item nav-link <?= (strtolower(basename($_SERVER['PHP_SELF'])) == 'index.php') ? 'active' : ''; ?>">Beranda</a>
                    
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle <?= (in_array(strtolower(basename($_SERVER['PHP_SELF'])), ['profil.php', 'perangkat.php', 'penduduk.php'])) ? 'active' : ''; ?>" data-bs-toggle="dropdown">Profil</a>
                        <div class="dropdown-menu m-0">
                            <?php 
                            try {
                                $m1 = mysqli_query($koneksi, "SELECT * FROM konten");
                                while ($m11 = mysqli_fetch_array($m1)) {
                                    $is_active = (strtolower(basename($_SERVER['PHP_SELF'])) == 'profil.php' && $nav_current_id == $m11['id']) ? 'active' : '';
                            ?>
                            <a href="profil.php?id=<?= urlencode(encrypt($m11['id'])); ?>" class="dropdown-item <?= $is_active ?>"><?= htmlspecialchars(ucwords(strtolower($m11['judul']))); ?></a>
                            <?php 
                                }
                            } catch (Exception $e) {} 
                            ?>
                            <a href="perangkat.php" class="dropdown-item <?= (strtolower(basename($_SERVER['PHP_SELF'])) == 'perangkat.php') ? 'active' : ''; ?>">Perangkat Desa</a>
                            <a href="penduduk.php" class="dropdown-item <?= (strtolower(basename($_SERVER['PHP_SELF'])) == 'penduduk.php') ? 'active' : ''; ?>">Statistik Penduduk Desa</a>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle <?= (strtolower(basename($_SERVER['PHP_SELF'])) == 'layanan.php') ? 'active' : ''; ?>" data-bs-toggle="dropdown">Layanan</a>
                        <div class="dropdown-menu m-0">
                            <?php 
                            try {
                                $m2 = mysqli_query($koneksi, "SELECT * FROM layanan");
                                while ($m12 = mysqli_fetch_array($m2)) {
                                    $is_active = (strtolower(basename($_SERVER['PHP_SELF'])) == 'layanan.php' && $nav_current_id == $m12['id']) ? 'active' : '';
                            ?>
                            <a href="layanan.php?id=<?= urlencode(encrypt($m12['id'])); ?>" class="dropdown-item <?= $is_active ?>"><?= htmlspecialchars(ucwords(strtolower($m12['judul']))); ?></a>
                            <?php 
                                }
                            } catch (Exception $e) {}
                            ?>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle <?= (strtolower(basename($_SERVER['PHP_SELF'])) == 'ppid.php') ? 'active' : ''; ?>" data-bs-toggle="dropdown">PPID</a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <?php 
                            try {
                                $m3 = mysqli_query($koneksi, "SELECT * FROM profil_ppid");
                                while ($m13 = mysqli_fetch_array($m3)) {
                                    $is_active = (strtolower(basename($_SERVER['PHP_SELF'])) == 'ppid.php' && $nav_current_id == $m13['id']) ? 'active' : '';
                            ?>
                            <a href="ppid.php?id=<?= urlencode(encrypt($m13['id'])); ?>" class="dropdown-item <?= $is_active ?>"><?= htmlspecialchars(ucwords(strtolower($m13['judul']))); ?></a>
                            <?php 
                                }
                            } catch(Exception $e) {}
                            ?>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle <?= (strtolower(basename($_SERVER['PHP_SELF'])) == 'produk.php') ? 'active' : ''; ?>" data-bs-toggle="dropdown">Produk Hukum</a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                           <a href="produk.php?id=<?= urlencode(encrypt('PERDES')); ?>" class="dropdown-item">Perdes</a>
                           <a href="produk.php?id=<?= urlencode(encrypt('PERKADES')); ?>" class="dropdown-item">Perkades</a>
                           <a href="produk.php?id=<?= urlencode(encrypt('SK KADES')); ?>" class="dropdown-item">SK Kades</a>
                        </div>
                    </div>

                    <a href="berita.php" class="nav-item nav-link <?= (strtolower(basename($_SERVER['PHP_SELF'])) == 'berita.php' || strtolower(basename($_SERVER['PHP_SELF'])) == 'detail_berita.php') ? 'active' : ''; ?>">Berita</a>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle <?= (in_array(strtolower(basename($_SERVER['PHP_SELF'])), ['galeri.php', 'video.php', 'perpustakaan.php'])) ? 'active' : ''; ?>" data-bs-toggle="dropdown">Publikasi</a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="galeri.php" class="dropdown-item">Galeri Foto</a>
                            <a href="video.php" class="dropdown-item">Galeri Video</a>
                            <?php 
                            try {
                                $m4 = mysqli_query($koneksi, "SELECT kategori FROM perpus WHERE kategori != '' GROUP BY kategori ORDER BY id ASC");
                                while ($m14 = mysqli_fetch_array($m4)) {
                            ?>
                            <a href="perpustakaan.php?id=<?= urlencode(encrypt($m14['kategori'])); ?>" class="dropdown-item"><?= htmlspecialchars(ucwords(strtolower($m14['kategori']))); ?></a>
                            <?php 
                                }
                            } catch(Exception $e) {}
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->
