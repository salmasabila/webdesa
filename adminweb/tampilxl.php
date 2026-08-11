<? 
session_start();
include "config2.php";
include "config.php";
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=laporan_view.xls");
header("Pragma: no-cache");
header("Expires: 0");
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{
?>
<html>
<head>
<title>Laporan</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<br>
<br>
<?
			$masukwil=oci_parse($conn,"select NAMA_KEC from SETUP_KEC where NO_PROP=33 and NO_KAB=14 and NO_KEC=$_SESSION[kecamatan]");//echo $masuk; die();
			oci_execute($masukwil);
			$rowwil=oci_fetch_array($masukwil);
			
$aa=$_POST[day]." ".namabulan("P",$_POST[month])." ".$_POST[year];
$bb=$_POST[day1]." ".namabulan("P",$_POST[month1])." ".$_POST[year1];

$a=$_POST[year]."-".$_POST[month]."-".$_POST[day];
$b=$_POST[year1]."-".$_POST[month1]."-".$_POST[day1];
?>

<table border="1" cellpadding="0" cellspacing="1">
<tr align="center"><td><b>NO</td><td><b>Nama Lengkap</td><td><b>ALAMAT</td></tr>
<?
$no=0;
$query2="select * from keterangan where tgl_daftar between '$a' and '$b' and (registrasi=0 or registrasi=3) and NO_KEL=$_SESSION[desa] and NO_KEC=$_SESSION[kecamatan]";
$hasil2=mysql_query($query2);
while ($ok2=mysql_fetch_array($hasil2))
{
$no=$no+1;
$qop=oci_parse($conn,"select * from biodata_wni where NIK=$ok2[nik]");
oci_execute($qop);
$ok=oci_fetch_array($qop);
?>
<tr bgcolor="#FFFFFF">
<td><?=$no;?></td>
<td> <?=$ok[NAMA_LGKP]?> <?=$ok2[nama]?></td>

<?
					$qop3=oci_parse($conn,"select ALAMAT,NO_RT,NO_RW from data_keluarga where NO_KK='$ok[NO_KK]'");
					oci_execute($qop3);
					$ok3=oci_fetch_array($qop3);
?>
<td><?=$ok3[ALAMAT]?> <?=$ok2[dukuh]?>
<?=$ok3[NO_RT]?><?=$ok2[rt]?>&nbsp;/&nbsp;<?=$ok3[NO_RW];?><?=$ok2[rw];?> <?=$_SESSION[nama_desa]?> <?=$rowwil[0];?> </td>
</tr>
<?
}
$query3="select count(nik) from keterangan where tgl_daftar between '$a' and '$b' and (registrasi=0 or registrasi=3) and NO_KEL=$_SESSION[desa] and NO_KEC=$_SESSION[kecamatan]";
$hasil3=mysql_query($query3);
$ok3=mysql_fetch_array($hasil3);
?>
</table>
<br>
<br>
</body>
</html>
<? 
}
else
{
include "dulu.php";
}
?>