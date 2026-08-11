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
			$wil3 = $datax[propinsi];
			$wil4 = $datax[kabupaten];
			
		
			?>

			<td>
				<select name="provinsi" id="provinsi" style="width: 200px;" required>
				<option value="">Pilih</option>
				<?php 
				
					$sql = mysqli_query($koneksi,"SELECT * FROM provinsi ORDER BY provinsi");
					while($data = mysqli_fetch_array($sql)){ // Ambil semua data dari hasil eksekusi $sql
						echo "<option value='".$data['id_provinsi']."'>".$data['provinsi']."</option>"; 
				
				}
				if(!empty($wil3)){
					$prov = mysqli_fetch_array(mysqli_query($koneksi,"select * from provinsi where id_provinsi = '$wil3'"));
						echo "<option value='$prov[id_provinsi]' selected>$prov[provinsi]</option>";
				}
				?>
					
				</select>

				
			</td>
			


			<td>
				<select name="kota" id="kota" style="width: 200px;" required>
				<option value="">Pilih</option>
				<?php 
				
				if(!empty($wil4)){
					$kota = mysqli_fetch_array(mysqli_query($koneksi,"select * from kota where id_kota = '$wil4'"));
						echo "<option value='$kota[id_kota]' selected>$kota[nama_kota]</option>";
				}
				?>
					
				</select>

				<div id="loading" style="margin-top: 15px;">
					<img src="images/loading.gif" width="18"> <small>Loading...</small>
				</div>
			</td>
			<td width=10></td>
			<td>
				<select name="kecamatan" id="kecamatan" style="width: 200px;">
				<?php if(!empty($wil)){
					$kec = mysqli_fetch_array(mysqli_query($koneksi,"select * from kecamatan where id_kecamatan = '$wil'"));
						echo "<option value='$kec[id_kecamatan]' selected>$kec[nama_kecamatan]</option>";
				}
				?>
					<option value="">Pilih</option>
				</select>

				<div id="loading2" style="margin-top: 15px;">
					<img src="images/loading.gif" width="18"> <small>Loading...</small>
				</div>
			
			</td><td width=10></td>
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

