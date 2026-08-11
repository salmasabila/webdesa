<?php 
include "atas.php";

if(!function_exists('cutText2')){
    function cutText2($text, $length, $mode = 2) {
        if ($mode != 1) {
            $char = substr($text, $length - 1, 1);
            if ($mode == 2) {
                while($char != ' ' && $length > 0) {
                    $length--;
                    $char = substr($text, $length - 1, 1);
                }
            }
        }
        return substr($text, 0, $length);
    }
}

$kk = [];
$id = null;
try {
    if (isset($_REQUEST['id'])) {
        $id = urldecode(decrypt($_REQUEST['id']));
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM layanan WHERE id=?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $id);
            mysqli_stmt_execute($stmt);
            $k = mysqli_stmt_get_result($stmt);
            if ($k) {
                $kk = mysqli_fetch_array($k) ?: [];
            }
        }
    }
} catch (Exception $e) {}
?>
<!-- Header Start -->
<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px; background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(15, 118, 110, 0.9)), url(img/desa.jpg) center center no-repeat; background-size: cover;">
    <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
            <h1 class="display-4 text-white animated zoomIn">Detail Layanan</h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white">Layanan</span>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white"><?= htmlspecialchars(cutText2($kk['judul'] ?? '', 40, 1)) . '...'; ?></span>
        </div>
    </div>
</div>
<!-- Header End -->


