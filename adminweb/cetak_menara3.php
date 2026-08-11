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
                 <th>ID BILLING</th>
              <th>SKRD</th>
             
             
              
              
            </tr>
          </thead>
          <tbody>
            <?php
            $tahun=date('Y');
				
            $no=0;
         
           
          
      
      $noxx=0;       
					$result=mysqli_query($koneksi,"SELECT * from menara where id_perusahaan='$_REQUEST[id]' order by id asc");
					while ($data=mysqli_fetch_array($result))
					{
 $no=$no+1;
            
        $resultx=mysqli_query($koneksi,"SELECT * from perusahaan where id='$data[id_perusahaan]'");
          $datax=mysqli_fetch_array($resultx);
          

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

					$jum=$jum+$ddd[tagihan];
					?>
          <tr>
              <td><?php echo $no; ?></td>
              <td><?php echo $data[alamat]; ?> <?php echo $bbb[nama_desa]; ?> <?php echo $aaa[nama_kecamatan]; ?></td>
              <td> <?php echo $bbb[nama_desa]; ?></td>
               <td> <?php echo $aaa[nama_kecamatan]; ?></td>

              <td > <?php echo $ccc[nama]; ?></td>
               <td><?php echo $data[tinggi];?></td>
               <td>'<?php echo $data[lat];?></td>
               <td>'<?php echo $data[lon];?></td>
              <td align="left"><?php echo $data[site_id]; ?></td>
              <td align="left"><?php echo $data[site_name]; ?></td>
               <td align="left"><?php echo $data[tipe_site]; ?></td>
               <td align="left"><?php echo $data[jenis_menara]; ?></td>
               <td align="left"><?php echo $data[sub_zona]; ?></td>
               <td align="left">'<?php echo $ddd[billing]; ?></td>
                <td align="left">'<?php echo pecahan($ddd[tagihan]); ?></td>
                
             
             
            </tr>
            <?php
			}
      ?>
      <tr><td colspan="14"><?php echo pecahan($jum)?></td></tr>
      <?php
      function pecahan($uang)
{
$pjg=strlen($uang);
if ($pjg<=3)
$pecahan=$uang;
elseif ($pjg<=6)
$pecahan=substr($uang,0,$pjg-3).",".substr($uang,$pjg-3,3);
elseif ($pjg<=9)
$pecahan=substr($uang,0,$pjg-6).",".substr($uang,$pjg-6,3).",".substr($uang,$pjg-3,3);
elseif ($pjg<=12)
$pecahan=substr($uang,0,$pjg-9).",".substr($uang,$pjg-9,3).",".substr($uang,$pjg-6,3).",".substr($uang,$pjg-3,3);
else 
$pecahan=substr($uang,0,$pjg-12).",".substr($uang,$pjg-12,3).",".substr($uang,$pjg-9,3).",".substr($uang,$pjg-6,3).",".substr($uang,$pjg-3,3);
return $pecahan;
}
			?>
          </tbody>
        
        </table>
