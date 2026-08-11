  <!-- Navbar -->
  <?php 
session_start();
include "config.php";
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=laporan_survei.xls");
header("Pragma: no-cache");
header("Expires: 0");
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{
?>
    <table border="1">
        <thead>
            <tr> 
              <th>NO</th>
              <th>NAMA</th>
              <th>USIA</th>
              <th>JENIS KELAMIN</th>
              <th>PENDIDIKAN</th>
              <th>PEKERJAAN</th>
              <th>PEKERJAAN LAINNYA</th>
              <th>POLI</th>
              <th>U1</th>
              <th>U2</th>
              <th>U3</th>
              <th>U4</th>
              <th>U5</th>
              <th>U6</th>
              <th>U7</th>
              <th>U8</th>
              <th>U9</th>
            </tr>
        </thead>
        <tbody>
          <?php 
            $no=0;$u1=0;$u2=0;$u3=0;$u4=0;$u5=0;$u6=0;$u7=0;$u8=0;$u9=0;

            $a=mysqli_query($koneksi,"SELECT count(id) as jum from kuisioner");
            $aa=mysqli_fetch_array($a);

            $result=mysqli_query($koneksi,"SELECT * from kuisioner order by id asc");
            while ($data=mysqli_fetch_array($result))
            {
              $no=$no+1;
              $u1=$u1+$data['p1'];$u2=$u2+$data['p2'];$u3=$u3+$data['p3'];$u4=$u4+$data['p4'];$u5=$u5+$data['p5'];$u6=$u6+$data['p6'];$u7=$u7+$data['p7'];$u8=$u8+$data['p8'];$u9=$u9+$data['p9'];
            ?>
            <tr> 
              <td><?php echo $no; ?></td>
              <td><?php echo $data['nama']; ?></td>
              <td><?php echo $data['usia']; ?></td>
              <td>
                <?php
                  if($data['jk']==1){
                    echo "Laki-laki";
                  }
                  else if($data['jk']==2){
                    echo "Perempuan";
                  }
                ?>
              </td>
              <td>
                <?php
                  if($data['pd']==1){
                    echo "SD";
                  }
                  else if($data['pd']==2){
                    echo "SMP";
                  }
                  else if($data['pd']==3){
                    echo "SMA";
                  }
                  else if($data['pd']==4){
                    echo "Diploma";
                  }
                  else if($data['pd']==5){
                    echo "S1";
                  }
                  else if($data['pd']==6){
                    echo "S2";
                  }
                  else if($data['pd']==7){
                    echo "S3";
                  }
                ?>
              </td>
              <td>
              <?php
                  if($data['pk']==1){
                    echo "PNS";
                  }
                  else if($data['pk']==2){
                    echo "TNI";
                  }
                  else if($data['pk']==3){
                    echo "POLRI";
                  }
                  else if($data['pk']==4){
                    echo "Swasta";
                  }
                  else if($data['pk']==5){
                    echo "Wirausaha";
                  }
                  else if($data['pk']==6){
                    echo "Lainnya";
                  }
                ?>
              </td>
              <td><?php echo $data['lainnya']; ?></td>
              <td><?php echo $data['jenis']; ?></td>
              <td><?php echo $data['p1']; ?></td>
              <td><?php echo $data['p2']; ?></td>
              <td><?php echo $data['p3']; ?></td>
              <td><?php echo $data['p4']; ?></td>
              <td><?php echo $data['p5']; ?></td>
              <td><?php echo $data['p6']; ?></td>
              <td><?php echo $data['p7']; ?></td>
              <td><?php echo $data['p8']; ?></td>
              <td><?php echo $data['p9']; ?></td>
            </tr>
          <?php
          }
          ?>
            <tr>
              <td colspan="8">Nilai Unsur</td><td><?php echo $u1;?></td>
              <td><?php echo $u2;?></td><td><?php echo $u3;?></td>
              <td><?php echo $u4;?></td><td><?php echo $u5;?></td>
              <td><?php echo $u6;?></td><td><?php echo $u7;?></td>
              <td><?php echo $u8;?></td><td><?php echo $u9;?></td>
              <td></td>
            </tr>
            <tr>
              <td colspan="8">Nilai Rata-Rata Unsur</td><td><?php echo round($u1/$aa['jum'],2);?></td><td><?php echo round($u2/$aa['jum'],2);?></td><td><?php echo round($u3/$aa['jum'],2);?></td><td><?php echo round($u4/$aa['jum'],2);?></td><td><?php echo round($u5/$aa['jum'],2);?></td><td><?php echo round($u6/$aa['jum'],2);?></td><td><?php echo round($u7/$aa['jum'],2);?></td><td><?php echo round($u8/$aa['jum'],2);?></td><td><?php echo round($u9/$aa['jum'],2);?></td><td></td></tr>
                <?php 
                $i1=round($u1/$aa['jum']*0.11,4);
                $i2=round($u2/$aa['jum']*0.11,4);
                $i3=round($u3/$aa['jum']*0.11,4);
                $i4=round($u4/$aa['jum']*0.11,4);
                $i5=round($u5/$aa['jum']*0.11,4);
                $i6=round($u6/$aa['jum']*0.11,4);
                $i7=round($u7/$aa['jum']*0.11,4);
                $i8=round($u8/$aa['jum']*0.11,4);
                $i9=round($u9/$aa['jum']*0.11,4);

                $index=$i1+$i2+$i3+$i4+$i5+$i6+$i7+$i8+$i9;
                $ikm=$index * 25;

                if ($ikm >= 25 and $ikm <= 64.99)
                {
                  $mutu="D (Tidak Baik)";
                }else if ($ikm >= 65 and $ikm <=76.60 ){
                  $mutu="C (Kurang Baik)"; 
                }else if ($ikm >=76.61 and $ikm <= 88.30){
                  $mutu="B (Baik)";
                }else if ($ikm >=88.31 and $ikm <= 100){
                  $mutu="A (Sangat Baik)";
                }
                ?>
            <tr>
              <td colspan="8">Nilai Tertimbang Unsur</td>
              <td><?php echo $i1;?></td><td><?php echo $i2;?></td>
              <td><?php echo $i3;?></td><td><?php echo $i4;?></td>
              <td><?php echo $i5;?></td><td><?php echo $i6;?></td>
              <td><?php echo $i7;?></td><td><?php echo $i8;?></td>
              <td><?php echo $i9;?></td><td><?php echo $index;?></td>
            </tr>
            <tr>
              <td colspan="17"><b>Nilai IKM </b></td>
              <td><b><?php echo $ikm;?> </b></td>
            </tr>
            <tr>
              <td colspan="17"><b>Mutu Pelayanan </b></td>
              <td><b><?php echo $mutu;?> </b></td>
            </tr>
        </tbody>
        <tfoot>
            <tr> 
              <th>1</th>
              <th>2</th>
              <th>3</th>
              <th>4</th>
              <th>5</th>
              <th>6</th>
              <th>7</th>
              <th>8</th>
              <th>9</th>
              <th>10</th>
              <th>11</th>
              <th>12</th>
              <th>13</th>
              <th>14</th>
              <th>15</th>
              <th>16</th>
              <th>17</th>
              <th>18</th>
            </tr>
        </tfoot>              
    </table>
<?php
}else{
  include "index.php";
}
?>


