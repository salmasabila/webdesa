<?php
include "config.php";
include "terbilang.php";
include('lib/fs_kalender.php');
$tgl4 = date('Y-m-d');

$a1="select * from transaksi where id='$_REQUEST[id]'";
									$aa1=mysqli_query($koneksi,$a1);
									$aaa1=mysqli_fetch_array($aa1);

$sql="SELECT * from menara where id='$aaa1[id_menara]'";
$siup_query=mysqli_query($koneksi,$sql);
$siup_result=mysqli_fetch_array($siup_query);

	

 									$query1="select * from kecamatan where id_kecamatan='$siup_result[desa]'";
									$hasil4=mysqli_query($koneksi,$query1);
									$data4=mysqli_fetch_array($hasil4);
								
									$query2="select * from desa where id_desa='$siup_result[kecamatan]'";
									$hasil5=mysqli_query($koneksi,$query2);
									$data5=mysqli_fetch_array($hasil5);

									

									$aa="select * from perusahaan where id='$aaa1[id_perusahaan]'";
									$aaa=mysqli_query($koneksi,$aa);
									$aaaa=mysqli_fetch_array($aaa);

									$aa2="select * from kepala where id='$aaa1[id_kepala]'";
									$aaa2=mysqli_query($koneksi,$aa2);
									$aaaa2=mysqli_fetch_array($aaa2);


									
									
							
$tahun=date('Y');
$No= $siup_result[id];
$NoSK="974.5/$No - 14/$tahun";
$nama_site = $siup_result['site_name'];
$dukuh= $siup_result['alamat'];
$rt=$siup_result[rt];
$rw=$siup_result[rw];
$kecamatan=$data4[nama_kecamatan];
$desa=$data5[nama_desa];
$site_id=$siup_result[site_id];
$lon=$siup_result[lon];
$lat=$siup_result[lat];
$tinggi=$siup_result[tinggi];
$pbb=$siup_result[pbb];
$perusahaan=$aaaa[nama];
$nama=$aaaa2[nama];
$pangkat=$aaaa2[pangkat];
$nip=$aaaa2[nip];

$query2x="update transaksi set no_skrd='$NoSK' where id_menara='$siup_result[id]'";
mysqli_query($koneksi,$query2x);


$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'phpqrcode/temp'.DIRECTORY_SEPARATOR;
    
    //html PNG location prefix
    $PNG_WEB_DIR = 'phpqrcode/temp/';

    include "phpqrcode/qrlib.php";    
    
    //ofcourse we need rights to create temp dir
    if (!file_exists($PNG_TEMP_DIR))
        mkdir($PNG_TEMP_DIR);
    
    
    $filename = $PNG_TEMP_DIR.'test.png';
    $isi="http://siteplan.sragenkab.go.id/admin/check.php?id=$siup_result[id]";
	
	$kualitas='H';
	$ukuran=2;
	$padding=0;
	
    //processing form input
    //remember to sanitize user input in real-life solution !!!
   
        QRcode::png($isi, $filename,$kualitas, $ukuran,$padding);

$b=file_get_contents("phpqrcode/temp/test.png");
 
    $hex=bin2hex($b); 
    $imgDat=$hex;

$img="{\insrsid15541450\charrsid15541450 {\*\shppict{\pict{\*\picprop\shplid1025{\sp{\sn shapeType}{\sv 75}}{\sp{\sn fFlipH}{\sv 0}}
{\sp{\sn fFlipV}{\sv 0}}{\sp{\sn fLockRotation}{\sv 0}}{\sp{\sn fLockAspectRatio}{\sv 1}}{\sp{\sn fLockPosition}{\sv 0}}{\sp{\sn fLockAgainstSelect}{\sv 0}}
{\sp{\sn fLockCropping}{\sv 0}}{\sp{\sn fLockVerticies}{\sv 0}}{\sp{\sn fLockAgainstGrouping}{\sv 0}}{\sp{\sn pictureGray}{\sv 0}}{\sp{\sn pictureBiLevel}{\sv 0}}{\sp{\sn fFilled}{\sv 0}}
{\sp{\sn fNoFillHitTest}{\sv 0}}{\sp{\sn fLine}{\sv 0}}{\sp{\sn fNoLineDrawDash}{\sv 0}}{\sp{\sn wzName}{\sv Picture 2}}{\sp{\sn dhgt}{\sv 251658240}}{\sp{\sn fHidden}{\sv 0}}{\sp{\sn fLayoutInCell}{\sv 1}}}
\picscalex69\picscaley69\piccropl0\piccropr0\piccropt0\piccropb0\picw4339\pich4339\picwgoal2460\pichgoal2460\pngblip\bliptag-913853518 
$imgDat}}{\n{\pict\picscalex69\picscaley69\piccropl0\piccropr0\piccropt0\piccropb0
\picw123\pich123\picwgoal2460\pichgoal2460\macpict\bliptag-913853518\blipupi96}}}{}";

