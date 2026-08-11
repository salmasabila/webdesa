<?php
include "config.php";
include('lib/fs_kalender.php');
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=laporan_view.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

 <table border="1">
          <thead>
            <tr><th colspan="13" align="center">DAFTAR MENARA TELEKOMUNIKASI                  
</th></tr>
<tr><th colspan="13" align="center">KABUPATEN SRAGEN                  
                  
</th></tr>
<tr><th colspan="13" align="center"></th></tr>
            <tr> 
              <th>NO</th>
              <th>LOKASI</th>
               <th>DESA</th>
              <th>KECAMATAN</th>
              <th>PELAKSANA/ PEMILIK</th>
                <th>TINGGI</th>
                <th>LAT</th>
                <th>LON</th>
              <th>SITE ID</th>
              <th>SITE NAME</th>
               <th>SITE TIPE</th>
                <th>JML<br> KAKI</th>
                <th>KETERANGAN</th>
             
             
             
              
              
            </tr>
          </thead>
          <tbody>
            <?php
            $tahun=date('Y');
				
            $no=0;
         
           
          
     $result2=mysqli_query($koneksi,"SELECT * from menara where id_perusahaan='12' order by id asc");
          while ($data2=mysqli_fetch_array($result2))
          { 
       $no=$no+1;  

					$result=mysqli_query($koneksi,"SELECT * from transaksi where id_menara = '$data2[id]' and id_perusahaan='12' order by id asc");
					$data=mysqli_fetch_array($result);
					
            
       
          

          $a="SELECT * from kecamatan where id_kecamatan='$data2[desa]'";
          $aa=mysqli_query($koneksi,$a);
          $aaa=mysqli_fetch_array($aa);

          $b="SELECT * from desa where id_desa='$data2[kecamatan]'";
          $bb=mysqli_query($koneksi,$b);
          $bbb=mysqli_fetch_array($bb);

          $c="SELECT * from perusahaan where id='$data2[id_perusahaan]'";
          $cc=mysqli_query($koneksi,$c);
          $ccc=mysqli_fetch_array($cc);



					
					?>
          <tr>
              <td><?php echo $no; ?></td>
              <td><?php echo $data2[alamat]; ?> <?php echo $bbb[nama_desa]; ?> <?php echo $aaa[nama_kecamatan]; ?></td>
              <td> <?php echo $bbb[nama_desa]; ?></td>
               <td> <?php echo $aaa[nama_kecamatan]; ?></td>

              <td > <?php echo $ccc[nama]; ?></td>
               <td><?php echo $data2[tinggi];?> - <?php echo $data[id_menara]; ?></td>
               <td>'<?php echo $data2[lat];?></td>
               <td>'<?php echo $data2[lon];?></td>
              <td align="left"><?php echo $data2[site_id]; ?></td>
              <td align="left"><?php echo $data2[site_name]; ?></td>
               <td align="left"><?php echo $data2[tipe_site]; ?></td>
               <td align="left"><?php echo $data2[jenis_menara]; ?></td>
            <td align="left"><?php echo $data2[sub_zona]; ?> </td>
              
                
             
             
            </tr>
            <?php
			}
    
  
			?>
          </tbody>
        
        </table>