<!-- Blog Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-8">
                <!-- Blog Detail Start -->
                <div class="mb-5 bg-white shadow-sm p-4 rounded-3">
                    <?php if (!empty($kk['gambar'])) { ?>
                    <img loading="lazy" class="img-fluid w-100 rounded mb-5" src="img/<?= htmlspecialchars($kk['gambar']); ?>" alt="<?= htmlspecialchars($kk['judul']); ?>">
                    <?php } ?>
                    
                    <h1 class="mb-4 text-dark fw-bold"><?= htmlspecialchars($kk['judul'] ?? 'Layanan Tidak Ditemukan'); ?></h1>

                    <div class="lh-lg text-dark fs-5 mb-5" id="layanan-content">
                        <?= $kk['isi'] ?? '<p>Maaf, detail layanan tidak tersedia.</p>'; ?>
                    </div>
                    <style>
                        #layanan-content, #layanan-content * {
                            color: #000000 !important;
                        }
                    </style>
                    
                    <?php if ($id == 15) { // Administrasi ?>
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const content = document.getElementById('layanan-content');
                        if (content) {
                            const originalTable = content.querySelector('table');
                            if (originalTable) {
                                const items = [];
                                // Cari semua judul (biasanya di-bold di dalam p)
                                const titles = originalTable.querySelectorAll('p > strong, p > b, p strong, p b');
                                
                                titles.forEach(titleEl => {
                                    const titleText = titleEl.textContent.trim();
                                    if (titleText.length > 3 && titleText.toLowerCase() !== '&nbsp;') {
                                        // Cari elemen selanjutnya yang merupakan list
                                        const pParent = titleEl.closest('p');
                                        let next = pParent ? pParent.nextElementSibling : null;
                                        let reqHTML = '';
                                        
                                        while (next && (next.tagName === 'OL' || next.tagName === 'UL' || (next.tagName === 'P' && !next.querySelector('strong, b') && next.textContent.trim() !== ''))) {
                                            reqHTML += next.outerHTML;
                                            next = next.nextElementSibling;
                                        }
                                        
                                        if (reqHTML) {
                                            items.push({
                                                title: titleText,
                                                reqs: reqHTML
                                            });
                                        }
                                    }
                                });
                                
                                if (items.length > 0) {
                                    let newTable = `
                                        <div class="table-responsive shadow-sm rounded-3 border mb-5 mt-4">
                                            <table class="table table-bordered table-striped table-hover align-middle mb-0" style="border-color: #dee2e6;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center fw-bold text-uppercase" style="background-color: #9bbbe1; color: #000000; width: 5%; padding: 15px;">No</th>
                                                        <th class="text-center fw-bold text-uppercase" style="background-color: #9bbbe1; color: #000000; width: 35%; padding: 15px;">Jenis Layanan Administrasi</th>
                                                        <th class="text-center fw-bold text-uppercase" style="background-color: #9bbbe1; color: #000000; width: 60%; padding: 15px;">Persyaratan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                    `;
                                    
                                    items.forEach((item, idx) => {
                                        newTable += `
                                            <tr>
                                                <td class="text-center fw-bold text-dark" style="padding: 15px;">${idx + 1}</td>
                                                <td class="fw-bold text-dark" style="padding: 15px;">${item.title}</td>
                                                <td class="text-dark" style="padding: 15px;">
                                                    <div class="ms-3 ps-1" style="font-size: 0.95em;">
                                                        ${item.reqs}
                                                    </div>
                                                </td>
                                            </tr>
                                        `;
                                    });
                                    
                                    newTable += `
                                                </tbody>
                                            </table>
                                        </div>
                                    `;
                                    
                                    const wrapper = document.createElement('div');
                                    wrapper.innerHTML = newTable;
                                    originalTable.parentNode.replaceChild(wrapper.firstElementChild, originalTable);
                                }
                            }
                        }
                    });
                    </script>
                    <?php } ?>
                    
                    <?php if ($id == 17) { ?>
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const content = document.getElementById('layanan-content');
                        if (content) {
                            // Hapus link "Klik untuk pelayanan"
                            const links = content.querySelectorAll('a');
                            links.forEach(a => {
                                if (a.textContent.toLowerCase().includes('klik untuk pelayanan')) {
                                    const p = a.closest('p');
                                    if (p) p.remove();
                                }
                            });
                            
                            // Hapus hr dari CMS agar tidak dobel
                            content.querySelectorAll('hr').forEach(hr => hr.remove());
                            
                            const table = content.querySelector('table');
                            if (table) {
                                const cardsHtml = ['<div class="row g-4 mb-4">'];
                                table.querySelectorAll('tr').forEach((tr, index) => {
                                    if (index > 0) { // Skip header row
                                        const tds = tr.querySelectorAll('td');
                                        if (tds.length >= 2) {
                                            const title = tds[0].innerHTML.trim();
                                            const reqs = tds[1].innerHTML.trim();
                                            cardsHtml.push(`
                                                <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                                    <div class="card h-100 shadow-sm border-0 bg-light rounded-3">
                                                        <div class="card-header bg-primary text-white fw-bold py-3 border-0 rounded-top-3">
                                                            <i class="bi bi-file-earmark-text me-2"></i> ${title}
                                                        </div>
                                                        <div class="card-body p-4 bg-white fs-6">
                                                            ${reqs}
                                                        </div>
                                                    </div>
                                                </div>
                                            `);
                                        }
                                    }
                                });
                                cardsHtml.push('</div>');
                                
                                if (cardsHtml.length > 2) { // 2 items = opening & closing div
                                    const wrapper = document.createElement('div');
                                    wrapper.innerHTML = cardsHtml.join('');
                                    table.parentNode.replaceChild(wrapper, table);
                                }
                            }
                        }
                    });
                    </script>
                    <?php } ?>
                    
                    <?php if ($id == 16) { // Aduan ?>
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const content = document.getElementById('layanan-content');
                        if (content) {
                            // Hapus link "Laporkan Aduan"
                            const links = content.querySelectorAll('a');
                            links.forEach(a => {
                                if (a.textContent.toLowerCase().includes('laporkan aduan')) {
                                    const p = a.closest('p');
                                    if (p) p.remove();
                                }
                            });
                            
                            // Hapus hr dari CMS agar tidak dobel
                            content.querySelectorAll('hr').forEach(hr => hr.remove());
                            
                            // Bold "Pelayanan aduan masyarakat"
                            content.innerHTML = content.innerHTML.replace(/Pelayanan aduan masyarakat/gi, '<strong>Pelayanan aduan masyarakat</strong>');
                        }
                    });
                    </script>
                    <?php } ?>

                    <hr class="mb-5">
                    
                    <!-- Form Pengajuan -->
                    <?php if (in_array($id, [12, 15, 16, 17])) { ?>
                        <h3 class="mb-4 text-dark fw-bold">
                            <?php 
                                if ($id == 12) echo 'Isi Survey';
                                elseif ($id == 16) echo 'Isi Aduan';
                                elseif ($id == 17) echo 'Ajukan Layanan Daring';
                                else echo 'Form Pengajuan Layanan';
                            ?>
                        </h3>
                        <form id="formPengajuan" class="needs-validation" novalidate onsubmit="return handleFormSubmit(event)" action="proses_layanan.php" method="POST">
                            <input type="hidden" name="jenis_layanan_id" value="<?= htmlspecialchars($id); ?>">
                            
                            <!-- NIK field removed as requested by user -->
                            
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" required placeholder="Sesuai KTP">
                                <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                            </div>

                            <?php if ($id != 12) { ?>
                            <div class="mb-3">
                                <label for="tanggal" class="form-label fw-bold">Tanggal Pengajuan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" required value="<?= date('Y-m-d'); ?>">
                            </div>
                            <?php } else { ?>
                                <input type="hidden" name="tanggal" value="<?= date('Y-m-d'); ?>">
                            <?php } ?>
                            
                            <?php if ($id == 12) { // Survei ?>
                                <div class="mb-4 mt-4">
                                    <label class="form-label fw-bold mb-3">Tingkat Kepuasan <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-4">
                                        <!-- Custom Radio Puas -->
                                        <div class="survey-radio">
                                            <input type="radio" class="btn-check" name="nilai" id="puas" value="5" required>
                                            <label class="btn btn-outline-light border-0 text-dark d-flex flex-column align-items-center p-3" for="puas">
                                                <span style="font-size: 5rem; line-height: 1;">😁</span>
                                                <span class="fw-bold fs-5 mt-2">Puas</span>
                                            </label>
                                        </div>
                                        <!-- Custom Radio Tidak Puas -->
                                        <div class="survey-radio">
                                            <input type="radio" class="btn-check" name="nilai" id="tidak_puas" value="2" required>
                                            <label class="btn btn-outline-light border-0 text-dark d-flex flex-column align-items-center p-3" for="tidak_puas">
                                                <span style="font-size: 5rem; line-height: 1;">😞</span>
                                                <span class="fw-bold fs-5 mt-2">Tidak Puas</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="invalid-feedback d-block" style="display: none;" id="nilaiError">Silakan pilih tingkat kepuasan.</div>
                                </div>
                                
                                <style>
                                    .survey-radio label {
                                        transition: all 0.2s;
                                        border-radius: 15px !important;
                                        filter: grayscale(100%);
                                        opacity: 0.6;
                                    }
                                    .survey-radio input:checked + label {
                                        filter: grayscale(0%);
                                        opacity: 1;
                                        background-color: #f8f9fa;
                                        transform: scale(1.1);
                                    }
                                    .survey-radio label:hover {
                                        filter: grayscale(50%);
                                        opacity: 0.8;
                                        background-color: #f8f9fa;
                                    }
                                </style>
                                
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        // Bersihkan Konten Survei
                                        const content = document.getElementById('layanan-content');
                                        if (content) {
                                            // Hapus link "Isi Survei" dan HR di sekitarnya
                                            const links = content.querySelectorAll('a');
                                            links.forEach(a => {
                                                if (a.textContent.toLowerCase().includes('isi survei') || a.textContent.toLowerCase().includes('isi survey')) {
                                                    const p = a.closest('p');
                                                    if (p) p.remove();
                                                }
                                            });
                                            content.querySelectorAll('hr').forEach(hr => hr.remove());
                                            
                                            // Bold teks penting (SKM, Permenpan, dll)
                                            content.innerHTML = content.innerHTML
                                                .replace(/SURVEI KEPUASAN MASYARAKAT \(SKM\)/g, '<strong>SURVEI KEPUASAN MASYARAKAT (SKM)</strong>')
                                                .replace(/pengukuran secara kuantitatif dan kualitatif/g, '<strong>pengukuran secara kuantitatif dan kualitatif</strong>')
                                                .replace(/tolok ukur untuk menilai tingkat kualitas pelayanan/g, '<strong>tolok ukur untuk menilai tingkat kualitas pelayanan</strong>')
                                                .replace(/Permenpan No\. 14 Tahun 2017/g, '<strong>Permenpan No. 14 Tahun 2017</strong>')
                                                .replace(/pengukuran secara komprehensif/g, '<strong>pengukuran secara komprehensif</strong>')
                                                .replace(/mendorong partisipasi masyarakat/g, '<strong>mendorong partisipasi masyarakat</strong>')
                                                .replace(/meningkatkan kualitas pelayanan/g, '<strong>meningkatkan kualitas pelayanan</strong>');
                                        }
                                    });
                                </script>

                                <div class="mb-4">
                                    <label for="pesan" class="form-label fw-bold">Kritik & Saran</label>
                                    <textarea class="form-control" id="pesan" name="pesan" rows="4" placeholder="Tuliskan kritik dan saran Anda..."></textarea>
                                </div>
                            <?php } elseif ($id == 15) { // Administrasi ?>
                                <div class="mb-3">
                                    <label for="jenis_surat" class="form-label fw-bold">Jenis Surat <span class="text-danger">*</span></label>
                                    <select class="form-select" id="jenis_surat" name="jenis_surat" required>
                                        <option value="">Pilih Jenis Surat</option>
                                        <option value="Kartu Keluarga Baru">Kartu Keluarga Baru</option>
                                        <option value="Penambahan Anggota Keluarga">Penambahan Anggota Keluarga</option>
                                        <option value="Perubahan Kartu Keluarga">Perubahan Kartu Keluarga</option>
                                        <option value="e-KTP">Pembuatan/Pembaruan e-KTP</option>
                                        <option value="Pindah Keluar">Surat Keterangan Pindah (Keluar)</option>
                                        <option value="Pindah Datang">Surat Keterangan Pindah (Datang)</option>
                                        <option value="Akta Kelahiran">Akta Kelahiran</option>
                                        <option value="Akta Kematian">Akta Kematian</option>
                                        <option value="SKTM">Surat Keterangan Tidak Mampu (SKTM)</option>
                                        <option value="SKCK">Pengantar SKCK</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="pesan" class="form-label fw-bold">Keperluan Tambahan</label>
                                    <textarea class="form-control" id="pesan" name="pesan" rows="4" placeholder="Tuliskan detail keperluan..."></textarea>
                                </div>
                            <?php } elseif ($id == 16) { // Aduan ?>
                                <div class="mb-3">
                                    <label for="kategori_aduan" class="form-label fw-bold">Kategori Aduan <span class="text-danger">*</span></label>
                                    <select class="form-select" id="kategori_aduan" name="kategori_aduan" required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="Infrastruktur">Infrastruktur (Jalan, Jembatan, dll)</option>
                                        <option value="Pelayanan">Pelayanan Masyarakat</option>
                                        <option value="Sosial">Bantuan Sosial</option>
                                        <option value="Keamanan">Keamanan & Ketertiban</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="pesan" class="form-label fw-bold">Detail Aduan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="pesan" name="pesan" rows="4" required placeholder="Jelaskan secara rinci aduan Anda..."></textarea>
                                    <div class="invalid-feedback">Detail aduan wajib diisi.</div>
                                </div>
                            <?php } elseif ($id == 17) { // Daring ?>
                                <div class="mb-3">
                                    <label for="jenis_layanan" class="form-label fw-bold">Jenis Layanan Daring <span class="text-danger">*</span></label>
                                    <select class="form-select mb-2" id="jenis_layanan_select" onchange="toggleLayananLainnya(this.value)">
                                        <option value="">Pilih Jenis Layanan</option>
                                        <option value="Pembuatan Surat Keterangan Usaha (SKU)">Pembuatan Surat Keterangan Usaha (SKU)</option>
                                        <option value="Pembuatan Surat Keterangan Domisili">Pembuatan Surat Keterangan Domisili</option>
                                        <option value="Pembuatan Surat Keterangan Belum Menikah">Pembuatan Surat Keterangan Belum Menikah</option>
                                        <option value="Pembuatan Surat Keterangan Penghasilan">Pembuatan Surat Keterangan Penghasilan</option>
                                        <option value="Lainnya">Lainnya (Tulis Sendiri)</option>
                                    </select>
                                    <input type="text" class="form-control d-none mt-2" id="jenis_layanan" name="jenis_layanan" placeholder="Sebutkan layanan yang dibutuhkan">
                                    <div class="invalid-feedback">Jenis layanan wajib diisi.</div>
                                </div>
                                <script>
                                function toggleLayananLainnya(val) {
                                    const input = document.getElementById('jenis_layanan');
                                    if(val === 'Lainnya' || val === '') {
                                        input.classList.remove('d-none');
                                        input.value = '';
                                        if(val === '') input.classList.add('d-none');
                                        input.setAttribute('required', 'required');
                                    } else {
                                        input.classList.add('d-none');
                                        input.value = val;
                                        input.removeAttribute('required');
                                    }
                                }
                                </script>
                                <div class="mb-4">
                                    <label for="pesan" class="form-label fw-bold">Pesan / Keterangan</label>
                                    <textarea class="form-control" id="pesan" name="pesan" rows="4" placeholder="Tuliskan keterangan tambahan..."></textarea>
                                </div>
                            <?php } ?>
                            
                            <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill fw-bold w-100 w-md-auto" id="btnSubmitForm">
                                <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true" id="spinnerSubmit"></span>
                                <span id="textSubmit">Ajukan Sekarang</span>
                            </button>
                        </form>
                    <?php } ?>
                </div>
                <!-- Blog Detail End -->
            </div>

            <script>
            function handleFormSubmit(event) {
                event.preventDefault();
                const form = event.target;
                
                if (!form.checkValidity()) {
                    event.stopPropagation();
                    form.classList.add('was-validated');
                    return false;
                }
                
                const btn = document.getElementById('btnSubmitForm');
                const spinner = document.getElementById('spinnerSubmit');
                const text = document.getElementById('textSubmit');
                
                btn.disabled = true;
                spinner.classList.remove('d-none');
                text.innerText = 'Memproses...';
                
                const formData = new FormData(form);
                
                fetch(form.action, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        alert(data.message);
                        form.reset();
                        form.classList.remove('was-validated');
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Terjadi kesalahan saat mengirim pengajuan.');
                    console.error('Error:', error);
                })
                .finally(() => {
                    btn.disabled = false;
                    spinner.classList.add('d-none');
                    text.innerText = 'Ajukan Sekarang';
                });
                
                return false;
            }

            document.querySelectorAll('#formPengajuan input, #formPengajuan textarea, #formPengajuan select').forEach(input => {
                input.addEventListener('change', function() {
                    if (this.checkValidity()) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    } else {
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                    }
                });
            });
            </script>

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
                            <?= htmlspecialchars(cutText2($bb['judul'], 45, 1) . '...'); ?>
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
                        <a href="#" class="btn btn-outline-primary btn-sm">Infrastruktur</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Sosial</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Pelayanan</a>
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
<!-- Blog End -->

<?php include "bawah.php"; ?>hp";
?>
