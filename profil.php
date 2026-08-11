<?php 
include "atas.php";

try {
    $id = isset($_REQUEST['id']) ? urldecode(decrypt($_REQUEST['id'])) : '';
    $kk = ['judul' => 'Konten', 'gambar' => '', 'isi' => 'Konten tidak ditemukan.'];
    if(!empty($id)) {
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM konten WHERE id=?");
        mysqli_stmt_bind_param($stmt, "s", $id);
        mysqli_stmt_execute($stmt);
        $k = mysqli_stmt_get_result($stmt);
        if(mysqli_num_rows($k) > 0) {
            $kk = mysqli_fetch_array($k);
        }
    }
} catch (Exception $e) {}
?>

<!-- Header Start -->
<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px; background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(15, 118, 110, 0.9)), url(img/desa.jpg) center center no-repeat; background-size: cover;">
    <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
            <h1 class="display-4 text-white animated zoomIn"><?= htmlspecialchars($kk['judul']); ?></h1>
            <a href="index.php" class="h5 text-white">Beranda</a>
            <i class="bi bi-circle-fill text-white px-2" style="font-size: 8px;"></i>
            <span class="h5 text-white">Profil</span>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Content Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-8">
                <!-- Detail Start -->
                <div class="mb-5 bg-white shadow-sm p-4 p-md-5 rounded-3">
                    <?php if(!empty($kk['gambar']) && file_exists("img/".$kk['gambar'])) : ?>
                        <div class="position-relative overflow-hidden rounded mb-5 shadow-sm">
                            <img loading="lazy" class="img-fluid w-100" src="img/<?= htmlspecialchars($kk['gambar']); ?>" alt="<?= htmlspecialchars($kk['judul']); ?>" style="object-fit: cover; max-height: 500px;">
                        </div>
                    <?php endif; ?>
                    
                    <h2 class="mb-4 text-dark fw-bold"><?= htmlspecialchars($kk['judul']); ?></h2>
                    <div class="d-flex mb-4 text-muted small border-bottom pb-3">
                        <span class="me-3"><i class="bi bi-person text-primary me-2"></i>Admin Desa</span>
                        <span><i class="bi bi-folder2-open text-primary me-2"></i>Profil Desa</span>
                    </div>

                    <div class="content-body text-dark lh-lg" style="font-size: 1.05rem;">
                        <?= $kk['isi']; ?>
                    </div>
                    
                </div>
                    <!-- Script for UI Enhancements & Bug Fixes -->
                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const title = "<?= addslashes($kk['judul'] ?? '') ?>";
                        const contentBody = document.querySelector('.content-body');
                        if (!contentBody) return;

                        // [STRICT UI] Global Force Color #000000 for relevant sections
                        const strictlyBlackSections = ['visi', 'strategi', 'kebijakan', 'tugas', 'fungsi', 'lembaga', 'inventaris', 'investaris'];
                        if (strictlyBlackSections.some(sec => title.toLowerCase().includes(sec))) {
                            contentBody.style.color = '#000000';
                            contentBody.querySelectorAll('*').forEach(el => {
                                if (el.style) el.style.color = '#000000';
                            });
                        }

                        // 1. SECTION VISI
                        if (title.toLowerCase().includes('visi')) {
                            let visiText = '';
                            let misiItems = [];
                            contentBody.querySelectorAll('p').forEach(p => {
                                if (p.textContent.toUpperCase().includes('TERWUJUDNYA') || p.textContent.includes('Visi :')) {
                                    visiText = p.textContent.replace('Visi :', '').trim();
                                    visiText = visiText.replace(/^["“”]+|["“”]+$/g, '');
                                }
                            });
                            contentBody.querySelectorAll('ol, ul').forEach(list => {
                                list.querySelectorAll('li').forEach(li => {
                                    let text = li.textContent.trim();
                                    if (text.toLowerCase() !== 'visi desa' && text.toLowerCase() !== 'misi desa') {
                                        misiItems.push(text);
                                    }
                                });
                            });
                            
                            let html = `
                            <!-- Section 1 - Visi -->
                            <div class="row wow fadeInUp" data-wow-delay="0.1s">
                                <div class="col-12 text-center mb-5">
                                    <div class="bg-white mx-auto" style="max-width: 800px; border: 2px solid #0F766E; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); padding: 3rem 2rem;">
                                        <div class="d-inline-flex align-items-center justify-content-center mb-4" style="background-color: #14B8A6; width: 70px; height: 70px; border-radius: 50%;">
                                            <i class="bi bi-eye-fill text-white fs-1"></i>
                                        </div>
                                        <h3 class="fw-bold mb-4" style="color: #000000; letter-spacing: 1px;">Visi</h3>
                                        <p class="fst-italic mx-auto mb-0" style="color: #4B5563; max-width: 600px; font-size: 1.25rem; line-height: 1.6;">"${visiText}"</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section 2 - Misi -->
                            <div class="row wow fadeInUp" data-wow-delay="0.2s">
                                <div class="col-12 text-center mt-5 mb-4">
                                    <h3 class="fw-bold mb-3" style="color: #000000; letter-spacing: 1px;">MISI</h3>
                                </div>
                            </div>
                            
                            <!-- Section 3 - Daftar Misi -->
                            <div class="row g-4 mb-5 justify-content-center">
                            `;
                            
                            const misiThemes = ['Transparansi Anggaran', 'Pelayanan Masyarakat', 'Pembangunan Merata', 'Pengentasan Kemiskinan', 'Peningkatan Kesejahteraan'];
                            
                            if (misiItems.length > 0) {
                                misiItems.forEach((misi, i) => {
                                    const theme = misiThemes[i] || 'Misi Desa ' + (i+1);
                                    html += `
                                    <div class="col-12 col-md-6 col-lg-4 wow slideInUp" data-wow-delay="0.${(i%5)+1}s">
                                        <div class="bg-white p-4 h-100 shadow-sm text-center card-misi-hover" style="border-radius: 16px; border: 1px solid #E5E7EB; transition: 0.3s;">
                                            <div class="d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="background-color: #0F766E; width: 60px; height: 60px; border-radius: 50%;">
                                                <span class="text-white fs-3 fw-bold">${i+1}</span>
                                            </div>
                                            <h5 class="fw-bold mb-3" style="color: #14B8A6;">${theme}</h5>
                                            <p class="mb-0" style="color: #000000; font-size: 1rem; line-height: 1.6;">${misi}</p>
                                        </div>
                                    </div>
                                    `;
                                });
                            }
                            
                            html += `
                            </div>
                            
                            <style>
                                .card-misi-hover:hover {
                                    transform: translateY(-5px);
                                    box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
                                    border-color: #14B8A6 !important;
                                }
                            </style>
                            `;
                            contentBody.innerHTML = html;
                        }

                        // 2. SECTION STRATEGI DAN KEBIJAKAN
                        if (title.toLowerCase().includes('strategi')) {
                            let strategiItems = [];
                            let kebijakanItems = [];
                            let prioritasItems = [];
                            
                            const ols = contentBody.querySelectorAll('ol');
                            if(ols.length > 0) {
                                ols[0].querySelectorAll('li').forEach(li => strategiItems.push(li.textContent.trim()));
                            }
                            if(ols.length > 1) {
                                ols[1].querySelectorAll('li').forEach(li => prioritasItems.push(li.textContent.trim()));
                            }
                            
                            const uls = contentBody.querySelectorAll('ul');
                            uls.forEach(ul => {
                                let title = ul.querySelector('li').textContent.trim();
                                let content = '';
                                let nextNode = ul.nextElementSibling;
                                while(nextNode && nextNode.tagName !== 'UL' && nextNode.tagName !== 'OL') {
                                    if(nextNode.textContent.includes('6 (enam) tahun kedepan')) {
                                        break;
                                    }
                                    content += nextNode.outerHTML;
                                    nextNode = nextNode.nextElementSibling;
                                }
                                kebijakanItems.push({title, content});
                            });
                            
                            let html = `
                            <!-- Section 1 - Strategi Pembangunan Desa -->
                            <div class="row wow fadeInUp" data-wow-delay="0.1s">
                                <div class="col-12 text-center mt-3 mb-5">
                                    <h3 class="fw-bold mb-3" style="color: #000000; letter-spacing: 1px;">Strategi Pembangunan Desa</h3>
                                </div>
                            </div>
                            <div class="row g-4 mb-5 justify-content-center">
                            `;
                            const strategiIcons = ['bi-bullseye', 'bi-graph-up-arrow', 'bi-people-fill'];
                            strategiItems.forEach((item, i) => {
                                const icon = strategiIcons[i] || 'bi-check-circle';
                                html += `
                                <div class="col-12 col-md-4 wow slideInUp" data-wow-delay="0.${(i%3)+1}s">
                                    <div class="bg-white p-4 h-100 shadow-sm text-center card-strategi" style="border-radius: 12px; border-top: 5px solid #0F766E; transition: 0.3s;">
                                        <div class="mb-4 mt-2">
                                            <i class="bi ${icon}" style="color: #14B8A6; font-size: 40px;"></i>
                                        </div>
                                        <p class="mb-0" style="color: #000000; font-size: 1.05rem;">${item}</p>
                                    </div>
                                </div>
                                `;
                            });
                            
                            html += `
                            </div>
                            
                            <!-- Section 2 - Arah Kebijakan Desa -->
                            <div class="row wow fadeInUp mt-5 pt-3" data-wow-delay="0.2s">
                                <div class="col-12 text-center mb-5">
                                    <h3 class="fw-bold mb-3" style="color: #000000; letter-spacing: 1px;">Arah Kebijakan Desa</h3>
                                </div>
                                <div class="col-lg-10 offset-lg-1">
                                    <div class="accordion shadow-sm" id="accordionKebijakan" style="border-radius: 12px; overflow: hidden; border: 1px solid #E5E7EB;">
                            `;
                            const kebijakanIcons = ['bi-bank', 'bi-tree']; 
                            kebijakanItems.forEach((item, i) => {
                                const icon = kebijakanIcons[i] || 'bi-info-circle';
                                html += `
                                        <div class="accordion-item border-0 ${i !== kebijakanItems.length - 1 ? 'border-bottom' : ''}">
                                            <h2 class="accordion-header" id="headingKeb${i}">
                                                <button class="accordion-button ${i!==0?'collapsed':''} bg-white fw-bold py-4" style="color: #000000; font-size: 1.1rem; box-shadow: none;" type="button" data-bs-toggle="collapse" data-bs-target="#collapseKeb${i}">
                                                    <i class="bi ${icon} me-3 fs-4" style="color: #0F766E;"></i> ${item.title}
                                                </button>
                                            </h2>
                                            <div id="collapseKeb${i}" class="accordion-collapse collapse ${i===0?'show':''}" data-bs-parent="#accordionKebijakan">
                                                <div class="accordion-body bg-light text-dark p-4 lh-lg" style="font-size: 1.05rem;">
                                                    ${item.content}
                                                </div>
                                            </div>
                                        </div>
                                `;
                            });
                            
                            html += `
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section 3 - Prioritas Pengembangan Desa -->
                            <div class="row wow fadeInUp mt-5 pt-5" data-wow-delay="0.3s">
                                <div class="col-12 text-center mb-5">
                                    <h3 class="fw-bold mb-3" style="color: #000000; letter-spacing: 1px;">Prioritas Pengembangan Desa 6 Tahun Kedepan</h3>
                                </div>
                            </div>
                            <div class="row g-4 justify-content-center mb-5">
                            `;
                            
                            const prioritasIcons = ['bi-laptop', 'bi-hospital', 'bi-mortarboard-fill', 'bi-shop', 'bi-tree-fill'];
                            const prioritasTitles = ['Pelayanan Administrasi', 'Pelayanan Kesehatan', 'Bidang Pendidikan', 'Akses Perekonomian', 'Pelestarian Lingkungan'];
                            
                            prioritasItems.forEach((item, i) => {
                                const icon = prioritasIcons[i] || 'bi-check-circle';
                                const title = prioritasTitles[i] || 'Prioritas ' + (i+1);
                                
                                html += `
                                <div class="col-12 col-lg-10 wow slideInUp" data-wow-delay="0.${(i%5)+1}s">
                                    <div class="bg-white p-4 shadow-sm card-strategi" style="border-radius: 12px; border-left: 5px solid #0F766E; transition: 0.3s;">
                                        <div class="d-flex flex-column flex-md-row align-items-md-center">
                                            <div class="me-md-4 mb-3 mb-md-0 text-center" style="min-width: 80px;">
                                                <i class="bi ${icon}" style="color: #14B8A6; font-size: 45px;"></i>
                                            </div>
                                            <div class="text-start">
                                                <h5 class="fw-bold mb-2" style="color: #0F766E;">${title}</h5>
                                                <p class="mb-0" style="color: #4B5563; font-size: 1.05rem; line-height: 1.6;">${item}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                `;
                            });
                            
                            html += `
                            </div>
                            <style>
                                .card-strategi:hover {
                                    transform: translateY(-5px);
                                    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
                                }
                                .accordion-button::after {
                                    filter: brightness(0);
                                }
                            </style>
                            `;
                            
                            contentBody.innerHTML = html;
                        }

                        // 3. SECTION TUGAS POKOK DAN FUNGSI PERANGKAT DESA
                        if (title.toLowerCase().includes('tugas') && title.toLowerCase().includes('fungsi')) {
                            let accordionHtml = '<div class="accordion accordion-flush shadow-sm mt-5" id="accordionLevel1" style="border-radius: 12px; border: 1px solid #E5E7EB; overflow: hidden;">';
                            let level1Count = 0;
                            let level2Count = 0;
                            
                            let currentLevel1Title = '';
                            let currentLevel1Body = '';
                            let currentLevel2Title = '';
                            let currentLevel2Body = '';
                            
                            const flushLevel2 = () => {
                                if (currentLevel2Title !== '') {
                                    currentLevel1Body += `
                                    <div class="accordion-item bg-white" style="border: none; border-left: 3px solid #14B8A6; margin-bottom: 8px; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                        <h2 class="accordion-header" id="headingL2_${level2Count}">
                                            <button class="accordion-button collapsed fw-semi-bold py-3 sub-accordion-btn" type="button" data-bs-toggle="collapse" data-bs-target="#collapseL2_${level2Count}" style="box-shadow: none;">
                                                <i class="bi bi-arrow-return-right me-3 fs-5" style="color: #14B8A6;"></i> ${currentLevel2Title}
                                            </button>
                                        </h2>
                                        <div id="collapseL2_${level2Count}" class="accordion-collapse collapse" data-bs-parent="#accordionL2_${level1Count}">
                                            <div class="accordion-body bg-white text-start p-4 lh-lg" style="color: #000000; font-size: 1.05rem;">
                                                ${currentLevel2Body}
                                            </div>
                                        </div>
                                    </div>`;
                                    level2Count++;
                                    currentLevel2Title = '';
                                    currentLevel2Body = '';
                                }
                            };
                            
                            const flushLevel1 = () => {
                                flushLevel2();
                                if (currentLevel1Title !== '') {
                                    if (currentLevel1Body.includes('accordion-item')) {
                                        currentLevel1Body = `<div class="accordion accordion-flush mt-3" id="accordionL2_${level1Count}">${currentLevel1Body}</div>`;
                                    } else {
                                        currentLevel1Body = `<div class="mt-3 p-3 lh-lg bg-light rounded" style="color: #000000; font-size: 1.05rem;">${currentLevel1Body}</div>`;
                                    }
                                    
                                    accordionHtml += `
                                    <div class="accordion-item bg-white" style="border: none; border-bottom: 1px solid #E5E7EB; border-left: 6px solid #0F766E;">
                                        <h2 class="accordion-header" id="headingL1_${level1Count}">
                                            <button class="accordion-button collapsed fw-bold fs-5 py-4 main-accordion-btn" type="button" data-bs-toggle="collapse" data-bs-target="#collapseL1_${level1Count}" style="box-shadow: none;">
                                                <i class="bi bi-person-workspace me-3 fs-4 icon-main"></i> ${currentLevel1Title}
                                            </button>
                                        </h2>
                                        <div id="collapseL1_${level1Count}" class="accordion-collapse collapse" data-bs-parent="#accordionLevel1">
                                            <div class="accordion-body p-4 p-md-5" style="background-color: #FAFAFA;">
                                                ${currentLevel1Body}
                                            </div>
                                        </div>
                                    </div>`;
                                    level1Count++;
                                    currentLevel1Title = '';
                                    currentLevel1Body = '';
                                }
                            };
                            
                            Array.from(contentBody.children).forEach(child => {
                                let text = child.textContent.trim();
                                if (text === '') return;
                                
                                let isLevel1 = false;
                                let isLevel2 = false;
                                let cleanTitle = text;
                                
                                const upperText = text.toUpperCase();
                                
                                if (child.tagName === 'H3' || (child.tagName === 'P' && child.querySelector('strong'))) {
                                    if (upperText === 'DASAR HUKUM') {
                                        isLevel1 = true;
                                        cleanTitle = 'Dasar Hukum';
                                    } else if (upperText.includes('TUGAS POKOK DAN FUNGSI') || upperText.includes('KEDUDUKAN, TUGAS DAN WEWENANG')) {
                                        isLevel1 = true;
                                        if (upperText.includes('SEKRETARIS DESA')) cleanTitle = 'Sekretaris Desa';
                                        else if (upperText.includes('KEPALA SEKSI PEMERINTAHAN')) cleanTitle = 'Kepala Seksi Pemerintahan';
                                        else if (upperText.includes('KEPALA SEKSI KESEJAHTERAAN')) cleanTitle = 'Kepala Seksi Kesejahteraan';
                                        else if (upperText.includes('KEPALA SEKSI PELAYANAN')) cleanTitle = 'Kepala Seksi Pelayanan';
                                        else if (upperText.includes('TATA USAHA DAN UMUM')) cleanTitle = 'Kepala Urusan Tata Usaha dan Umum';
                                        else if (upperText.includes('PERENCANAAN')) cleanTitle = 'Kepala Urusan Perencanaan';
                                        else if (upperText.includes('KEUANGAN')) cleanTitle = 'Kepala Urusan Keuangan';
                                        else if (upperText.includes('KEBAYAN') || upperText.includes('KADUS')) cleanTitle = 'Kebayan / Kadus';
                                        else if (upperText.includes('KEPALA DESA')) cleanTitle = 'Kepala Desa';
                                    } else if (upperText.startsWith('TUGAS') || upperText.startsWith('FUNGSI') || upperText.startsWith('KEDUDUKAN') || upperText.startsWith('WEWENANG')) {
                                        isLevel2 = true;
                                        if (upperText.startsWith('TUGAS')) cleanTitle = 'Tugas';
                                        if (upperText.startsWith('FUNGSI')) cleanTitle = 'Fungsi';
                                        if (upperText.startsWith('KEDUDUKAN')) cleanTitle = 'Kedudukan';
                                        if (upperText.startsWith('WEWENANG')) cleanTitle = 'Wewenang';
                                    }
                                }
                                
                                if (isLevel1) {
                                    flushLevel1();
                                    currentLevel1Title = cleanTitle;
                                } else if (isLevel2) {
                                    if (currentLevel1Title === '') { currentLevel1Title = 'UMUM'; } 
                                    flushLevel2();
                                    currentLevel2Title = cleanTitle;
                                } else {
                                    // Process body content
                                    let contentHtml = '';
                                    if (child.tagName === 'OL' || child.tagName === 'UL') {
                                        child.classList.add('ps-4', 'mb-0');
                                        child.querySelectorAll('li').forEach(li => {
                                            li.classList.add('mb-2');
                                        });
                                        contentHtml = child.outerHTML;
                                    } else {
                                        contentHtml = child.outerHTML;
                                    }
                                    
                                    if (currentLevel2Title !== '') {
                                        currentLevel2Body += contentHtml;
                                    } else {
                                        currentLevel1Body += contentHtml;
                                    }
                                }
                            });
                            
                            flushLevel1();
                            accordionHtml += `</div>
                            
                            <style>
                                .accordion-button {
                                    transition: all 0.3s ease !important;
                                }
                                .accordion-button:not(.collapsed) {
                                    background-color: #0F766E !important;
                                    color: #FFFFFF !important;
                                }
                                .accordion-button:not(.collapsed) i {
                                    color: #FFFFFF !important;
                                }
                                .accordion-button:not(.collapsed)::after {
                                    filter: brightness(0) invert(1) !important;
                                }
                            </style>
                            `;
                            contentBody.innerHTML = accordionHtml;
                        }

                        // ============================================================
                        // 4. SECTION DEMOGRAFI (REFACTORED)
                        // Semua data diambil murni dari teks $kk['isi'] (contentBody).
                        // Tidak ada angka/lokasi yang di-hardcode di sini.
                        // Jika parser tidak mengenali sebuah data, card terkait
                        // disembunyikan (bukan ditampilkan kosong / "-").
                        // Jika TIDAK ADA satupun data yang berhasil dikenali,
                        // konten asli dari database dibiarkan tampil apa adanya.
                        // ============================================================
                        if (title.toLowerCase().includes('demografi')) {
                            const originalHTML = contentBody.innerHTML;

                            try {
                                // --- 1. Ambil baris teks polos dari elemen blok (p, li) ---
                                let blockEls = Array.from(contentBody.querySelectorAll('p, li'));
                                // fallback kalau kontennya tidak pakai <p>/<li> sama sekali
                                if (blockEls.length === 0) {
                                    blockEls = Array.from(contentBody.children);
                                }

                                const lines = blockEls
                                    .map(el => el.textContent.replace(/\u00a0/g, ' ').trim())
                                    .filter(t => t.length > 0);

                                // --- 2. Helper ambil nilai dari sebuah baris ---
                                const extractValue = (line) => {
                                    const idx = line.indexOf(':');
                                    if (idx !== -1) {
                                        const v = line.substring(idx + 1).trim();
                                        if (v) return v;
                                    }
                                    const m = line.match(/[\d.,]+\s*(Ha|Km|km|meter|Meter|mdpl|mm|°C|C)?/i);
                                    return m ? m[0].trim() : null;
                                };

                                // --- 3. Parsing tiap baris ke struktur data ---
                                const data = {
                                    luas: null, ketinggian: null, hujan: null, suhu: null,
                                    lahan: {},
                                    batas: { utara: null, timur: null, selatan: null, barat: null },
                                    orbitasi: { kecamatan: null, kabupaten: null, provinsi: null, negara: null }
                                };
                                const usedIdx = new Set();

                                lines.forEach((line, i) => {
                                    const low = line.toLowerCase();

                                    if (/luas\s*desa/.test(low)) {
                                        const v = extractValue(line); if (v) { data.luas = v; usedIdx.add(i); }
                                    } else if (/ketinggian/.test(low) || /permukaan\s*laut/.test(low) || /mdpl/.test(low)) {
                                        const v = extractValue(line); if (v) { data.ketinggian = v; usedIdx.add(i); }
                                    } else if (/curah\s*hujan/.test(low)) {
                                        const v = extractValue(line); if (v) { data.hujan = v; usedIdx.add(i); }
                                    } else if (/suhu\s*udara/.test(low)) {
                                        const v = extractValue(line); if (v) { data.suhu = v; usedIdx.add(i); }
                                    } else if (/tanah\s*bengkok/.test(low)) {
                                        const v = extractValue(line); if (v) { data.lahan['Tanah Bengkok Desa'] = v; usedIdx.add(i); }
                                    } else if (/perkarangan|pekarangan/.test(low)) {
                                        const v = extractValue(line); if (v) { data.lahan['Perkarangan'] = v; usedIdx.add(i); }
                                    } else if (/tanah\s*kas/.test(low)) {
                                        const v = extractValue(line); if (v) { data.lahan['Tanah Kas Desa'] = v; usedIdx.add(i); }
                                    } else if (/sawah\s*tadah/.test(low)) {
                                        const v = extractValue(line); if (v) { data.lahan['Sawah Tadah Hujan'] = v; usedIdx.add(i); }
                                    } else if (/sawah\s*irigasi/.test(low)) {
                                        const v = extractValue(line); if (v) { data.lahan['Sawah Irigasi'] = v; usedIdx.add(i); }
                                    } else if (/\btegal\b/.test(low) && low.includes(':')) {
                                        const v = extractValue(line); if (v) { data.lahan['Tegal'] = v; usedIdx.add(i); }
                                    } else if (/lain-?lain/.test(low)) {
                                        const v = extractValue(line); if (v) { data.lahan['Lain-lain'] = v; usedIdx.add(i); }
                                    } else if (/sebelah\s*utara/.test(low)) {
                                        const v = extractValue(line); if (v) { data.batas.utara = v; usedIdx.add(i); }
                                    } else if (/sebelah\s*timur/.test(low)) {
                                        const v = extractValue(line); if (v) { data.batas.timur = v; usedIdx.add(i); }
                                    } else if (/sebelah\s*selatan/.test(low)) {
                                        const v = extractValue(line); if (v) { data.batas.selatan = v; usedIdx.add(i); }
                                    } else if (/sebelah\s*barat/.test(low)) {
                                        const v = extractValue(line); if (v) { data.batas.barat = v; usedIdx.add(i); }
                                    } else if (/kecamatan/.test(low) && low.includes(':')) {
                                        const v = extractValue(line); if (v) { data.orbitasi.kecamatan = v; usedIdx.add(i); }
                                    } else if (/kabupaten/.test(low) && low.includes(':')) {
                                        const v = extractValue(line); if (v) { data.orbitasi.kabupaten = v; usedIdx.add(i); }
                                    } else if (/(jawa\s*tengah|provinsi|propinsi)/.test(low) && low.includes(':')) {
                                        const v = extractValue(line); if (v) { data.orbitasi.provinsi = v; usedIdx.add(i); }
                                    } else if (/ibu\s*kota\s*negara/.test(low) && low.includes(':')) {
                                        const v = extractValue(line); if (v) { data.orbitasi.negara = v; usedIdx.add(i); }
                                    }
                                });

                                const leftoverLines = lines.filter((l, i) => !usedIdx.has(i));

                                const hasAnyData = data.luas || data.ketinggian || data.hujan || data.suhu ||
                                    Object.keys(data.lahan).length > 0 ||
                                    data.batas.utara || data.batas.timur || data.batas.selatan || data.batas.barat ||
                                    data.orbitasi.kecamatan || data.orbitasi.kabupaten || data.orbitasi.provinsi || data.orbitasi.negara;

                                // Kalau parser sama sekali tidak mengenali apapun,
                                // JANGAN sentuh tampilan asli — biarkan isi dari database tampil normal.
                                if (!hasAnyData) {
                                    throw new Error('Tidak ada data terstruktur yang dikenali, gunakan tampilan asli.');
                                }

                                let html = '<div class="demografi-wrapper">';

                                // ---------- SECTION 1: RINGKASAN DEMOGRAFI ----------
                                if (data.luas || data.ketinggian || data.hujan || data.suhu) {
                                    const statCard = (icon, label, val) => !val ? '' : `
                                        <div class="col-12 col-md-6 col-lg-3">
                                            <div class="card h-100 demografi-card shadow-sm text-center p-4" style="border-radius:12px; border:1px solid #E5E7EB; border-top:4px solid #0F766E;">
                                                <div class="mb-3">${icon}</div>
                                                <div class="text-uppercase small fw-bold mb-1" style="color:#14B8A6; letter-spacing:.5px;">${label}</div>
                                                <div class="fw-bold" style="color:#000000; font-size:1.15rem;">${val}</div>
                                            </div>
                                        </div>`;
                                    html += `
                                    <h5 class="fw-bold mb-4 pb-2 border-bottom" style="color:#0F766E;">Ringkasan Demografi</h5>
                                    <div class="row g-4 mb-5">
                                        ${statCard('<i class="bi bi-pin-map-fill fs-2" style="color:#14B8A6;"></i>', 'Luas Desa', data.luas)}
                                        ${statCard('<i class="bi bi-arrows-vertical fs-2" style="color:#14B8A6;"></i>', 'Ketinggian', data.ketinggian)}
                                        ${statCard('<i class="bi bi-cloud-rain-fill fs-2" style="color:#14B8A6;"></i>', 'Curah Hujan', data.hujan)}
                                        ${statCard('<i class="bi bi-thermometer-half fs-2" style="color:#14B8A6;"></i>', 'Suhu Udara', data.suhu)}
                                    </div>`;
                                }

                                // ---------- SECTION 2: PENGGUNAAN LAHAN ----------
                                const lahanIcons = {
                                    'Tanah Bengkok Desa': 'bi-tree-fill',
                                    'Perkarangan': 'bi-house-fill',
                                    'Tanah Kas Desa': 'bi-bank2',
                                    'Sawah Tadah Hujan': 'bi-cloud-drizzle-fill',
                                    'Sawah Irigasi': 'bi-water',
                                    'Tegal': 'bi-flower1',
                                    'Lain-lain': 'bi-grid-fill'
                                };
                                if (Object.keys(data.lahan).length > 0) {
                                    html += `
                                    <h5 class="fw-bold mb-4 pb-2 border-bottom" style="color:#0F766E;">Penggunaan Lahan</h5>
                                    <div class="row g-4 mb-5">`;
                                    for (const [label, val] of Object.entries(data.lahan)) {
                                        if (!val) continue;
                                        const icon = lahanIcons[label] || 'bi-square-fill';
                                        html += `
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="card h-100 demografi-card shadow-sm p-4" style="border-radius:12px; border:1px solid #E5E7EB;">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi ${icon} fs-2 me-3" style="color:#14B8A6;"></i>
                                                    <div>
                                                        <div class="small fw-bold text-uppercase" style="color:#0F766E;">${label}</div>
                                                        <div class="fw-bold" style="color:#000000; font-size:1.1rem;">${val}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>`;
                                    }
                                    html += `</div>`;
                                }

                                // ---------- SECTION 3: BATAS WILAYAH (KOMPAS) ----------
                                const b = data.batas;
                                if (b.utara || b.timur || b.selatan || b.barat) {
                                    const dirCard = (icon, label, val) => !val ? '' : `
                                        <div class="card demografi-card shadow-sm text-center p-3" style="min-width:180px; border-radius:12px; border:2px solid #0F766E;">
                                            <i class="bi ${icon} fs-3 mb-2" style="color:#14B8A6;"></i>
                                            <div class="small fw-bold text-uppercase" style="color:#0F766E;">${label}</div>
                                            <div class="fw-semibold" style="color:#000000;">${val}</div>
                                        </div>`;
                                    html += `
                                    <h5 class="fw-bold mb-4 pb-2 border-bottom" style="color:#0F766E;">Batas Wilayah</h5>
                                    <div class="d-flex flex-column align-items-center mb-5" style="gap:1.25rem;">
                                        ${dirCard('bi-arrow-up-circle-fill', 'Utara', b.utara)}
                                        <div class="d-flex flex-column flex-md-row align-items-center justify-content-center" style="gap:1.25rem;">
                                            ${dirCard('bi-arrow-left-circle-fill', 'Barat', b.barat)}
                                            <div class="d-flex align-items-center justify-content-center rounded-circle" style="width:64px; height:64px; border:2px dashed #E5E7EB;">
                                                <i class="bi bi-compass" style="color:#0F766E; font-size:1.8rem;"></i>
                                            </div>
                                            ${dirCard('bi-arrow-right-circle-fill', 'Timur', b.timur)}
                                        </div>
                                        ${dirCard('bi-arrow-down-circle-fill', 'Selatan', b.selatan)}
                                    </div>`;
                                }

                                // ---------- SECTION 4: KONDISI GEOGRAFIS ----------
                                if (data.ketinggian || data.hujan || data.suhu) {
                                    const geoRow = (icon, label, val) => !val ? '' : `
                                        <div class="d-flex align-items-center py-3 ${label !== 'Suhu Udara' ? 'border-bottom' : ''}" style="border-color:#E5E7EB !important;">
                                            <span class="fs-3 me-3">${icon}</span>
                                            <div class="flex-grow-1 small fw-bold text-uppercase" style="color:#0F766E;">${label}</div>
                                            <div class="fw-bold" style="color:#000000;">${val}</div>
                                        </div>`;
                                    html += `
                                    <h5 class="fw-bold mb-4 pb-2 border-bottom" style="color:#0F766E;">Kondisi Geografis</h5>
                                    <div class="card demografi-card shadow-sm p-4 mb-5" style="border-radius:12px; border:1px solid #E5E7EB;">
                                        ${geoRow('⛰️', 'Ketinggian', data.ketinggian)}
                                        ${geoRow('🌧️', 'Curah Hujan', data.hujan)}
                                        ${geoRow('🌡️', 'Suhu Udara', data.suhu)}
                                    </div>`;
                                }

                                // ---------- SECTION 5: ORBITASI (TIMELINE JARAK) ----------
                                const o = data.orbitasi;
                                if (o.kecamatan || o.kabupaten || o.provinsi || o.negara) {
                                    const items = [
                                        ['bi-signpost-fill', 'Kecamatan', o.kecamatan],
                                        ['bi-building', 'Kabupaten', o.kabupaten],
                                        ['bi-buildings-fill', 'Jawa Tengah', o.provinsi],
                                        ['bi-flag-fill', 'Ibu Kota Negara', o.negara]
                                    ].filter(it => it[2]);

                                    html += `
                                    <h5 class="fw-bold mb-4 pb-2 border-bottom" style="color:#0F766E;">Orbitasi (Jarak Pusat Pemerintahan)</h5>
                                    <div class="position-relative mb-4" style="padding-left:2rem;">
                                        <div class="position-absolute" style="left:11px; top:8px; bottom:8px; width:2px; background:#E5E7EB;"></div>`;
                                    items.forEach(([icon, label, val]) => {
                                        html += `
                                        <div class="position-relative mb-4">
                                            <div class="position-absolute rounded-circle d-flex align-items-center justify-content-center" style="left:-2rem; width:24px; height:24px; background:#0F766E;">
                                                <i class="bi ${icon}" style="color:#FFFFFF; font-size:0.7rem;"></i>
                                            </div>
                                            <div class="card demografi-card shadow-sm p-3 ms-2" style="border-radius:12px; border:1px solid #E5E7EB;">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="fw-bold" style="color:#0F766E;">${label}</span>
                                                    <span class="fw-bold" style="color:#000000;">${val}</span>
                                                </div>
                                            </div>
                                        </div>`;
                                    });
                                    html += `</div>`;
                                }

                                html += '</div>';
                                contentBody.innerHTML = html;

                            } catch (e) {
                                // Parser gagal / tidak ada data terstruktur -> tampilkan isi asli dari database.
                                // TIDAK menampilkan "-", TIDAK error ke user, TIDAK ada card kosong.
                                contentBody.innerHTML = originalHTML;
                                console.warn('Demografi: fallback ke konten asli.', e);
                            }
                        }
                        // ============================================================
                        // END SECTION DEMOGRAFI
                        // ============================================================

                        // 5. SECTION PETA DESA
                        if (title.toLowerCase().includes('peta')) {
                            contentBody.innerHTML = `
                                <div class="bg-white rounded-4 p-2 shadow-sm mb-4">
                                    <iframe class="w-100 rounded-4" style="height: 450px;" 
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126588.65178652438!2d110.93297055!3d-7.3238612!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a0301a2f644b1%3A0xcb5dbfb2fc0b4e0!2sBentak%2C%20Sragen%20Regency%2C%20Central%20Java!5e0!3m2!1sen!2sid!4v1689999999999!5m2!1sen!2sid" 
                                        frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                                </div>
                            `;
                        }

                        // 6. SECTION LEMBAGA DESA
                        if (title.toLowerCase().includes('lembaga')) {
                            // Format all tables in the section
                            contentBody.querySelectorAll('table').forEach(table => {
                                table.classList.add('table', 'table-bordered', 'align-middle', 'mb-0');
                                table.style.borderColor = '#E5E7EB';
                                
                                // Bersihkan tag bold yang berlebihan dari CMS di dalam isi tabel
                                table.querySelectorAll('tbody strong, tbody b').forEach(b => {
                                    const text = document.createTextNode(b.textContent);
                                    b.parentNode.replaceChild(text, b);
                                });
                                
                                table.querySelectorAll('th, td').forEach(td => {
                                    td.style.color = '#000000';
                                    td.style.padding = '12px 15px';
                                });
                                
                                // Format header tabel (warna biru sesuai screenshot/aslinya)
                                const styleHeader = (th) => {
                                    th.style.backgroundColor = '#9CC6EA'; // Biru solid sesuai gambar baru
                                    th.style.color = '#000000';
                                    th.classList.add('fw-bold', 'text-uppercase');
                                };
                                
                                // Apply to thead if exists
                                table.querySelectorAll('thead th, thead td').forEach(styleHeader);
                                
                                // Fallback jika CMS tidak menggunakan <thead> melainkan baris pertama <tbody>
                                if (!table.querySelector('thead')) {
                                    const firstRow = table.querySelector('tbody tr');
                                    if (firstRow) {
                                        firstRow.querySelectorAll('td, th').forEach(styleHeader);
                                    }
                                }
                                
                                table.querySelectorAll('tbody tr').forEach((tr, index) => {
                                    // Skip baris pertama jika itu adalah header tiruan
                                    if (!table.querySelector('thead') && index === 0) return;
                                    
                                    const tds = tr.querySelectorAll('td');
                                    if(tds.length > 0) {
                                        tds[0].classList.add('text-center'); // Kolom 'NO'
                                        for(let i=1; i<tds.length; i++) {
                                            tds[i].classList.add('text-start');
                                        }
                                    }
                                });
                                
                                // Bungkus tabel dengan div responsive yang memiliki shadow dan border radius
                                const wrapper = document.createElement('div');
                                wrapper.className = 'table-responsive shadow-sm rounded-3 border mb-5 mt-3';
                                wrapper.style.borderColor = '#E5E7EB';
                                table.parentNode.insertBefore(wrapper, table);
                                wrapper.appendChild(table);
                            });
                            
                            // Format judul-judul di atas tabel (misal: "1. Badan Permusyawaratan Desa (BPD)")
                            const walker = document.createTreeWalker(contentBody, NodeFilter.SHOW_TEXT, null, false);
                            let node;
                            const textNodes = [];
                            while (node = walker.nextNode()) {
                                textNodes.push(node);
                            }
                            textNodes.forEach(n => {
                                const text = n.nodeValue.trim();
                                // Hanya tebalkan jika panjang teks kurang dari 80 karakter (artinya ini judul, bukan deskripsi panjang)
                                if (text.length < 80 && (/^\d+\.\s+[A-Za-z]/.test(text) || text.includes('Badan Permusyawaratan Desa') || text.includes('Rukun Tetangga'))) {
                                    const parent = n.parentNode;
                                    // Pastikan elemen induknya ditebalkan dan diberi margin
                                    if (parent && parent.tagName !== 'SCRIPT' && parent.tagName !== 'STYLE') {
                                        parent.classList.add('fw-bold', 'text-dark', 'mb-3', 'mt-4');
                                        if (parent.tagName === 'P' || parent.tagName === 'SPAN' || parent.tagName === 'DIV') {
                                            parent.style.fontSize = '1.15rem';
                                        }
                                    }
                                }
                            });
                        }

                        // 7. SECTION INVENTARIS DESA
                        if (title.toLowerCase().includes('inventaris') || title.toLowerCase().includes('investaris')) {
                            // Format all tables in the section
                            contentBody.querySelectorAll('table').forEach(table => {
                                table.classList.add('table', 'table-bordered', 'align-middle', 'mb-0');
                                table.style.borderColor = '#E5E7EB';
                                
                                // Bersihkan tag bold yang berlebihan dari CMS di dalam isi tabel
                                table.querySelectorAll('tbody strong, tbody b').forEach(b => {
                                    const text = document.createTextNode(b.textContent);
                                    b.parentNode.replaceChild(text, b);
                                });
                                
                                table.querySelectorAll('th, td').forEach(td => {
                                    td.style.color = '#000000';
                                    td.style.padding = '12px 15px';
                                });
                                
                                // Format header tabel (warna biru solid sesuai gambar baru)
                                const styleHeader = (th) => {
                                    th.style.backgroundColor = '#9CC6EA';
                                    th.style.color = '#000000';
                                    th.classList.add('fw-bold', 'text-uppercase');
                                };
                                
                                // Apply to thead if exists
                                table.querySelectorAll('thead th, thead td').forEach(styleHeader);
                                
                                // Fallback jika CMS tidak menggunakan <thead> melainkan <tbody>
                                if (!table.querySelector('thead')) {
                                    const rows = table.querySelectorAll('tbody tr');
                                    if (rows.length > 0) {
                                        rows[0].querySelectorAll('td, th').forEach(styleHeader);
                                        // Cek apakah baris pertama memiliki colspan (menandakan ada sub-header di baris 2)
                                        const hasColspan = Array.from(rows[0].querySelectorAll('td, th')).some(cell => parseInt(cell.getAttribute('colspan') || '1') > 1);
                                        if (hasColspan && rows.length > 1) {
                                            rows[1].querySelectorAll('td, th').forEach(styleHeader);
                                        }
                                    }
                                }
                                
                                table.querySelectorAll('tbody tr').forEach((tr, index) => {
                                    // Skip baris yang sudah dijadikan header tiruan
                                    const isHeaderRow = !table.querySelector('thead') && (index === 0 || (index === 1 && tr.querySelectorAll('td, th')[0].style.backgroundColor === 'rgb(156, 198, 234)' || tr.querySelectorAll('td, th')[0].style.backgroundColor === '#9CC6EA' || Array.from(table.querySelectorAll('tbody tr')[0].querySelectorAll('td, th')).some(cell => parseInt(cell.getAttribute('colspan') || '1') > 1)));
                                    
                                    if (isHeaderRow) return;
                                    
                                    const tds = tr.querySelectorAll('td');
                                    if(tds.length > 0) {
                                        tds[0].classList.add('text-center'); // Kolom 'NO'
                                        for(let i=1; i<tds.length; i++) {
                                            // Jika isinya angka (seperti jumlah/tahun), buat rata kanan
                                            if(!isNaN(tds[i].textContent.trim().replace(/,/g, '')) && tds[i].textContent.trim() !== '') {
                                                tds[i].classList.add('text-end');
                                            } else {
                                                tds[i].classList.add('text-start');
                                            }
                                        }
                                    }
                                });
                                
                                // Bungkus tabel dengan div responsive yang memiliki shadow dan border radius
                                const wrapper = document.createElement('div');
                                wrapper.className = 'table-responsive shadow-sm rounded-3 border mb-5 mt-3';
                                wrapper.style.borderColor = '#E5E7EB';
                                table.parentNode.insertBefore(wrapper, table);
                                wrapper.appendChild(table);
                            });
                            
                            // Format judul-judul di atas tabel (misal: "1. Tanah Milik Desa")
                            const walker = document.createTreeWalker(contentBody, NodeFilter.SHOW_TEXT, null, false);
                            let node;
                            const textNodes = [];
                            while (node = walker.nextNode()) {
                                textNodes.push(node);
                            }
                            textNodes.forEach(n => {
                                const text = n.nodeValue.trim();
                                const lowerText = text.toLowerCase();
                                // Tebalkan judul, tapi hindari kalimat deskripsi seperti "Berikut rincian..."
                                if (text.length < 80 && (/^\d+\.\s+[A-Za-z]/.test(text) || text.includes('Tanah Milik Desa')) && !lowerText.includes('berikut rincian')) {
                                    const parent = n.parentNode;
                                    if (parent && parent.tagName !== 'SCRIPT' && parent.tagName !== 'STYLE') {
                                        parent.classList.add('fw-bold', 'text-dark', 'mb-3', 'mt-4');
                                        if (parent.tagName === 'P' || parent.tagName === 'SPAN' || parent.tagName === 'DIV') {
                                            parent.style.fontSize = '1.15rem';
                                        }
                                    }
                                }
                            });
                        }
                    });
                    </script>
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
                        <a href="#" class="btn btn-outline-primary btn-sm">Informasi</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Layanan Publik</a>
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
.hover-primary:hover {
    color: var(--bs-primary) !important;
}
.content-body img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 15px 0;
}
</style>

<?php include "bawah.php"; ?>