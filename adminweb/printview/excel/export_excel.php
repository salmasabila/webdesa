<?php 
function xlsBOF() {
echo pack("ssssss", 0x809, 0x8, 0x0, 0x10, 0x0, 0x0);
return;
}

function xlsEOF() {
echo pack("ss", 0x0A, 0x00);
return;
}

function xlsWriteNumber($Row, $Col, $Value) {
echo pack("sssss", 0x203, 14, $Row, $Col, 0x0);
echo pack("d", $Value);
return;
}

function xlsWriteLabel($Row, $Col, $Value ) {
$L = strlen($Value);
echo pack("ssssss", 0x204, 8 + $L, $Row, $Col, 0x0, $L);
echo $Value;
return;
}

include "../../config.php";

$queabsdetail = "SELECT * FROM data_reklame order by id asc";
$exequeabsdetail = mysql_query($queabsdetail);
while($res = mysql_fetch_array($exequeabsdetail)){

	$data['id'][] = $res['id'];
	$data['Kelembagaan'][] = $res['Kelembagaan'];
	$data['kegiatan'][] = $res['kegiatan'];
	$data['Jenisbarangdaganganutama1'][] = $res['Jenisbarangdaganganutama1'];
	$data['Jenisbarangdaganganutama2'][] = $res['Jenisbarangdaganganutama2'];
	$data['Jenisbarangdaganganutama3'][] = $res['Jenisbarangdaganganutama3'];
	
} 

$jm = sizeof($data['id']);
header("Pragma: public" );
header("Expires: 0" );
header("Cache-Control: must-revalidate, post-check=0, pre-check=0" );
header("Content-Type: application/force-download" );
header("Content-Type: application/octet-stream" );
header("Content-Type: application/download" );;
header("Content-Disposition: attachment;filename=SIUP.xls " );
header("Content-Transfer-Encoding: binary " );
xlsBOF();
xlsWriteLabel(0,3,"Data SIUP" );
xlsWriteLabel(2,0,"Nomor" );
xlsWriteLabel(2,1,"Kelembagaan" );
xlsWriteLabel(2,2,"Kegiatan" );
xlsWriteLabel(2,3,"Jenis Barang 1" );
xlsWriteLabel(2,4,"Jenis Barang 1" );
xlsWriteLabel(2,5,"Jenis Barang 1" );
$xlsRow = 3;

for ($y=0; $y<$jm; $y++) {
	++$i;
	xlsWriteNumber($xlsRow,0,"$i" );
	xlsWriteLabel($xlsRow,1,$data['Kelembagaan'][$y]);
	xlsWriteLabel($xlsRow,2,$data['kegiatan'][$y]);
	xlsWriteLabel($xlsRow,3,$data['Jenisbarangdaganganutama1'][$y]);
	xlsWriteLabel($xlsRow,4,$data['Jenisbarangdaganganutama2'][$y]);
	xlsWriteLabel($xlsRow,5,$data['Jenisbarangdaganganutama3'][$y]);
	$xlsRow++;
}
xlsEOF();
exit();