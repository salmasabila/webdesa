<?php 
include "atas.php";

try {
    $id = isset($_REQUEST['id']) ? urldecode(decrypt($_REQUEST['id'])) : '';
    $kk = ['judul' => 'Statistik Desa']; // Default
    if(!empty($id)) {
        $k = mysqli_query($koneksi, "SELECT * FROM konten WHERE id='$id'");
        if(mysqli_num_rows($k) > 0) {
            $kk = mysqli_fetch_array($k);
        }
    }
} catch (Exception $e) {}
?>
<script type="text/javascript" src="js/Chart.js"></script>

<!-- Header Start -->
<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px; background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(15, 118, 110, 0.9)), url(img/desa.jpg) center center no-repeat; background-size: cover;">
    <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
            <h1 class="display-4 text-white animated zoomIn">Statistik Desa</h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white"><?= htmlspecialchars($kk['judul'] ?? 'Statistik'); ?></span>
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
                    <!-- Chart Start -->
                    <div class="col-md-6 wow slideInUp" data-wow-delay="0.1s">
                        <div class="card border-0 shadow-sm rounded p-3 h-100">
                            <h6 class="text-center fw-bold mb-3">JUMLAH PENDUDUK KEBAYANAN</h6>
                            <div class="w-100 h-100 d-flex justify-content-center align-items-center">
                                <canvas id="myChart" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>
                     
                    <div class="col-md-6 wow slideInUp" data-wow-delay="0.2s">
                        <div class="card border-0 shadow-sm rounded p-3 h-100">
                            <h6 class="text-center fw-bold mb-3">STATUS PERKAWINAN</h6>
                            <div class="w-100 h-100 d-flex justify-content-center align-items-center">
                                <canvas id="myChart2" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 wow slideInUp" data-wow-delay="0.3s">
                        <div class="card border-0 shadow-sm rounded p-3 h-100">
                            <h6 class="text-center fw-bold mb-3">AGAMA</h6>
                            <div class="w-100 h-100 d-flex justify-content-center align-items-center">
                                <canvas id="myChart3" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 wow slideInUp" data-wow-delay="0.4s">
                        <div class="card border-0 shadow-sm rounded p-3 h-100">
                            <h6 class="text-center fw-bold mb-3">JENIS KELAMIN</h6>
                            <div class="w-100 h-100 d-flex justify-content-center align-items-center">
                                <canvas id="myChart4" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 wow slideInUp" data-wow-delay="0.5s">
                        <div class="card border-0 shadow-sm rounded p-3 h-100">
                            <h6 class="text-center fw-bold mb-3">JUMLAH KEPALA KELUARGA (KK)</h6>
                            <div class="w-100 h-100 d-flex justify-content-center align-items-center">
                                <canvas id="myChart5" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>
                    <!-- Chart End -->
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

