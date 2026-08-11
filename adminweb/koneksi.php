<?php
/*$host = 'localhost'; // Nama hostnya
$username = 'root'; // Username
$password = 'rootroot'; // Password (Isi jika menggunakan password)
$database = 'mynotescode'; // Nama databasenya

// Koneksi ke MySQL dengan PDO
$pdo = new PDO('mysql:host='.$host.';dbname='.$database, $username, $password);
*/

$srvr="localhost"; //SESUAIKAN DENGAN WEBSERVER ANDA
$db="emonela"; //SESUAIKAN DENGAN WEBSERVER ANDA
$usr="emonela"; //SESUAIKAN DENGAN WEBSERVER ANDA
$pwd="emonelawes";//SESUAIKAN DENGAN WEBSERVER ANDA

mysql_connect($srvr,$usr,$pwd);
mysql_select_db($db);
	
	if( ! ini_get('date.timezone') )
{
    date_default_timezone_set('GMT');
}

	$foldername="monev";
	$conn = mysql_connect( $srvr, $usr, $pwd) or die('Could not connect to mysql server.' );
	mysql_select_db($db, $conn) or die('Tidak dapat memilih database.');
	$baseurl="http://localhost/".$foldername."/";
	
	//$nama_usaha="SUKER MOBILE";
	//$nama_aplikasi="Surat Keterangan Desa";
	//$path_web=$_SERVER['DOCUMENT_ROOT']."/".$foldername."/";
	//$label_footer="Copyright &copy; Suket Mobile Kabupaten Sragen ".date("y");

$nama_usaha="Aplikasi Monitoring Dan Evaluasi";
$nama_aplikasi="EMONEV";
$tahunnya="2018";
?>
