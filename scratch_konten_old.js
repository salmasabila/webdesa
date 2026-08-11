                    document.addEventListener('DOMContentLoaded', function() {
                        const title = "<?= addslashes($kk['judul'] ?? '') ?>";
                        const contentBody = document.querySelector('.content-body');
                        if (!contentBody) return;

                        // [BUG FIX & UI] Normalize Numbering and Colors
                        if (title.includes('Strategi') || title.includes('Kebijakan') || title.includes('Lembaga') || title.toLowerCase().includes('inventaris') || title.toLowerCase().includes('investaris')) {
                            contentBody.style.color = '#000';
                            contentBody.querySelectorAll('*').forEach(el => {
                                if (el.style) el.style.color = '#000';
                            });
                        }

                        if (title.includes('Strategi') || title.includes('Lembaga')) {
                            let mainCounter = 1;
                            contentBody.querySelectorAll(':scope > ol').forEach(ol => {
                                const lis = ol.querySelectorAll(':scope > li');
                                if (lis.length === 1 && lis[0].textContent.trim().length > 0) {
                                    if (lis[0].querySelector('strong, b') || title.includes('Lembaga')) {
                                        ol.style.listStyleType = 'none';
                                        ol.style.paddingLeft = '0';
                                        lis[0].innerHTML = '<strong>' + mainCounter + '.</strong> ' + lis[0].innerHTML;
                                        mainCounter++;
                                    }
                                }
                            });
                        }

                        // [UI] Lembaga Desa Bold BPD and RT
                        if (title.includes('Lembaga')) {
                            // Text nodes replace
                            const walker = document.createTreeWalker(contentBody, NodeFilter.SHOW_TEXT, null, false);
                            let node;
                            const nodesToReplace = [];
                            while (node = walker.nextNode()) {
                                if (node.parentNode && !['STRONG', 'B', 'SCRIPT', 'STYLE'].includes(node.parentNode.tagName)) {
                                    if (/\b(BPD|RT)\b/g.test(node.nodeValue)) {
                                        nodesToReplace.push(node);
                                    }
                                }
                            }
                            nodesToReplace.forEach(n => {
                                const span = document.createElement('span');
                                span.innerHTML = n.nodeValue.replace(/\b(BPD|RT)\b/g, '<strong>$1</strong>');
                                n.parentNode.replaceChild(span, n);
                            });
                        }

                        // [UI] Inventaris Desa
                        if (title.toLowerCase().includes('inventaris') || title.toLowerCase().includes('investaris')) {
                            contentBody.querySelectorAll('h1, h2, h3, h4, h5, h6, p').forEach(el => {
                                if(el.tagName === 'P' && el.querySelector('strong')) return;
                                if(el.tagName !== 'P') el.classList.add('fw-bold');
                            });
                        }

                        // [UI] Table Enhancements
                        contentBody.querySelectorAll('table').forEach(table => {
                            table.classList.add('table', 'table-bordered', 'table-hover', 'mt-4', 'mb-4', 'align-middle');
                            if (title.toLowerCase().includes('inventaris') || title.toLowerCase().includes('investaris')) {
                                table.classList.add('table-striped');
                                table.querySelectorAll('th, td').forEach(td => { td.style.color = '#000'; });
                                table.querySelectorAll('thead th').forEach(th => th.classList.add('bg-primary', 'text-white'));
                            }
                            table.style.width = '100%';
                            const wrapper = document.createElement('div');
                            wrapper.className = 'table-responsive shadow-sm rounded border';
                            table.parentNode.insertBefore(wrapper, table);
                            wrapper.appendChild(table);
                        });

                        // [UI] Visi Misi Enhancement
                        if (title.toLowerCase().includes('visi')) {
                            contentBody.querySelectorAll('p').forEach(p => {
                                if (p.textContent.includes('Terwujudnya') || p.textContent.includes('Visi :')) {
                                    p.className = 'bg-primary text-white p-4 rounded-3 shadow-sm fs-5 fw-semi-bold mb-4 text-center';
                                }
                            });
                            contentBody.querySelectorAll('ol, ul').forEach(list => {
                                list.className = 'row g-3 list-unstyled mb-4';
                                list.querySelectorAll(':scope > li').forEach(li => {
                                    li.className = 'col-md-6';
                                    li.innerHTML = '<div class="card-modern p-3 h-100 d-flex align-items-center shadow-sm border bg-white" style="border-radius:10px;"><i class="bi bi-check-circle-fill text-primary me-3 fs-4"></i><span class="fw-medium text-dark">' + li.innerHTML + '</span></div>';
                                });
                            });
                        }

                        // [UI] Tugas Pokok dan Fungsi Dropdown
                        if (title.toLowerCase().includes('tugas') && title.toLowerCase().includes('fungsi')) {
                            let accordionHtml = '<div class="accordion shadow-sm mt-4" id="tupoksiAccordion">';
                            let currentSection = '';
                            let currentContent = '';
                            let sectionCount = 0;
                            
                            Array.from(contentBody.children).forEach(child => {
                                if (child.tagName.match(/^H[2-6]$/) || (child.tagName === 'P' && child.querySelector('strong') && child.textContent.length < 100)) {
                                    if (currentSection !== '') {
                                        accordionHtml += `
                                        <div class="accordion-item border mb-3 rounded overflow-hidden">
                                            <h2 class="accordion-header" id="heading${sectionCount}">
                                                <button class="accordion-button collapsed bg-light fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${sectionCount}">
                                                    ${currentSection}
                                                </button>
                                            </h2>
                                            <div id="collapse${sectionCount}" class="accordion-collapse collapse" data-bs-parent="#tupoksiAccordion">
                                                <div class="accordion-body bg-white text-dark">
                                                    ${currentContent}
                                                </div>
                                            </div>
                                        </div>`;
                                    }
                                    currentSection = child.textContent;
                                    currentContent = '';
                                    sectionCount++;
                                } else {
                                    if (currentSection !== '') {
                                        currentContent += child.outerHTML;
                                    } else {
                                        child.classList.add('text-dark', 'mb-4');
                                    }
                                }
                            });
                            
                            if (currentSection !== '') {
                                accordionHtml += `
                                <div class="accordion-item border mb-3 rounded overflow-hidden">
                                    <h2 class="accordion-header" id="heading${sectionCount}">
                                        <button class="accordion-button collapsed bg-light fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${sectionCount}">
                                            ${currentSection}
                                        </button>
                                    </h2>
                                    <div id="collapse${sectionCount}" class="accordion-collapse collapse" data-bs-parent="#tupoksiAccordion">
                                        <div class="accordion-body bg-white text-dark">
                                            ${currentContent}
                                        </div>
                                    </div>
                                </div>`;
                            }
                            accordionHtml += '</div>';
                            
                            let firstHeading = Array.from(contentBody.children).find(c => c.tagName.match(/^H[2-6]$/) || (c.tagName === 'P' && c.querySelector('strong') && c.textContent.length < 100));
                            if (firstHeading) {
                                let node = firstHeading;
                                while(node.nextSibling) {
                                    node.nextSibling.remove();
                                }
                                firstHeading.outerHTML = accordionHtml;
                            }
                        }

                        // [UI] Peta Desa Enhancement
                        if (title.toLowerCase().includes('peta')) {
                            const img = contentBody.querySelector('img');
                            if (img) {
                                const iframe = document.createElement('iframe');
                                iframe.src = "https://www.google.com/maps?q=Desa+Bentak,+Sragen&output=embed";
                                iframe.width = "100%";
                                iframe.height = "450";
                                iframe.style.border = "0";
                                iframe.style.borderRadius = "10px";
                                iframe.allowFullscreen = true;
                                iframe.loading = "lazy";
                                img.parentNode.replaceChild(iframe, img);
                            }
                        }

                        // [UI] Demografi Enhancement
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
                                    // Add countdown
                                    const row = document.createElement('div');
                                    row.className = 'row g-4 mb-5 text-center mt-3';
                                    labels.forEach((label, i) => {
                                        const col = document.createElement('div');
                                        col.className = 'col-md-4 col-sm-6';
                                        col.innerHTML = `
                                            <div class="bg-white rounded p-4 h-100 shadow-sm border border-light">
                                                <i class="bi bi-people-fill text-primary fs-1 mb-3"></i>
                                                <h2 class="fw-bold text-dark counter-up" data-count="${data[i]}">0</h2>
                                                <p class="mb-0 text-muted fw-semi-bold">${label}</p>
                                            </div>
                                        `;
                                        row.appendChild(col);
                                    });
                                    table.parentNode.insertBefore(row, table);

                                    const counters = document.querySelectorAll('.counter-up');
                                    counters.forEach(counter => {
                                        const updateCount = () => {
                                            const target = +counter.getAttribute('data-count');
                                            const count = +counter.innerText;
                                            const speed = 200;
                                            const inc = target / speed;
                                            if (count < target) {
                                                counter.innerText = Math.ceil(count + inc);
                                                setTimeout(updateCount, 15);
                                            } else {
                                                counter.innerText = target;
                                            }
                                        };
                                        updateCount();
                                    });

                                    // Add Chart
                                    const canvas = document.createElement('canvas');
                                    canvas.id = 'demoChart';
                                    canvas.height = 100;
                                    canvas.className = 'mt-5 mb-4';
                                    table.parentNode.insertBefore(canvas, table);

                                    new Chart(canvas, {
                                        type: 'bar',
                                        data: {
                                            labels: labels,
                                            datasets: [{
                                                label: 'Jumlah Penduduk',
                                                data: data,
                                                backgroundColor: 'rgba(15, 118, 110, 0.7)',
                                                borderColor: 'rgba(15, 118, 110, 1)',
                                                borderWidth: 1
                                            }]
                                        },
                                        options: {
                                            responsive: true,
                                            scales: {
                                                y: { beginAtZero: true }
                                            }
                                        }
                                    });
                                }
                            }
                        }
                    });
