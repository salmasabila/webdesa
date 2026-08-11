const { JSDOM } = require("jsdom");

const dom = new JSDOM(`
<!DOCTYPE html>
<html>
<body>
    <div class="content-body">
        <ol>
            <li><strong>Luas Desa dan Batas Wilayah</strong></li>
        </ol>
        <ol>
            <li>Luas Desa : &nbsp;449.7168 &nbsp; Ha</li>
        </ol>
        <p>Terdiri dari</p>
        <ol>
            <li>Tanah Bengkok Desa : &nbsp;&nbsp;14.9113 Ha</li>
            <li>Perkarangan : 192.1190 Ha</li>
            <li>Tanah Kas Desa : &nbsp;&nbsp;&nbsp;12.8675 Ha</li>
            <li>Sawah Tadah Hujan : &nbsp;&nbsp;&nbsp;&nbsp;1.5000 Ha</li>
            <li>Sawah Irigasi : 218.0000 Ha</li>
            <li>Tegal : &nbsp;&nbsp;&nbsp;&nbsp;1.5470 Ha</li>
            <li>Lain-lain : &nbsp;&nbsp;&nbsp;&nbsp;8.7720 Ha</li>
        </ol>
    </div>
</body>
</html>
`);

const contentBody = dom.window.document.querySelector('.content-body');
let lines = [];
contentBody.querySelectorAll('li, p').forEach(el => {
    let txt = el.textContent || el.innerText || '';
    txt = txt.replace(/\u00a0/g, ' ').trim();
    if(txt) lines.push(txt);
});

let data = {
    luas: '-',
    lahan: { bengkok: '-', pekarangan: '-', kas: '-', tadah: '-', irigasi: '-', tegal: '-', lain: '-' },
};

lines.forEach(line => {
    let lowerLine = line.toLowerCase();
    const getVal = () => {
        let parts = line.split(':');
        return parts.length > 1 ? parts[1].trim().replace(/Â/g, '') : '-';
    };

    if (lowerLine.includes('luas desa') && lowerLine.includes(':')) data.luas = getVal();
    
    if (lowerLine.includes('tanah bengkok')) data.lahan.bengkok = getVal();
    if (lowerLine.includes('perkarangan') || lowerLine.includes('pekarangan')) data.lahan.pekarangan = getVal();
});

console.log(data);
