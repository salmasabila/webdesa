<?php
require_once("dompdf/dompdf_config.inc.php");
include "config.php";
include('lib/fs_kalender.php');
include('terbilang.php');

 		

 $html = '
<html>
<head>
	<style type="text/css">
 .table1 {
    font-family: sans-serif;
    color: #232323;
    border-collapse: collapse;
}
 
.table1 {
    border: 1px solid #999;
    padding: 2px 2px;
}

	</style>
</head>
<body>';
$aa=mysqli_query($koneksi,"SELECT * from transaksi where kategori='$_GET[id]' and cetak=1  limit 10");
while ($aaa=mysqli_fetch_array($aa))
 		{ 
        $bulan=ltrim($aaa[bulan],'0');
 		$bulan=bulan($bulan);

 $bb=mysqli_query($koneksi,"SELECT * from pemohon where id='$aaa[id_pelanggan]'  ");
 $bbb=mysqli_fetch_array($bb);

 $cc=mysqli_query($koneksi,"SELECT * from kecamatan where id_kecamatan='$bbb[kecamatan]'");
 $ccc=mysqli_fetch_array($cc);

 $dd=mysqli_query($koneksi,"SELECT * from desa where id_desa='$bbb[kelurahan]'");
 $ddd=mysqli_fetch_array($dd);

 $ee=mysqli_query($koneksi,"SELECT * from sub_kategori where id='$aaa[kategori]'");
 $eee=mysqli_fetch_array($ee);

 $ff=mysqli_query($koneksi,"SELECT * from kategori where id='$eee[kategori]'");
 $fff=mysqli_fetch_array($ff);

 $query="UPDATE transaksi SET cetak='2' where id='$aaa[id]'";     
 mysqli_query($koneksi,$query);
       

$hari=substr($aaa[tgl_terbit],8,2);
$bln=substr($aaa[tgl_terbit],5,2);
$tahun=substr($aaa[tgl_terbit],0,4);

$hari2=substr($aaa[tgl_tempo],8,2);
$bln2=substr($aaa[tgl_tempo],5,2);
$tahun2=substr($aaa[tgl_tempo],0,4);

$tgl_terbit=$hari.'-'.namabulan("P",$bln).'-'.$tahun;
$tgl_tempo=$hari2.'-'.namabulan("P",$bln2).'-'.$tahun2;

$terbilang=terbilang($aaa[jumlah]);
$terbilang=ucwords($terbilang);

 		 $html.='
<table width="600" border="1" class="table1">
<tr>
	<td width="200" valign="top"><p align="center"><font size="-2">PEMERINTAH KABUPATEN SRAGEN</font> <br><font size="-1">DINAS LINGKUNGAN HIDUP<br> Jl. Ronggowarsito No 18 B <br>Telp. (0271) 891136 SRAGEN</font></p></td>
	<td width="250" valign="top"><p align="center"><font size="-1">SKRD </font><br><font size="-2">(SURAT KETETAPAN RETRIBUSI DAERAH) </font><br><font size="-1">MASA RETRIBUSI  : '.$bulan.' <br>TAHUN '.$aaa[tahun].'</font></p></td>
	<td width="150" valign="top"><p align="center"><font size="-1">NO URUT <br> '.$aaa[id_biling].'</font></p></td>
</tr>
<tr>
	<td colspan="3" width="600" >
		<table width="600">
		<tr>
			<td width="145"><p><font size="-1" >NAMA</font></p></td>
			<td width="5"><p><font size="-1" >:</font></p></td>
			<td width="450"><p><font size="-1" >'.$bbb[nama].'</font></p></td>
		</tr>
		<tr>
			<td width="145"><p><font size="-1" >ALAMAT</font></p></td>
			<td width="5"><p><font size="-1" >:</font></p></td>
			<td width="450"><p><font size="-1" >'.$bbb[alamat].' RT/RW. '.$bbb[rt].'/'.$bbb[rw].' '.$ddd[nama_desa].' '.$ccc[nama_kecamatan].'</font></p></td>
		</tr>
		<tr>
			<td width="145"><p><font size="-1" >NPWRD</font></p></td>
			<td width="5"><p><font size="-1" >:</font></p></td>
			<td width="450"><p><font size="-1" >'.$bbb[npwp].'</font></p></td>
		</tr>
		<tr>
			<td width="145"><p><font size="-1" >Tanggal Jatuh Tempo</font></p></td>
			<td width="5"><p><font size="-1" >:</font></p></td>
			<td width="450"><p><font size="-1" >'.$tgl_tempo.'</font></p></td>
		</tr>
		</table>
	</td>
</tr>
<tr>
	<td colspan="3">
	<table>
	<tr>
		<td><p><font size="-1"> I </font></p></td><td><p><font size="-1">Berdasarkan pasal 46 Peraturan Daerah Kabupaten Sragen  No. Tahun 2019 telah dilakukan pemeriksaan/keterangan  lain  atas  pelaksanaan kewajiban : Ayat  retribusi   : Ayat 4</font></p></td>
	</tr>
	<tr>
		<td><p><font size="-1"> II </font></p></td><td><p><font size="-1"> Nama  retribusi : Retribusi Pelayanan Persampahan/Kebersihan Dari penelitian dan atau pemeriksaan tersebut diatas, penghitungan jumlah ketetapan yang terutang  adalah sebagai berikut  :</font></p></td>
	</tr>

	</table>
	</td>
</tr>
<tr>
	<td colspan="3">
	<table width="600">
	<tr><td colspan="3"><font size="-1">1.  Klasifikasi Penggolongan Kelas Retribusi Persampahan / Kebersihan   '.$fff[nama].' : </font></td></tr>
	<tr><td></td><td><font size="-1">  o '.$eee[nama].'  </font></td><td><font size="-1">Rp. '.number_format($aaa[jumlah]).'</font></td></tr>
	</table>
	</td>
</tr>
<tr>
	<td colspan="3"><font size="-1"> Dengan huruf : </font></td>
</tr>
<tr>
	<td colspan="3" align="center"><font size="-1"><b> '.$terbilang.' Rupiah</b></font></td>
</tr>
<tr>
	<td colspan="3">
	<table width="600">
	<tr><td><font size="-1">PERHATIAN :</font></td></tr>
	<tr><td><font size="-2">Nama kios/toko obyek retribusi keseluruhan dalam penggolongan kelas retribusi dilampirkan sebagai lampiran  SKRD</font></td></tr>

	</table>
	</td>
</tr>
<tr>
	<td colspan="3">
	<table width="500">
	<tr><td width="200" valign="top">&nbsp;</td><td align="center"><font size="-1">'.$tgl_terbit.'</font></td></tr>
	<tr><td width="200" valign="top">&nbsp;</td><td align="center"><font size="-1"><b>&nbsp;</b></font></td></tr>
	<tr>
		<td width="200" valign="top">&nbsp;</td><td align="center"><font size="-1"><b>KEPALA DINAS LINGKUNGAN HIDUP</b></font></td>
	</tr>
	<tr><td width="200" valign="top">&nbsp;</td><td align="center"><font size="-1"><b>KABUPATEN SRAGEN</b></font></td></tr>
	<tr><td width="200" valign="top">&nbsp;</td><td align="center"><font size="-1"><b>&nbsp;</b></font></td></tr>
	<tr><td width="200" valign="top">&nbsp;</td><td align="center"><font size="-1"><b>&nbsp;</b></font></td></tr>
	<tr><td width="200" valign="top">&nbsp;</td><td align="center"><font size="-1"><b>Drs, TEDI ROSANTO, M.Si,</b></font></td></tr>
	<tr><td width="200" valign="top">&nbsp;</td><td align="center"><font size="-1"><b>NIP. 19680624 198803 1 002</b></font></td></tr>

	</table>
	</td>
</tr>
</table>
<br>
<table width="600" class="table1">
<tr>
<td>
	<table width="600">
	<tr><td width="400">&nbsp;</td><td><font size="-1">ID BILING : '.$aaa[id_biling].'</font></td></tr>
	</table>
	<table width="600">
	<tr>
		<td align="center"><font size="-1"><b>SURAT SETORAN RETRIBUSI DAERAH</b></font></td>
	</tr>
	</table>
	<table width="600">
	<tr>
		<td width="105"><font size="-1">NPWRD</font></td>
		<td width="5"><font size="-1">:</font></td>
		<td align="left"><font size="-1">'.$aaa[npwp].'</font>
		</td>
	</tr>
	</table>
	<table width="600">
	<tr>
		<td width="105"><font size="-1">NAMA</font></td>
		<td width="5"><font size="-1">:</font></td>
		<td align="left"><font size="-1">'.$bbb[nama].'</font></td>
	</tr>
	</table>
	<table width="600">
	<tr><td width="105"><font size="-1">ALAMAT</font></td>
		<td width="5"><font size="-1">:</font></td>
		<td align="left"><font size="-1">'.$bbb[alamat].' RT/RW. '.$bbb[rt].'/'.$bbb[rw].' '.$ddd[nama_desa].' '.$ccc[nama_kecamatan].'</font></td>
	</tr>
	</table>
	<table width="600">
	<tr><td width="300">&nbsp;</td><td><font size="-1">Sragen, .................2022 </font></td></tr>
	</table>
	<table width="600">
	<tr><td width="300"><font size="-1"><b>Rp '.number_format($aaa[jumlah]).'</b></font></td></tr>
	</table>
	<table width="600">
	<tr><td width="300">&nbsp;</td><td><font size="-1"> ( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ) </font></td></tr>
	</table>
</td>
</tr>
</table>
<table width="600">
	<tr><td height="350">&nbsp;</td></tr>
</table>
';} $html.='
</body>
</html>';

$customPaper = array(0,0,700,1247.2);
$dompdf = new DOMPDF();
$dompdf->load_html($html);
$dompdf->set_paper($customPaper);
$dompdf->render();
$dompdf->stream('skrd_'.$file.'.pdf');
$output = $dompdf->output();


function bulan($bln){
$bulan = $bln;
Switch ($bulan){
 case 1 : $bulan="JANUARI";
 Break;
 case 2 : $bulan="FEBRUARI";
 Break;
 case 3 : $bulan="MARET";
 Break;
 case 4 : $bulan="APRIL";
 Break;
 case 5 : $bulan="MEI";
 Break;
 case 6 : $bulan="JUNI";
 Break;
 case 7 : $bulan="JULI";
 Break;
 case 8 : $bulan="AGUSTUS";
 Break;
 case 9 : $bulan="SEPTEMBER";
 Break;
 case 10 : $bulan="OKTOBER";
 Break;
 case 11 : $bulan="NOVEMBER";
 Break;
 case 12 : $bulan="DESEMBER";
 Break;
 }
return $bulan;
}
?>
