<?php
require_once("dompdf/dompdf_config.inc.php");
session_start();
include "config.php";
include('lib/fs_kalender.php');
include('terbilang.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{ 

$aa=mysqli_query($koneksi,"SELECT * from transaksi where id='$_REQUEST[id]'");
$aaa=mysqli_fetch_array($aa);

$hr3=substr($aaa[tgl],8,2);
$bln2=substr($aaa[tgl],5,2);
$th=substr($aaa[tgl],0,4);

$ee=mysqli_query($koneksi,"SELECT * from perusahaan where  id='$aaa[id_perusahaan]'");
$eee=mysqli_fetch_array($ee);


$cc=mysqli_query($koneksi,"SELECT * from desa where  id_desa='$eee[kelurahan]'");
$ccc=mysqli_fetch_array($cc);

$dd=mysqli_query($koneksi,"SELECT * from kecamatan where  id_kecamatan='$eee[kecamatan]'");
$ddd=mysqli_fetch_array($dd);

$ff=mysqli_query($koneksi,"SELECT * from kota where  id_kota='$eee[kabupaten]'");
$fff=mysqli_fetch_array($ff);

$gg=mysqli_query($koneksi,"SELECT * from provinsi where  id_provinsi='$eee[propinsi]'");
$ggg=mysqli_fetch_array($gg);

$tgl=$hr3.'-'.namabulan("P",$bln2).'-'.$th;
$bb=mysqli_query($koneksi,"SELECT * from menara where id='$aaa[id_menara]'");
$bbb=mysqli_fetch_array($bb);  

$cc1=mysqli_query($koneksi,"SELECT * from desa where  id_desa='$bbb[kecamatan]'");
$ccc1=mysqli_fetch_array($cc1);

$dd1=mysqli_query($koneksi,"SELECT * from kecamatan where  id_kecamatan='$bbb[desa]'");
$ddd1=mysqli_fetch_array($dd1);
  $html = '
  
<html>
<head>
<style>
div.page_break + div.page_break{
page-break-before: always;
}
            /** Define the margins of your page **/
            @page {
                margin: 75px 75px 100px 75px !important;;
                
            }

            header {
                position: fixed;
                top: -70px;
                left: 0px;
                right: 0px;
                height: 100px;

                /** Extra personal styles **/
                background-color: #ffffff;
                color: #000000;
                text-align: center;
                line-height: 20px;
            }

            footer {
                position: fixed; 
                bottom: -60px; 
                left: 0px; 
                right: 0px;
                height: 50px; 

                /** Extra personal styles **/
                background-color: #03a9f4;
                color: white;
                text-align: left;
                line-height: 20px;
            }
        </style>
</head>
<body>
    <table width="600" border="1" cellspacing="0" cellpadding="5">
        <tr><td align="center" width="225" colspan="2">
            <img src="1-0.jpg" width="90" height="100"><br>
            <font size="15px"><p><b>PEMERINTAH KABUPATEN SRAGEN<br>
                DINAS KOMUNIKASI DAN <br>
                 INFORMATIKA<br>
             Jl.Raya Sukowati No.255 Sragen</b>
            </p></font>
        </td><td width="225" align="center" colspan="2">
            <p><font size="30px"><b>S S R D</b></font><br>
                <font size="15px"><b>SURAT SETORAN RETRIBUSI DAERAH</b></font><br>
            Tahun Retribusi : '.$aaa[tahun].'</p><br>
        </td><td width="150" align="center"><p><font size="18px">BILLING PEMBAYARAN<br>
        <b>'.$aaa[billing].'</b></p></p></td></tr>
        <tr><td colspan="5"><br>
            <table>
                <tr><td width="250"><b>NAMA WAJIB RETRIBUSI/ PERUSAHAAN</b></td><td width="5">:</td><td>'.$eee[nama].'</td></tr>
                <tr><td width="250"><b>ALAMAT</b></td><td width="5">:</td><td>'.$eee[nama].' '.$ccc[nama_desa].' '.$ddd[nama_kecamatan].' '.$fff[nama_kota].' '.$ggg[provinsi].'</td></tr>
                <tr><td width="250"><b>JENIS RETRIBUSI YANG DIBAYARKAN</b></td><td width="5">:</td><td>MENARA TELEKOMUNIKASI</td></tr>
                <tr><td width="250"><b>ALAMAT OBYEK RETRIBUSI</b></td><td width="5">:</td><td>'.$bbb[alamat].' '.$ccc1[nama_desa].' '.$ddd1[nama_kecamatan].' Kab.Sragen</td></tr>
                <tr><td width="250"><b>NILAI JUAL OBYEK PAJAK ( NJOP PBB)</b></td><td width="5">:</td><td>'.$bbb[pbb].'</td></tr>
            </table>
<br>
        </td></tr>
<tr><td  align="center"><b>NO</b></td><td colspan="3" width="300"><b>RETRIBUSI YANG DIBAYARKAN</b></td><td><b>JUMLAH NOMINAL</b></td></tr>
<tr><td width="5" align="center">1</td><td colspan="3">JUMLAH KETETAPAN RETRIBUSI </td><td align="right"> Rp. '.pecahan($aaa[tagihan]).'</td></tr>
<tr><td  align="center">2</td><td colspan="3">JUMLAH SANKSI/ DENDA</td><td align="right"> Rp. 0 </td>
<tr><td  align="center">3</td><td colspan="3">JUMLAH KESELURUHAN</td><td align="right"> Rp. '.pecahan($aaa[tagihan]).'</td>
<tr><td colspan="2">TERBILANG (dengan huruf)</td><td colspan="3">'.terbilang($aaa[tagihan]).' rupiah</td></tr>
<tr><td  colspan="2" valign="top"><p>Sragen, </p>
<p align="center">Penyetor,<br><br><br><br><br><br><br>
 ________________________</p>
</td><td colspan="2" valign="top"><p align="center">
diterima oleh,<br>
petugas tempat pembayaran<br>
tanggal<br>
<br><br><br><br><br><br>
 ________________________
</p></td><td valign="top">
    <p align="center">
        <br><br>
        Petugas penerima Retribusi<br>
        <br><br><br><br><br><br>
     ________________________
    </p>
</td></tr>
<tr><td colspan="5">
<table>
    <tr><td>Catatan : </td><td >
Bukti Setoran Pembayaran Retribusi untuk dikirim Sebagai  Validasi ke Email
</td></tr>
<tr><td>- Komminfo : </td><td >
</td></tr>
<tr><td>- Bpkpd : </td><td >
</td></tr>
<tr><td>- Bank Jateng : </td><td >

</td></tr>
    </table>
</td></tr>

    </table>
    
</body>
</html>
}';




