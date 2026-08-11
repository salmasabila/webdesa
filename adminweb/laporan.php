<?php
session_start();
if (!empty ($_SESSION[pengguna]) AND !empty ($_SESSION[password]))
{
include "koneksi.php";
include "koneksi2.php";
include('lib/fs_kalender.php');
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=laporan_monev.xls");
header("Pragma: no-cache");
header("Expires: 0");
$tgl=date('Y-m-d');
$bulan=substr($tgl,5,2);
$xxxx=substr($tgl,0,4);
$nama_bulan=namabulan("P",$bulan); 
?>
<!DOCTYPE html>
<html>
<body>
<center>LAPORAN PERKEMBANGAN PELAKSANAAN KEGIATAN APBD KABUPATEN SRAGEN<br>
TAHUN ANGGARAN <?php echo $_SESSION[tahun];?>
</center>

<table>
<tr><td>SKPD</td><td>:</td><td><?php echo $_SESSION['nama_unit']; ?></td></tr>
<tr><td>BULAN</td><td>:</td><td><?php echo $nama_bulan; ?>&nbsp;&nbsp;<?php echo $tahun; ?></td></tr>
</table>
<br>

<table border=1>
<tr><td rowspan="2" valign="middle">NO</td><td rowspan="2" valign="middle">NAMA PROGRAM/KEGIATAN</td><td valign="middle">SUMBER DANA APBD Kab/DAK/BANKEU Prov.</td><td colspan="2">NILAI ANGGARAN</td><td colspan="4">REALISASI KEUANGAN</td><td>REALISASI FISIK</td><td>TARGET  FISIK</td><td>KORELASI DENGAN TUJUH SKALA PRIORITAS PROGRAM BUPATI WAKIL BUPATI SRAGEN</td><td rowspan="2" valign="middle">Permasalahan</td><td rowspan="2" valign="middle">Tindak Lamjut</td><td rowspan="2" valign="middle">Dampak</td></tr>
<tr><td>(tulis salah satu)</td><td>PAGU</td><td>NILAI KONTRAK</td><td>SPMU(RP.)</td><td>%</td><td>SPJ (RP.)</td><td>%</td><td>%</td><td>%</td><td>(tulis angka)</td></tr>
<?php
$no=0;
$query2="SELECT * from monev_rinc where Kd_Urusan=$_SESSION[Kd_Urusan] and Kd_Bidang=$_SESSION[Kd_Bidang] and Kd_Unit=$_SESSION[Kd_Uning] and Kd_Sub=$_SESSION[Kd_Sub]  and tahun='$_SESSION[tahun]'";
$result2=mysql_query($query2);
while ($data2=mysql_fetch_array($result2))
{
$no=$no+1;
 $urusan=substr($data2[ID_Prog],0,1);
$prog=substr($data2[ID_Prog],1,2); 				
?>
<tr>
<th><?php echo "$urusan.$data2[Kd_Bidang].$data2[Kd_Unit].$data2[Kd_Sub].$data2[Kd_Prog].$prog.$data2[Kd_Keg].$data2[Kd_Rek_1].$data2[Kd_Rek_2].$data2[Kd_Rek_3].$data2[Kd_Rek_4].$data2[Kd_Rek_5].$data2[No_Rinc].$data2[No_ID]"; ?></th>
<th><?php 
        $query="SELECT * from Ta_Belanja_Rinc_Sub where Kd_Urusan=$data2[Kd_Urusan] and 
Kd_Bidang=$data2[Kd_Bidang] and 
Kd_Unit=$data2[Kd_Unit] and 
Kd_Sub=$data2[Kd_Sub] and 
Kd_Prog=$data2[Kd_Prog] and 
ID_Prog=$data2[ID_Prog] and 
Kd_Keg=$data2[Kd_Keg] and 
Kd_Rek_1=$data2[Kd_Rek_1] and 
Kd_Rek_2=$data2[Kd_Rek_2] and 
Kd_Rek_3=$data2[Kd_Rek_3] and 
Kd_Rek_4=$data2[Kd_Rek_4] and 
Kd_Rek_5=$data2[Kd_Rek_5] and 
No_Rinc=$data2[No_Rinc] and 
No_ID=$data2[No_ID]  and Tahun='$_SESSION[tahun]'";
	$result=mssql_query($query);
	$data=mssql_fetch_array($result);

echo $data[Keterangan]; ?></th>
<th><?php echo $data2[kd_sumber]; ?></th>
<th><?php $angka=pecahan($data[Total]); echo "$angka"; ?></th>
<th><?php echo pecahan($data2[nilai_kontrak]); ?>						
</th>
<th>
<?php echo pecahan($data2[spmu]); ?>	

</th>
<th><?php
if ($data2[spmu]==0  ){ echo "0 %";}else{
						$persen= ($data2[spmu]/$data2[nilai_kontrak]) * 100;
						echo round($persen,2); echo "%";
						} ?>						
</th>
<th>
<?php echo pecahan($data2[spj]); ?>						
</th>
<th><?php
if ($data2[spj]==0){ echo "0 %";}else{
						$persen= ($data2[spj]/$data2[nilai_kontrak]) * 100;
						echo round($persen,2); echo "%";
						} ?>	
</th>
<th><?php echo $data2[realisasi_fisik]; ?></th>
<th><?php echo $data2[target_fisik]; ?></th>
<th><?php echo $data2[korelasi]; ?></th>
<th><?php echo $data2[permasalahan]; ?></th>
<th><?php echo $data2[tindak_lanjut];?></th>
<th><?php echo $data2[dampak]; echo $data2[ID_Prog];?></th>
</tr>
<?php
}
?>
</body>
</table>
</html>
<?php 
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
else
$pecahan=substr($uang,0,$pjg-9).",".substr($uang,$pjg-9,3).",".substr($uang,$pjg-6,3).",".substr($uang,$pjg-3,3);
return $pecahan;
}
?>		
