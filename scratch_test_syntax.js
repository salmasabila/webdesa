const jsCode = `
                        if (title.toLowerCase().includes('demografi') || title.toLowerCase().includes('luas') || title.toLowerCase().includes('batas')) {
                            let html = '<div class="mt-2">';
                            
                            // Tentukan warna dan ikon berdasarkan teks label
                            const getCardStyle = (label) => {
                                let l = label.toLowerCase();
                                if (l.includes('luas') || l.includes('tanah') || l.includes('sawah') || l.includes('tegal') || l.includes('pekarangan') || l.includes('perkarangan')) {
                                    return { bg: '#10B981', icon: 'bi-map' }; // Hijau
                                }
                                if (l.includes('lain-lain') || l.includes('batas')) {
                                    return { bg: '#3B82F6', icon: 'bi-check-circle' }; // Biru
                                }
                                if (l.includes('sebelah')) {
                                    return { bg: '#F59E0B', icon: 'bi-compass' }; // Kuning
                                }
                                if (l.includes('ketinggian')) {
                                    return { bg: '#6B7280', icon: 'bi-record-circle' }; // Abu-abu
                                }
                                if (l.includes('suhu') || l.includes('hujan')) {
                                    return { bg: '#0EA5E9', icon: 'bi-cloud-sun' }; // Biru Muda
                                }
                                return { bg: '#0F766E', icon: 'bi-info-circle' }; // Default
                            };

                            Array.from(contentBody.children).forEach(child => {
                                let text = child.textContent.replace(/\\u00a0/g, ' ').replace(/Â/g, '').trim();
                                if (!text) return;

                                // Deteksi Judul (Paragraf atau list yang berisi <strong>)
                                if (child.tagName === 'P' || (child.tagName === 'OL' && child.querySelector('strong') && child.querySelectorAll('li').length === 1 && !text.includes(':'))) {
                                    html += \`<h5 class="fw-bold text-dark mt-5 mb-3 text-uppercase" style="letter-spacing: 0.5px;">\${text}</h5>\`;
                                } 
                                // Deteksi Daftar Item
                                else if (child.tagName === 'OL' || child.tagName === 'UL') {
                                    html += '<div class="row g-4">';
                                    child.querySelectorAll('li').forEach(li => {
                                        let liText = li.textContent.replace(/\\u00a0/g, ' ').replace(/Â/g, '').replace(/ËšC/g, '°C').trim();
                                        if (!liText) return;
                                        
                                        let label = liText;
                                        let value = '-';
                                        let unit = '';
                                        
                                        let parts = liText.split(':');
                                        if (parts.length > 1) {
                                            label = parts[0].trim();
                                            let valStr = parts.slice(1).join(':').trim();
                                            
                                            // Pisahkan angka/teks utama dengan satuannya (contoh: "449.7168 Ha")
                                            let match = valStr.match(/^([\\d\\.\\-]+)\\s*(.*)$/);
                                            if (match) {
                                                value = match[1];
                                                unit = match[2];
                                            } else {
                                                value = valStr; // Jika tidak ada angka jelas di awal
                                            }
                                        } else {
                                            // Jika tidak ada titik dua, anggap seluruh teks adalah label dan nilainya kosong
                                            value = '-';
                                        }
                                        
                                        let style = getCardStyle(label);

                                        html += \`
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="card border-0 shadow-sm rounded-4 h-100 p-4" style="border: 1px solid #F3F4F6 !important;">
                                                <div class="d-flex align-items-start">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-4 flex-shrink-0" style="width: 55px; height: 55px; background-color: \${style.bg};">
                                                        <i class="bi \${style.icon} text-white fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h3 class="mb-1 fw-bold text-dark" style="line-height: 1.2;">\${value}</h3>
                                                        \${unit ? \`<div class="fw-bold text-dark mb-2" style="font-size: 1rem;">\${unit}</div>\` : ''}
                                                        <div class="text-muted fw-bold text-uppercase mt-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">\${label}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        \`;
                                    });
                                    html += '</div>';
                                }
                            });
                            
                            html += '</div>';
                            contentBody.innerHTML = html;
                        }
`;
try {
  new Function(jsCode);
  console.log("Syntax is valid!");
} catch(e) {
  console.log("Syntax error: " + e.message);
}
