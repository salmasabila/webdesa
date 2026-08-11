<?php
require("koneksi.php");
require("koneksi2.php");
?>
<html>
<body>
<center>
<br>
<h1>Transfer</h1>
</center>
</body>
</html>
<?php
//if (!empty ($_SESSION['pengguna']) AND !empty ($_SESSION['password']))
	//$query="SELECT * from Ref_Sub_Unit";
	$query="SELECT * from Ref_Sub_Unit ";
    //$query="SELECT * from Ref_Program";
	//$query="SELECT * from ta_where id_skpd=$_SESSION[id_skpd] and tahun=2018";
	//$query="SELECT * from Ta_Indikator where Tahun=2018";
	//$query="SELECT * from Ta_Capaian_Program where Tahun=2018";
	$result=mssql_query($query);
	while ($data=mssql_fetch_array($result))
	{
	print $data[Kd_Urusan];
	$username="$data[Kd_Urusan]$data[Kd_Bidang]$data[Kd_Unit]$data[Kd_Sub]";
	$pas=md5(123);
		//$pas=123;
	//$pas=md5($pas);
	//$query2="insert into pengguna (nama,pass,Kd_Urusan,Kd_Bidang,Kd_Unit,Kd_Sub,Keterangan) values ('$data[Kd_Urusan]$data[Kd_Bidang]$data[Kd_Unit]$data[Kd_Sub]','$pas','$data[Kd_Urusan]','$data[Kd_Bidang]','$data[Kd_Unit]','$data[Kd_Sub]','$data[Nm_Sub_Unit]')";
	$query2="insert into pengguna values ('','$data[Nm_Sub_Unit]','$username','$pas','$data[Kd_Urusan]','$data[Kd_Bidang]','$data[Kd_Unit]','$data[Kd_Sub]','2018')";
	//$query2="insert into bidang (Kd_Urusan,Kd_Bidang,Nm_Bidang,Kd_Fungsi) values ('$data[Kd_Urusan]','$data[Kd_Bidang]','$data[Nm_Bidang]','$data[Kd_Fungsi]')";
	//$query2="insert into ref_prog (Kd_Urusan,Kd_Bidang,Kd_Prog,Ket_Program) values ('$data[Kd_Urusan]','$data[Kd_Bidang]','$data[Kd_Prog]','$data[Ket_Program]')";
	//$query2="insert into unit (Kd_Urusan,Kd_Bidang,Kd_Unit,Nm_Unit) values ('$data[Kd_Urusan]','$data[Kd_Bidang]','$data[Kd_Unit]','$data[Nm_Unit]')";
	//$query2="insert into sub_unit (Kd_Urusan,Kd_Bidang,Kd_Unit,Kd_Sub,Nm_Sub_Unit) values ('$data[Kd_Urusan]','$data[Kd_Bidang]','$data[Kd_Unit]','$data[Kd_Sub]','$data[Nm_Sub_Unit]')";
	//$query2="insert into ta_program (Tahun,Kd_Urusan,Kd_Bidang,Kd_Unit,Kd_Sub,Kd_Prog,ID_Prog,Ket_program,Kd_Urusan1,Kd_Bidang1) values ('$data[Tahun]','$data[Kd_Urusan]','$data[Kd_Bidang]','$data[Kd_Unit]','$data[Kd_Sub]','$data[Kd_Prog]','$data[ID_Prog]','$data[Ket_Program]','$data[Kd_Urusan1]','$data[Kd_Bidang1]')";
	//$query2="insert into ta_kegiatan (Kd_Urusan,Kd_Bidang,Kd_Unit,Kd_Sub,Kd_Prog,ID_Prog,Kd_Keg,Ket_Kegiatan) values ('$data[Kd_Urusan]','$data[Kd_Bidang]','$data[Kd_Unit]','$data[Kd_Sub]','$data[Kd_Prog]','$data[ID_Prog]','$data[Kd_Keg]','$data[Ket_Kegiatan]')";
	
	//$query2="insert into Ta_Indikator (Tahun,Kd_Urusan,Kd_Bidang,Kd_Unit,Kd_Sub,Kd_Prog,ID_Prog,Kd_Keg,Kd_Indikator,No_ID,Tolak_Ukur,Target_Angka,Target_Uraian) values ('$data[tahun]','$data[Kd_Urusan]','$data[Kd_Bidang]','$data[Kd_Unit]','$data[Kd_Sub]','$data[Kd_Prog]','$data[ID_Prog]','$data[Kd_Keg]','$data[Kd_Indikator]','$data[No_ID]','$data[Tolak_Ukur]',$data[Target_Angka],'$data[Target_Uraian]')";
	//$query2="insert into Ta_Capaian_Program (Tahun,Kd_Urusan,Kd_Bidang,Kd_Unit,Kd_Sub,Kd_Prog,ID_Prog,No_ID,Tolak_Ukur,Target_Angka,Target_Uraian,Tanggal_Terima,status) values ('$data[Tahun]','$data[Kd_Urusan]','$data[Kd_Bidang]','$data[Kd_Unit]','$data[Kd_Sub]','$data[Kd_Prog]','$data[ID_Prog]','$data[No_ID]','$data[Tolak_Ukur]','$data[Target_Angka]','$data[Target_Uraian]','$tanggal_terima','2')";
	echo $query2;
	$result2=mysql_query($query2);
	
	}
				

?>