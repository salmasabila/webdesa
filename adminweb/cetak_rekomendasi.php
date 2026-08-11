<?php
include "config.php";
include "terbilang.php";
include('lib/fs_kalender.php');
$tgl4 = date('Y-m-d');

$sql="SELECT * from menara where id='$_REQUEST[id]'";
$siup_query=mysqli_query($koneksi,$sql);
$siup_result=mysqli_fetch_array($siup_query);

	

 									$query1="select * from kecamatan where id_kecamatan='$siup_result[desa]'";
									$hasil4=mysqli_query($koneksi,$query1);
									$data4=mysqli_fetch_array($hasil4);
								
									$query2="select * from desa where id_desa='$siup_result[kecamatan]'";
									$hasil5=mysqli_query($koneksi,$query2);
									$data5=mysqli_fetch_array($hasil5);

									$query6="select * from perusahaan where id='$siup_result[id_perusahaan]'";
									$hasil6=mysqli_query($koneksi,$query6);
									$data6=mysqli_fetch_array($hasil6 );

									$query7="select * from kecamatan where id_kecamatan='$data6[desa]'";
									$hasil7=mysqli_query($koneksi,$query7);
									$data7=mysqli_fetch_array($hasil7);
								
									$query8="select * from desa where id_desa='$data6[kecamatan]'";
									$hasil8=mysqli_query($koneksi,$query8);
									$data8=mysqli_fetch_array($hasil8);

									$query9="select * from kota where id_kota='$data6[kabupaten]'";
									$hasil9=mysqli_query($koneksi,$query9);
									$data9=mysqli_fetch_array($hasil9);

									$query10="select * from provinsi where id_provinsi='$data6[propinsi]'";
									$hasil10=mysqli_query($koneksi,$query10);
									$data10=mysqli_fetch_array($hasil10);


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

									
									
									
							
$tahun=date('Y');
$NoSK= $siup_result['rekom'];
$nama_site = $siup_result['site_name'];
$dukuh= $siup_result['alamat'];
$rt=$siup_result[rt];
$rw=$siup_result[rw];
$alamat2=$data6[alamat];
$nama_perusahaan=$data6[nama];

$kecamatan=$data4[kecamatan];
$desa=$data4[desa];
$kecamatan2=$data7[kecamatan];
$desa2=$data8[desa];
$kota=$data9[nama_kota];
$provinsi=$data9[provinsi];

$site_id=$siup_result[site_id];
$lon=$siup_result[lon];
$lat=$siup_result[lat];
$tinggi=$siup_result[tinggi];
$pbb=$siup_result[pbb];

 
$tgl = $siup_result[rekom1];
$tglreg = $siup_result[rekom2];
$tgl_rekom = $siup_result[tgl_rekom];

$hr3=substr($tgl,0,4);
$bln2=substr($tgl,5,2);
$th=substr($tgl,8,2);

$hr4=substr($tgl_rekom,0,4);
$bln4=substr($tgl_rekom,5,2);
$th4=substr($tgl_rekom,8,2);

$hari=substr($tglreg,8,2);
$bulan=substr($tglreg,5,2);
$tahun=substr($tglreg,0,4);

$tgl_reg = $hari." ".namabulan("P",$bulan)." ".$tahun;
$tglskrg = $th." ".namabulan("P",$bln2)." ".$hr3;
$tgl_rekom = $th4." ".namabulan("P",$bln4)." ".$hr4;


	$document = file_get_contents("rekomendasi.rtf");

$document = str_replace("%%tahun%%", $tahun, $document);
$document = str_replace("%%NoSK%%", $NoSK, $document);
$document = str_replace("%%nama_site%%", $nama_site, $document);
$document = str_replace("%%dukuh%%", $dukuh, $document);
$document = str_replace("%%rt%%", $rt, $document);

$document = str_replace("%%rw%%", $rw, $document);
$document = str_replace("%%desa%%", $desa, $document);
$document = str_replace("%%kecamatan%%", $kecamatan, $document);
$document = str_replace("%%rt_lokasi%%", $rt_lokasi, $document);
$document = str_replace("%%site_id%%", $site_id, $document);
$document = str_replace("%%lon%%", $lon, $document);
$document = str_replace("%%lat%%", $lat, $document);
$document = str_replace("%%tinggi%%", $tinggi, $document);
$document = str_replace("%%alamat2%%", $alamat2, $document);
$document = str_replace("%%nama_perusahaan%%", $nama_perusahaan, $document);
$document = str_replace("%%kota%%", $kota, $document);
$document = str_replace("%%provinsi%%", $provinsi, $document);
$document = str_replace("%%kecamatan2%%", $$kecamatan2, $document);
$document = str_replace("%%desa2%%", $desa2, $document);
$document = str_replace("%%terbilang%%", $terbilang, $document);
$document = str_replace("%%jumlah2%%", $jumlah2, $document);
$document = str_replace("%%tgl_reg%%", $tgl_reg, $document);
$document = str_replace("%%tglskrg%%", $tglskrg, $document);
$document = str_replace("%%pbb%%", $pbb, $document);
$document = str_replace("%%img%%", $img, $document);
$document = str_replace("%%tgl_rekom%%", $tgl_rekom, $document);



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

