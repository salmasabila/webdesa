<!-- Quick Shortcuts Start -->
<div class="container-fluid" style="margin-top: -40px; position: relative; z-index: 15;">
    <div class="container">
        <div class="bg-white shadow-sm rounded-3 p-3">
            <div class="row g-2 justify-content-center text-center">
                <?php
                $shortcuts = [
                    ['title' => 'Layanan Mandiri', 'icon' => 'bi-person-check-fill', 'url' => 'layanan.php?id='.urlencode(encrypt(17))],
                    ['title' => 'Produk Hukum', 'icon' => 'bi-file-earmark-ruled', 'url' => 'produk.php'],
                    ['title' => 'Data Penduduk', 'icon' => 'bi-pie-chart-fill', 'url' => 'penduduk.php'],
                    ['title' => 'PPID', 'icon' => 'bi-info-square-fill', 'url' => 'ppid.php?id='.urlencode(encrypt(1))],
                    ['title' => 'Arsip Berita', 'icon' => 'bi-newspaper', 'url' => 'berita.php'],
                    ['title' => 'Aparatur', 'icon' => 'bi-people-fill', 'url' => 'perangkat.php'],
                    ['title' => 'Pengaduan', 'icon' => 'bi-megaphone-fill', 'url' => 'layanan.php?id='.urlencode(encrypt(16))],
                    ['title' => 'Galeri Desa', 'icon' => 'bi-images', 'url' => 'galeri.php']
                ];
                
                foreach ($shortcuts as $shortcut) {
                ?>
                <div class="col-3 col-md-2 col-lg pt-2 pb-2 shortcut-item">
                    <a href="<?= $shortcut['url'] ?>" class="text-decoration-none text-dark d-block">
                        <div class="icon-box mb-2 mx-auto d-flex align-items-center justify-content-center">
                            <i class="bi <?= $shortcut['icon'] ?> fs-3" style="color: var(--primary);"></i>
                        </div>
                        <span style="font-size: 0.8rem; font-weight: 500;"><?= $shortcut['title'] ?></span>
                    </a>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<!-- Quick Shortcuts End -->

<style>
    .shortcut-item {
        transition: all 0.3s ease;
        border-radius: 8px;
    }
    .shortcut-item:hover {
        background-color: var(--light);
        transform: translateY(-3px);
    }
    .shortcut-item .icon-box {
        width: 50px;
        height: 50px;
        transition: all 0.3s ease;
    }
    .shortcut-item:hover .icon-box i {
        color: var(--secondary) !important;
    }
</style>
