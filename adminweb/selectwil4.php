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
			$wil2 = $datax[kelurahan];
			
			
		
			?>

			<td>
				<select name="kecamatan" id="kecamatan" style="width: 200px;" required>
				<option value="">Pilih</option>
				<?php 
				
					$sql = mysqli_query($koneksi,"SELECT * FROM kecamatan where id_kota_fk='3314'");
					while($data = mysqli_fetch_array($sql)){ // Ambil semua data dari hasil eksekusi $sql
						echo "<option value='".$data['id_kecamatan']."'>".$data['nama_kecamatan']."</option>"; 
				
				}
				if(!empty($wil)){
					$prov = mysqli_fetch_array(mysqli_query($koneksi,"select * from kecamatan where id_kecamatan = '$wil'"));
						echo "<option value='$prov[id_kecamatan]' selected>$prov[nama_kecamatan]</option>";
				}
				?>
					
				</select>

				
			</td>
			
			
			<td width=10></td>
			<td>
				<select name="desa" id="desa" style="width: 150px;">
				<?php if(!empty($wil2)){
					$desa = mysqli_fetch_array(mysqli_query($koneksi,"select * from desa where id_desa = '$wil2'"));
						echo "<option value='$desa[id_desa]' selected>$desa[nama_desa]</option>";
				}
				?>
					<option value="">Pilih</option>
				</select>
				<div id="loading3" style="margin-top: 15px;">
					<img src="images/loading.gif" width="18"> <small>Loading...</small>
				</div>
			</td>
			
		</tr>
	</table>
</body>
</html>

