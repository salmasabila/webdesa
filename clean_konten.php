<?php
$content = file_get_contents('konten.php');
$lines = explode("\n", $content);
$top = [];
$bottom = [];
$in_bottom = false;

for ($i = 0; $i < count($lines); $i++) {
    if (strpos($lines[$i], '<!-- Detail End -->') !== false) {
        $in_bottom = true;
        // Also capture the closing div of Detail Start
        $top[] = '                </div>';
        $bottom[] = $lines[$i];
        continue;
    }
    
    if (!$in_bottom) {
        if ($i < 54) { // Only take up to line 54
            $top[] = $lines[$i];
        }
    } else {
        $bottom[] = $lines[$i];
    }
}

$new_script = <<<'EOD'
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
                                if (p.textContent.includes('Terwujudnya') || p.textContent.includes('Visi :')) {
                                    visiText = p.textContent.replace('Visi :', '').trim();
                                }
                            });
                            contentBody.querySelectorAll('ol, ul').forEach(list => {
                                list.querySelectorAll('li').forEach(li => {
                                    misiItems.push(li.textContent.trim());
                                });
                            });
                            
                            let html = `
                            <div class="row g-5 mt-2">
                                <div class="col-lg-12 text-center mb-4">
                                    <div class="bg-white rounded-4 shadow p-5 d-inline-block mx-auto" style="max-width: 800px; transform: translateY(0); transition: 0.3s;">
                                        <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-4 shadow" style="width: 80px; height: 80px;">
                                            <i class="bi bi-eye-fill fs-1"></i>
                                        </div>
                                        <h3 class="fw-bold mb-3" style="color: #000000;">Visi</h3>
                                        <p class="fs-5 fst-italic" style="color: #000000 !important;">"${visiText}"</p>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="row g-4 justify-content-center">
                            `;
                            misiItems.forEach((misi, i) => {
                                html += `
                                        <div class="col-md-6 col-lg-4 wow slideInUp">
                                            <div class="card card-modern h-100 p-4 border-0 text-center shadow-sm rounded-4">
                                                <div class="text-primary mb-3"><i class="bi bi-${i+1}-circle-fill fs-2"></i></div>
                                                <p class="mb-0 fw-semi-bold" style="color: #000000;">${misi}</p>
                                            </div>
                                        </div>
                                `;
                            });
                            html += `</div></div></div>`;
                            contentBody.innerHTML = html;
                        }

                        // 2. SECTION STRATEGI DAN KEBIJAKAN
                        if (title.toLowerCase().includes('strategi')) {
                            let mainCounter = 1;
                            contentBody.querySelectorAll(':scope > ol').forEach(ol => {
                                ol.classList.add('lh-lg');
                                ol.style.marginBottom = '2rem';
                                const lis = ol.querySelectorAll(':scope > li');
                                
                                if (lis.length === 1 && lis[0].textContent.trim().length > 0) {
                                    if (lis[0].querySelector('strong, b')) {
                                        ol.style.listStyleType = 'none';
                                        ol.style.paddingLeft = '0';
                                        lis[0].innerHTML = '<div class="d-flex align-items-start border-bottom pb-3 mb-3"><strong class="me-3 fs-5" style="color:#000000;">' + mainCounter + '.</strong><div style="color:#000000;">' + lis[0].innerHTML + '</div></div>';
                                        mainCounter++;
                                    }
                                } else {
                                    ol.classList.add('ps-4');
                                    lis.forEach(li => {
                                        li.style.marginBottom = '0.75rem';
                                        li.style.color = '#000000';
                                    });
                                }
                            });
                        }

                        // 3. SECTION TUGAS POKOK DAN FUNGSI PERANGKAT DESA
                        if (title.toLowerCase().includes('tugas') && title.toLowerCase().includes('fungsi')) {
                            let accordionHtml = '<div class="accordion shadow-sm mt-4 rounded-3" id="accordionLevel1">';
                            let level1Count = 0;
                            let level2Count = 0;
                            
                            let currentLevel1Title = '';
                            let currentLevel1Body = '';
                            let currentLevel2Title = '';
                            let currentLevel2Body = '';
                            
                            const flushLevel2 = () => {
                                if (currentLevel2Title !== '') {
                                    currentLevel1Body += `
                                    <div class="accordion-item border mb-2 rounded overflow-hidden">
                                        <h2 class="accordion-header" id="headingL2_${level2Count}">
                                            <button class="accordion-button collapsed bg-white fw-bold py-3" style="color: #000000; box-shadow: none;" type="button" data-bs-toggle="collapse" data-bs-target="#collapseL2_${level2Count}">
                                                ${currentLevel2Title}
                                            </button>
                                        </h2>
                                        <div id="collapseL2_${level2Count}" class="accordion-collapse collapse" data-bs-parent="#accordionL2_${level1Count}">
                                            <div class="accordion-body bg-light text-start p-4" style="color: #000000;">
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
                                        currentLevel1Body = `<div class="accordion ms-4" id="accordionL2_${level1Count}">${currentLevel1Body}</div>`;
                                    } else {
                                        currentLevel1Body = `<div class="ms-4 p-2">${currentLevel1Body}</div>`;
                                    }
                                    accordionHtml += `
                                    <div class="accordion-item border mb-3 rounded overflow-hidden shadow-sm">
                                        <h2 class="accordion-header" id="headingL1_${level1Count}">
                                            <button class="accordion-button collapsed bg-light fw-bold fs-5 py-3" style="color: #000000; box-shadow: none;" type="button" data-bs-toggle="collapse" data-bs-target="#collapseL1_${level1Count}">
                                                ${currentLevel1Title}
                                            </button>
                                        </h2>
                                        <div id="collapseL1_${level1Count}" class="accordion-collapse collapse" data-bs-parent="#accordionLevel1">
                                            <div class="accordion-body bg-white p-4" style="color: #000000;">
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
                                
                                if (child.tagName === 'H3' || (child.tagName === 'P' && child.querySelector('strong') && !text.toLowerCase().includes('kedudukan') && !text.toLowerCase().includes('wewenang') && !text.toLowerCase().includes('fungsi') && !text.toLowerCase().includes('tugas'))) {
                                    flushLevel1();
                                    currentLevel1Title = text;
                                } else if (child.tagName === 'P' && child.querySelector('strong') && (text.toLowerCase().includes('kedudukan') || text.toLowerCase().includes('wewenang') || text.toLowerCase().includes('fungsi') || text.toLowerCase().includes('tugas'))) {
                                    if (currentLevel1Title === '') { currentLevel1Title = 'UMUM'; } 
                                    flushLevel2();
                                    currentLevel2Title = text;
                                } else if (child.tagName === 'OL' || child.tagName === 'UL') {
                                    child.classList.add('ps-4', 'mb-0', 'lh-lg');
                                    child.querySelectorAll('li').forEach(li => {
                                        li.classList.add('mb-2');
                                        li.style.color = '#000000';
                                    });
                                    if (currentLevel2Title !== '') {
                                        currentLevel2Body += child.outerHTML;
                                    } else {
                                        currentLevel1Body += child.outerHTML;
                                    }
                                } else {
                                    child.style.color = '#000000';
                                    if (currentLevel2Title !== '') {
                                        currentLevel2Body += child.outerHTML;
                                    } else {
                                        currentLevel1Body += child.outerHTML;
                                    }
                                }
                            });
                            
                            flushLevel1();
                            accordionHtml += '</div>';
                            
                            if (level1Count > 0) {
                                contentBody.innerHTML = accordionHtml;
                            }
                        }

                        // 4. SECTION DEMOGRAFI
                        if (title.toLowerCase().includes('demografi')) {
                            const table = contentBody.querySelector('.table-responsive') || contentBody.querySelector('table');
                            if (table) {
                                const realTable = table.tagName === 'TABLE' ? table : table.querySelector('table');
                                const labels = [];
                                const data = [];
                                realTable.querySelectorAll('tr').forEach((tr, index) => {
                                    if (index > 0) {
                                        const tds = tr.querySelectorAll('td, th');
                                        if (tds.length >= 2) {
                                            labels.push(tds[0].textContent.trim());
                                            data.push(parseInt(tds[1].textContent.trim().replace(/\D/g, '')) || 0);
                                        }
                                    }
                                });

                                if (labels.length > 0 && data.length > 0) {
                                    const tableContainer = table.closest('.table-responsive') || table;
                                    tableContainer.style.display = 'none';
                                    
                                    let html = '<div class="row g-4 mb-5 text-center mt-3">';
                                    labels.forEach((label, i) => {
                                        html += `
                                            <div class="col-md-4 col-sm-6 wow slideInUp" data-wow-delay="0.${(i%5)+1}s">
                                                <div class="bg-white rounded-4 p-4 h-100 shadow-sm border border-light">
                                                    <i class="bi bi-people-fill text-primary fs-1 mb-3"></i>
                                                    <h2 class="fw-bold text-dark counter-up" data-count="${data[i]}">0</h2>
                                                    <p class="mb-0 text-muted fw-semi-bold">${label}</p>
                                                </div>
                                            </div>
                                        `;
                                    });
                                    html += '</div>';
                                    
                                    html += '<div class="bg-white p-4 rounded-4 shadow-sm border"><canvas id="demografiChart" height="100"></canvas></div>';
                                    
                                    tableContainer.insertAdjacentHTML('beforebegin', html);

                                    const observer = new IntersectionObserver((entries, observer) => {
                                        entries.forEach(entry => {
                                            if(entry.isIntersecting) {
                                                const counter = entry.target;
                                                const target = +counter.getAttribute('data-count');
                                                const speed = 200;
                                                const inc = target / speed;
                                                let count = 0;
                                                const updateCount = () => {
                                                    count += inc;
                                                    if (count < target) {
                                                        counter.innerText = Math.ceil(count);
                                                        setTimeout(updateCount, 15);
                                                    } else {
                                                        counter.innerText = target;
                                                    }
                                                };
                                                updateCount();
                                                observer.unobserve(counter);
                                            }
                                        });
                                    });
                                    
                                    document.querySelectorAll('.counter-up').forEach(c => observer.observe(c));

                                    const ctx = document.getElementById('demografiChart');
                                    new Chart(ctx, {
                                        type: 'bar',
                                        data: {
                                            labels: labels,
                                            datasets: [{
                                                label: 'Jumlah Penduduk',
                                                data: data,
                                                backgroundColor: 'rgba(15, 118, 110, 0.7)',
                                                borderColor: 'rgba(15, 118, 110, 1)',
                                                borderWidth: 1,
                                                borderRadius: 4
                                            }]
                                        },
                                        options: {
                                            responsive: true,
                                            plugins: { legend: { display: false } },
                                            scales: {
                                                y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                                                x: { grid: { display: false } }
                                            }
                                        }
                                    });
                                }
                            }
                        }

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
                            const table = contentBody.querySelector('table');
                            if (table) {
                                table.classList.add('table', 'table-bordered', 'mb-4', 'align-middle');
                                
                                table.querySelectorAll('tbody strong, tbody b').forEach(b => {
                                    const text = document.createTextNode(b.textContent);
                                    b.parentNode.replaceChild(text, b);
                                });
                                
                                table.querySelectorAll('th, td').forEach(td => {
                                    td.style.color = '#000000';
                                    td.style.padding = '12px 15px';
                                });
                                
                                table.querySelectorAll('thead th').forEach(th => {
                                    th.classList.add('bg-primary', 'text-white', 'text-center', 'fw-bold');
                                    th.style.color = '#ffffff'; 
                                });
                                
                                table.querySelectorAll('tbody tr').forEach(tr => {
                                    const tds = tr.querySelectorAll('td');
                                    if(tds.length > 0) {
                                        tds[0].classList.add('text-center'); 
                                        for(let i=1; i<tds.length; i++) {
                                            tds[i].classList.add('text-start');
                                        }
                                    }
                                });
                                
                                const walker = document.createTreeWalker(table.querySelector('tbody'), NodeFilter.SHOW_TEXT, null, false);
                                let node;
                                const nodesToReplace = [];
                                while (node = walker.nextNode()) {
                                    if (/\b(Badan Permusyawaratan Desa \(BPD\)|Badan Permusyawaratan Desa|BPD|Rukun Tetangga \(RT\)|Rukun Tetangga|RT)\b/g.test(node.nodeValue)) {
                                        nodesToReplace.push(node);
                                    }
                                }
                                nodesToReplace.forEach(n => {
                                    const span = document.createElement('span');
                                    span.innerHTML = n.nodeValue.replace(/\b(Badan Permusyawaratan Desa \(BPD\)|Badan Permusyawaratan Desa|BPD|Rukun Tetangga \(RT\)|Rukun Tetangga|RT)\b/g, '<strong style="color: #000000;">$1</strong>');
                                    n.parentNode.replaceChild(span, n);
                                });
                                
                                const wrapper = document.createElement('div');
                                wrapper.className = 'table-responsive shadow-sm rounded-3 border';
                                table.parentNode.insertBefore(wrapper, table);
                                wrapper.appendChild(table);
                            }
                        }

                        // 7. SECTION INVENTARIS DESA
                        if (title.toLowerCase().includes('inventaris') || title.toLowerCase().includes('investaris')) {
                            const table = contentBody.querySelector('table');
                            if (table) {
                                table.classList.add('table', 'table-bordered', 'table-striped', 'mb-4', 'align-middle');
                                
                                table.querySelectorAll('tbody strong, tbody b').forEach(b => {
                                    const text = document.createTextNode(b.textContent);
                                    b.parentNode.replaceChild(text, b);
                                });
                                
                                table.querySelectorAll('th, td').forEach(td => {
                                    td.style.color = '#000000';
                                    td.style.padding = '12px 15px';
                                    td.style.verticalAlign = 'middle';
                                });
                                
                                table.querySelectorAll('thead th').forEach(th => {
                                    th.classList.add('bg-primary', 'text-white', 'text-center', 'fw-bold');
                                    th.style.color = '#ffffff';
                                });
                                
                                table.querySelectorAll('tbody tr').forEach(tr => {
                                    const tds = tr.querySelectorAll('td');
                                    if(tds.length > 0) {
                                        tds[0].classList.add('text-center'); 
                                        for(let i=1; i<tds.length; i++) {
                                            if(!isNaN(tds[i].textContent.trim().replace(/,/g, '')) && tds[i].textContent.trim() !== '') {
                                                tds[i].classList.add('text-end');
                                            } else {
                                                tds[i].classList.add('text-start');
                                            }
                                        }
                                    }
                                });
                                
                                const walker = document.createTreeWalker(table.querySelector('tbody'), NodeFilter.SHOW_TEXT, null, false);
                                let node;
                                const nodesToReplace = [];
                                while (node = walker.nextNode()) {
                                    if (node.nodeValue.includes('Tanah Milik Desa')) {
                                        nodesToReplace.push(node);
                                    }
                                }
                                nodesToReplace.forEach(n => {
                                    const span = document.createElement('span');
                                    span.innerHTML = n.nodeValue.replace(/(Tanah Milik Desa)/g, '<strong style="color: #000000;">$1</strong>');
                                    n.parentNode.replaceChild(span, n);
                                });

                                const wrapper = document.createElement('div');
                                wrapper.className = 'table-responsive shadow-sm rounded-3 border';
                                table.parentNode.insertBefore(wrapper, table);
                                wrapper.appendChild(table);
                            }
                        }
                    });
                    </script>
EOD;

$final = implode("\n", $top) . "\n" . $new_script . "\n" . implode("\n", $bottom);
file_put_contents('konten.php', $final);
echo "Cleaned konten.php successfully";
?>
