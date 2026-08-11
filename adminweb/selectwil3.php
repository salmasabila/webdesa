<html>
<head>

	<!-- Load librari/plugin jquery nya -->
	<script src="js/jquery.min.js" type="text/javascript"></script>
	
	<!-- Load File javascript config.js -->
	<script src="js/config.js" type="text/javascript"></script>
</head>
<body>
	
	<table cellpadding="8">
		<tr>
			
			<?php
			include "config.php";
			$wil = $datax[kecamatan];
			
			
		
			?>

			
			<td width=10></td>
			<td>
				<select name="kecamatan" id="kecamatan" style="width: 200px;">
					<option value="">Pilih</option>
				<?php if(!empty($wil)){
					$kec = mysqli_fetch_array(mysqli_query($koneksi,"select * from kecamatan where id_kecamatan = '$wil'"));
						echo "<option value='$kec[id_kecamatan]' selected>$kec[nama_kecamatan]</option>";
				}else{
					$sql = mysqli_query($koneksi,"SELECT * FROM kecamatan where id_kota_fk='3314'");
					while($data = mysqli_fetch_array($sql)){ // Ambil semua data dari hasil eksekusi $sql
						echo "<option value='".$data['id_kecamatan']."'>".$data['nama_kecamatan']."</option>"; 
					}
				}
				?>
					
				</select>

				<div id="loading2" style="margin-top: 15px;">
					<img src="images/loading.gif" width="18"> <small>Loading...</small>
				</div>
			
			</td><td width=10></td>
			
			
		</tr>
	</table>
</body>
</html>

