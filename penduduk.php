<?php 
include "atas.php";

try {
    $id = isset($_REQUEST['id']) ? urldecode(decrypt($_REQUEST['id'])) : '';
    $kk = ['judul' => 'Data Penduduk']; // Default
    if(!empty($id)) {
        $k = mysqli_query($koneksi, "SELECT * FROM konten WHERE id='$id'");
        if(mysqli_num_rows($k) > 0) {
            $kk = mysqli_fetch_array($k);
        }
    }
} catch (Exception $e) {}
?>
<script type="text/javascript" src="chartjs/Chart.js"></script>

<!-- Header Start -->
<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px; background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(15, 118, 110, 0.9)), url(img/desa.jpg) center center no-repeat; background-size: cover;">
    <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
            <h1 class="display-4 text-white animated zoomIn">Statistik Desa</h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white"><?= htmlspecialchars($kk['judul'] ?? 'Data Penduduk'); ?></span>
        </div>
    </div>
</div>
<!-- Header End -->


<!-- Content Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="mb-5 bg-white shadow-sm p-4 rounded-3">
                    <div class="section-title position-relative pb-3 mb-4 d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 text-dark">Data Penduduk Berdasarkan RT</h4>
                        <!-- Dummy Search & Sort UI -->
                        <div class="d-flex gap-2">
                            <input type="text" class="form-control form-control-sm" placeholder="Cari RT/RW...">
                            <select class="form-select form-select-sm">
                                <option>Urutkan</option>
                                <option>Jumlah Terbanyak</option>
                                <option>Jumlah Sedikit</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive mb-5 table-container-scroll">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-primary text-center sticky-header">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>RT</th>
                                    <th>RW</th>
                                    <th>Laki-Laki</th>
                                    <th>Perempuan</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php 
                                $no = 0;
                                $jum = 0;
                                $jum1 = 0;
                                $jum2 = 0;

                                try {
                                    $k1 = mysqli_query($koneksi, "SELECT * FROM penduduk GROUP BY rt");
                                    while ($kk1 = mysqli_fetch_array($k1)) {
                                        $no++;
                                        $k2 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE rt='$kk1[rt]' AND jk='L'");
                                        $kk2 = mysqli_fetch_array($k2);

                                        $k3 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE rt='$kk1[rt]' AND jk='P'");
                                        $kk3 = mysqli_fetch_array($k3);

                                        $jumlah = $kk2['jum'] + $kk3['jum'];
                                        $jum += $jumlah;
                                        $jum1 += $kk2['jum'];
                                        $jum2 += $kk3['jum'];
                                ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= htmlspecialchars($kk1['rt']); ?></td>
                                    <td><?= htmlspecialchars($kk1['rw']); ?></td>
                                    <td><?= $kk2['jum']; ?></td>
                                    <td><?= $kk3['jum']; ?></td>
                                    <td class="fw-bold"><?= $jumlah; ?></td>
                                </tr>
                                <?php 
                                    }
                                } catch(Exception $e) {}
                                ?>
                            </tbody>
                            <tfoot class="table-light fw-bold text-center">
                                <tr>
                                    <td colspan="3" class="text-end pe-3">TOTAL KESELURUHAN</td>
                                    <td><?= $jum1; ?></td>
                                    <td><?= $jum2; ?></td>
                                    <td class="text-primary"><?= $jum; ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="section-title position-relative pb-3 mb-4 mt-5 d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 text-dark">Data Kepala Keluarga (KK) Berdasarkan RT</h4>
                        <!-- Dummy Search & Sort UI -->
                        <div class="d-flex gap-2">
                            <input type="text" class="form-control form-control-sm" placeholder="Cari RT/RW...">
                            <select class="form-select form-select-sm">
                                <option>Urutkan</option>
                                <option>Jumlah KK Terbanyak</option>
                                <option>Jumlah KK Sedikit</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive table-container-scroll">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-primary text-center sticky-header">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>RT</th>
                                    <th>RW</th>
                                    <th>Jumlah KK</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php 
                                $no = 0;
                                $jum = 0;

                                try {
                                    $k1 = mysqli_query($koneksi, "SELECT * FROM penduduk GROUP BY rt");
                                    while ($kk1 = mysqli_fetch_array($k1)) {
                                        $jum1 = 0;
                                        $k2 = mysqli_query($koneksi, "SELECT nokk FROM penduduk WHERE rt='$kk1[rt]' GROUP BY nokk");
                                        while ($kk2 = mysqli_fetch_array($k2)) {
                                            $jum1++;
                                        }
                                        $no++;
                                        $jum += $jum1;
                                ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= htmlspecialchars($kk1['rt']); ?></td>
                                    <td><?= htmlspecialchars($kk1['rw']); ?></td>
                                    <td class="fw-bold"><?= $jum1; ?></td>
                                </tr>
                                <?php 
                                    }
                                } catch (Exception $e) {}
                                ?>
                            </tbody>
                            <tfoot class="table-light fw-bold text-center">
                                <tr>
                                    <td colspan="3" class="text-end pe-3">TOTAL KK KESELURUHAN</td>
                                    <td class="text-primary"><?= $jum; ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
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
                        <a href="#" class="btn btn-outline-primary btn-sm">Statistik</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Penduduk</a>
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
.table-container-scroll {
    max-height: 500px;
    overflow-y: auto;
}
.sticky-header th {
    position: sticky;
    top: 0;
    z-index: 10;
    background-color: var(--primary-light) !important;
    color: white !important;
    border-bottom: 2px solid var(--primary-dark);
}
.table-hover tbody tr:hover {
    background-color: rgba(20, 184, 166, 0.05) !important;
}
</style>

<?php include "bawah.php"; ?>
