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
            <tr> 
              <th>NO</th>
              <th>NAMA PERUSAHAAN</th>
                <th>ID BILLING</th>
              <th>NOMOR</th>
              <th>SITE ID</th>
              <th>SITE NAME</th>
              <th>DUKUH</th>
             
              <th>DESA</th>
              <th>KECAMATAN</th>
               <th>CETAK SSRD</th>
              
              
            </tr>
          </thead>
          <tbody>
            <?php
            $tahun=date('Y');
				

          $resultx=mysqli_query($koneksi,"SELECT * from perusahaan order by id asc");
          while ($datax=mysqli_fetch_array($resultx))
          {
            $idp=sprintf("%03d", $datax[id]);
            $no="21014025".$idp;
      
      $noxx=0;       
					$result=mysqli_query($koneksi,"SELECT * from menara where id_perusahaan='$datax[id]' order by id asc");
					while ($data=mysqli_fetch_array($result))
					{
  $noxx=$noxx+1;
            $nox=sprintf("%03d", $datax[id]);
            $noxx=sprintf("%04d", $noxx);
            $id_biling="21014025".$nox."".$noxx;

          $a="SELECT * from kecamatan where id_kecamatan='$data[desa]'";
          $aa=mysqli_query($koneksi,$a);
          $aaa=mysqli_fetch_array($aa);

          $b="SELECT * from desa where id_desa='$data[kecamatan]'";
          $bb=mysqli_query($koneksi,$b);
          $bbb=mysqli_fetch_array($bb);

          $c="SELECT * from perusahaan where id='$data[id_perusahaan]'";
          $cc=mysqli_query($koneksi,$c);
          $ccc=mysqli_fetch_array($cc);

          $d="SELECT * from transaksi where id_menara='$data[id]' and tahun='$tahun'";
          $dd=mysqli_query($koneksi,$d);
          $ddd=mysqli_fetch_array($dd);

					
					?>
          <tr>
              <td>'<?php echo $no; ?></td>
              <td > <?php echo $ccc[nama]; ?></td>
               <td>'<?php echo $id_biling; ?></td>
              <td><?php echo $data[nomor]; ?></td>
              <td align="left"><?php echo $data[site_id]; ?></td>
              <td align="left"><?php echo $data[site_name]; ?></td>
              <td><?php echo $data[alamat]; ?></td>
            
              <td> <?php echo $bbb[nama_desa]; ?></td>
               <td> <?php echo $aaa[nama_kecamatan]; ?></td>

                
             
             
            </tr>
            <?php
			}
    }
			?>
          </tbody>
        
        </table>