$customPaper = array(0,0,700,1247.2);
$dompdf = new DOMPDF();
$dompdf->load_html($html);
$dompdf->set_paper($customPaper);
$dompdf->render();
$dompdf->stream('laporan_'.$file.'.pdf');
$output = $dompdf->output();
//file_put_contents('../file/'.$file.'.pdf', $output);
}
else
{
include "index.php";
}

function pecahan($uang)
{
$pjg=strlen($uang);
if ($pjg<=3)
$pecahan=$uang;
elseif ($pjg<=6)
$pecahan=substr($uang,0,$pjg-3).",".substr($uang,$pjg-3,3);
elseif ($pjg<=9)
$pecahan=substr($uang,0,$pjg-6).",".substr($uang,$pjg-6,3).",".substr($uang,$pjg-3,3);
elseif ($pjg<=12)
$pecahan=substr($uang,0,$pjg-9).",".substr($uang,$pjg-9,3).",".substr($uang,$pjg-6,3).",".substr($uang,$pjg-3,3);
else 
$pecahan=substr($uang,0,$pjg-12).",".substr($uang,$pjg-12,3).",".substr($uang,$pjg-9,3).",".substr($uang,$pjg-6,3).",".substr($uang,$pjg-3,3);
return $pecahan;
}
?>  