if ($siup_result[zona]=="Perkotaan" and $siup_result[sub_zona]=="Permukiman")
	$indeks1=0.5;
elseif ($siup_result[zona]=="Perkotaan" and $siup_result[sub_zona]=="Bukan Permukiman") 
	$indeks1=1;
elseif ($siup_result[zona]=="Perdesaan" and $siup_result[sub_zona]=="Permukiman") 
	$indeks1=1.5;
elseif ($siup_result[zona]=="Perdesaan" and $siup_result[sub_zona]=="Bukan Permukiman") 
	$indeks1=2;

if ($siup_result[tinggi]<=40)
	$indeks2=0.9;
elseif ($siup_result[tinggi] > 40 and $siup_result[tinggi]<=60)
	$indeks2=1;
elseif ($siup_result[tinggi] > 60)
	$indeks2=1.1;

if ($siup_result[jenis_menara]=="Pole")
	$indeks3=0.9;
elseif ($siup_result[jenis_menara]=="3 Kaki")
	$indeks3=1;
elseif ($siup_result[jenis_menara]=="4 Kaki")
	$indeks3=1.1;

if ($siup_result[jarak]<=5)
	$indeks4=0.9;
elseif ($siup_result[jarak]>5 and $siup_result[jarak]<=10)
	$indeks4=1;
elseif ($siup_result[jarak] > 10)
	$indeks4=1.1;

$total=$indeks1+$indeks2+$indeks3+$indeks4;
$jumlah=800000*$total;

$jumlah2=pecahan($jumlah);
$terbilang=terbilang($aaa1[tagihan]);

 
$tgl = $siup_result[tanggal];
$tglreg = $aaa1[jatuh_tempo];
$hr3=substr($tgl,0,4);
$bln2=substr($tgl,5,2);
$th=substr($tgl,8,2);

$hari=substr($tglreg,8,2);
$bulan=substr($tglreg,5,2);
$tahun2=substr($tglreg,0,4);

$tgl_reg = $hari." ".namabulan("P",$bulan)." ".$tahun2;
$tglskrg = $th." ".namabulan("P",$bln2)." ".$hr3;


	$document = file_get_contents("skrd_siteplan.rtf");

$document = str_replace("%%tahun%%", $tahun, $document);
$document = str_replace("%%NoSK%%", $NoSK, $document);
$document = str_replace("%%nama_site%%", $nama_site, $document);
$document = str_replace("%%dukuh%%", $dukuh, $document);
$document = str_replace("%%rt%%", $rt, $document);
$document = str_replace("%%perusahaan%%", $perusahaan, $document);

$document = str_replace("%%rw%%", $rw, $document);
$document = str_replace("%%desa%%", $desa, $document);
$document = str_replace("%%kecamatan%%", $kecamatan, $document);
$document = str_replace("%%rt_lokasi%%", $rt_lokasi, $document);
$document = str_replace("%%site_id%%", $site_id, $document);
$document = str_replace("%%lon%%", $lon, $document);
$document = str_replace("%%lat%%", $lat, $document);
$document = str_replace("%%tinggi%%", $tinggi, $document);
$document = str_replace("%%indeks1%%", $indeks1, $document);
$document = str_replace("%%indeks2%%", $indeks2, $document);
$document = str_replace("%%indeks3%%", $indeks3, $document);
$document = str_replace("%%indeks4%%", $indeks4, $document);
$document = str_replace("%%total%%", $total, $document);
$document = str_replace("%%jumlah%%", $jumlah, $document);
$document = str_replace("%%terbilang%%", $terbilang, $document);
$document = str_replace("%%jumlah%%", $jumlah, $document);
$document = str_replace("%%jumlah2%%", $jumlah2, $document);
$document = str_replace("%%tgl_reg%%", $tgl_reg, $document);
$document = str_replace("%%tglskrg%%", $tglskrg, $document);
$document = str_replace("%%pbb%%", $pbb, $document);
$document = str_replace("%%nama%%", $nama, $document);
$document = str_replace("%%nip%%", $nip, $document);
$document = str_replace("%%pangkat%%", $pangkat, $document);
$document = str_replace("%%img%%", $img, $document);



header("Content-type: application/msword");
header("Content-disposition: inline; filename=skrd/siteplan.rtf");
header("Content-length: " . strlen($document));

echo $document;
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