<?php
try {
    $kb1 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE kebayanan='Kebayanan 1'");
    $kkb1 = mysqli_fetch_array($kb1);

    $kb2 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE kebayanan='Kebayanan 2'");
    $kkb2 = mysqli_fetch_array($kb2);

    $kb3 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE kebayanan='Kebayanan 3'");
    $kkb3 = mysqli_fetch_array($kb3);

    $ks1 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE status='BELUM KAWIN'");
    $kks1 = mysqli_fetch_array($ks1);

    $ks2 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE status LIKE '%CERAI%'");
    $kks2 = mysqli_fetch_array($ks2);

    $ks3 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE status LIKE 'KAWIN%'");
    $kks3 = mysqli_fetch_array($ks3);

    $ks4 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE status=''");
    $kks4 = mysqli_fetch_array($ks4);

    $ka1 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE agama='ISLAM'");
    $kka1 = mysqli_fetch_array($ka1);

    $ka2 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE agama='KATHOLIK'");
    $kka2 = mysqli_fetch_array($ka2);

    $ka3 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE agama='KRISTEN'");
    $kka3 = mysqli_fetch_array($ka3);

    $ka4 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE agama='HINDU'");
    $kka4 = mysqli_fetch_array($ka4);

    $ka5 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE agama='BUDHA'");
    $kka5 = mysqli_fetch_array($ka5);

    $jk1 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE jk='L'");
    $jjk1 = mysqli_fetch_array($jk1);

    $jk2 = mysqli_query($koneksi, "SELECT count(id) as jum FROM penduduk WHERE jk='P'");
    $jjk2 = mysqli_fetch_array($jk2);

    $no = 0; $no1 = 0; $no2 = 0;
    
    $kg1 = mysqli_query($koneksi, "SELECT nokk FROM penduduk WHERE kebayanan='Kebayanan 1' GROUP BY nokk");
    $no = mysqli_num_rows($kg1);

    $kg2 = mysqli_query($koneksi, "SELECT nokk FROM penduduk WHERE kebayanan='Kebayanan 2' GROUP BY nokk");
    $no1 = mysqli_num_rows($kg2);

    $kg3 = mysqli_query($koneksi, "SELECT nokk FROM penduduk WHERE kebayanan='Kebayanan 3' GROUP BY nokk");
    $no2 = mysqli_num_rows($kg3);
} catch (Exception $e) {}
?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero:true
                }
            }]
        },
        legend: {
            display: false
        }
    };

    var bgColors = [
        'rgba(255, 99, 132, 0.6)',
        'rgba(54, 162, 235, 0.6)',
        'rgba(255, 206, 86, 0.6)',
        'rgba(75, 192, 192, 0.6)',
        'rgba(153, 102, 255, 0.6)'
    ];
    var borderColors = [
        'rgba(255,99,132,1)',
        'rgba(54, 162, 235, 1)',
        'rgba(255, 206, 86, 1)',
        'rgba(75, 192, 192, 1)',
        'rgba(153, 102, 255, 1)'
    ];

    if(document.getElementById("myChart")) {
        new Chart(document.getElementById("myChart").getContext('2d'), {
            type: 'bar',
            data: {
                labels: ["Keb. I", "Keb. II", "Keb. III"],
                datasets: [{
                    label: 'Penduduk',
                    data: [<?= intval($kkb1['jum'] ?? 0);?>, <?= intval($kkb2['jum'] ?? 0);?>, <?= intval($kkb3['jum'] ?? 0);?>],
                    backgroundColor: bgColors,
                    borderColor: borderColors,
                    borderWidth: 1
                }]
            },
            options: chartOptions
        });
    }

    if(document.getElementById("myChart2")) {
        new Chart(document.getElementById("myChart2").getContext('2d'), {
            type: 'bar',
            data: {
                labels: ["Belum Kawin","Cerai","Kawin","Lainnya"],
                datasets: [{
                    label: 'Jumlah',
                    data: [<?= intval($kks1['jum'] ?? 0);?>, <?= intval($kks2['jum'] ?? 0);?>, <?= intval($kks3['jum'] ?? 0);?>, <?= intval($kks4['jum'] ?? 0);?>],
                    backgroundColor: bgColors,
                    borderColor: borderColors,
                    borderWidth: 1
                }]
            },
            options: chartOptions
        });
    }

    if(document.getElementById("myChart3")) {
        new Chart(document.getElementById("myChart3").getContext('2d'), {
            type: 'bar',
            data: {
                labels: ["Islam","Katolik","Kristen","Hindu","Budha"],
                datasets: [{
                    label: 'Jumlah',
                    data: [<?= intval($kka1['jum'] ?? 0);?>, <?= intval($kka2['jum'] ?? 0);?>, <?= intval($kka3['jum'] ?? 0);?>, <?= intval($kka4['jum'] ?? 0);?>, <?= intval($kka5['jum'] ?? 0);?>],
                    backgroundColor: bgColors,
                    borderColor: borderColors,
                    borderWidth: 1
                }]
            },
            options: chartOptions
        });
    }

    if(document.getElementById("myChart4")) {
        new Chart(document.getElementById("myChart4").getContext('2d'), {
            type: 'pie',
            data: {
                labels: ["Laki-Laki","Perempuan"],
                datasets: [{
                    data: [<?= intval($jjk1['jum'] ?? 0);?>, <?= intval($jjk2['jum'] ?? 0);?>],
                    backgroundColor: [bgColors[1], bgColors[0]],
                    borderColor: [borderColors[1], borderColors[0]],
                    borderWidth: 1
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    if(document.getElementById("myChart5")) {
        new Chart(document.getElementById("myChart5").getContext('2d'), {
            type: 'bar',
            data: {
                labels: ["Keb. I", "Keb. II", "Keb. III"],
                datasets: [{
                    label: 'Jumlah KK',
                    data: [<?= intval($no);?>, <?= intval($no1);?>, <?= intval($no2);?>],
                    backgroundColor: bgColors,
                    borderColor: borderColors,
                    borderWidth: 1
                }]
            },
            options: chartOptions
        });
    }
});
</script>

<?php include "bawah.php"; ?>hp";
?>
