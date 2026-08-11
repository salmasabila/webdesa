<?php 
include "config.php";
 
					$result=mysqli_query($koneksi,"SELECT * from koordinat_desa");
					while ($data=mysqli_fetch_array($result))
					{

						$query="update desa2 set lat='$data[lat]',lon='$data[lon]' where nama_desa='$data[nama]'";
        
        if (mysqli_query($koneksi,$query))
        {

		echo "ok";
	    }else{
	    	echo "GAGAL".$query;
	    }
					}
?>