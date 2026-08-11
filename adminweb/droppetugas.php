<!DOCTYPE html>
<?php
include "config.php";



		if($eee['kd_skpd']!="-"){
			$filter2 = "and kd_skpd = $eee[kd_skpd]";
		}
		else{
			$filter2 = "";
		}
?>
<html>
 <head>
 
 </head>
 <body>
 <div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Nama Pegawai</label>
					  <div class="col-sm-8">
     <select id="petugas" name="petugas[]" multiple class="form-control" required>
	 <?php 
	 if ($_REQUEST[aksi]=="EDIT"){
	    $data="select * from sppd where id=$id";
		$hsldata=mysql_query($data);
		$rowdata=mysql_fetch_row($hsldata);
		$petugas = explode("-",$rowdata[5]);
		foreach($petugas as $ptgs){
			$query="select * from petugas where level!=0 $filter2 and id = $ptgs order by nama asc";
					$hasil=mysql_query($query);
					$row=mysql_fetch_row($hasil);
					$fptgs = $fptgs." and id<>$ptgs";
	?>
      <option value="<?php echo $row[0]; ?>"
	  <?php 
			  echo "selected";
	  ?>
	  >
	  <?php echo $row[1]; ?></option>
	<?php
		}
	 }
	
	
		if($level==0){
			$query="select * from petugas where level!=0 $filter2 $fptgs order by nama asc";
		}
		else{
			$query="select * from petugas where level!=0 $filter2 and id=$id_ptgs order by nama asc";
		}
					$hasil=mysql_query($query);
					while ($row=mysql_fetch_row($hasil))
					{
	 ?>
      <option value="<?php echo $row[0]."|".$row[2]."|".$row[1]; ?>"
	  ><?php echo $row[1]; ?></option>
	<?php
					}
	?>
	  </select>
</div></div> </body>
</html>

