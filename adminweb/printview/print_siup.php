<html>
<head>
<title>Laporan Perizinan</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" type="text/css" href="style.css" />
</head>
<body>
<h2 align="center">Preview Data Siup</h2>
<?php include "../config.php"; ?>
<a href="javascript:;" ><img src="excel-icon.jpeg" width="18" height="18" border="0" onClick="window.open('./excel/export_excel.php','scrollwindow','top=200,left=300,width=800,height=500');"></a>

<table class="datatable">
<tr>
	<th>No</th>
    <th>Nama Pemohon</th>
    <th>Nama Perusahaan</th>
    <th>Nomor Izin</th>
    <th>Jenis Barang 2</th>
    <th>Jenis Barang 3</th>
</tr>

<?php
$query=mysql_query("SELECT data_siup.*, registrasi.*, pemohon.*, perusahaan.*
FROM data_siup 
INNER JOIN registrasi ON data_siup.id_reg=registrasi.id_reg 
INNER JOIN pemohon ON data_siup.id_reg=pemohon.id_pemohon
INNER JOIN perusahaan ON data_siup.id_reg=perusahaan.id_perusahaan
order by NoSK");
while($row=mysql_fetch_array($query))

{

?>
    <tr>
    	<td><?php echo $c=$c+1;?></td>
        <td><?php echo $row['nama_pemohon'];?></td>
        <td><?php echo $row['nama_perusahaan'];?></td>
        <td><?php echo $row['NoSK'];?></td>
        <td><?php echo $row['Jenisbarangdaganganutama1'];?></td>
        <td><?php echo $row['Jenisbarangdaganganutama3'];?></td>
    </tr>
    <?php
}
?>

</table>

</body>
</html>