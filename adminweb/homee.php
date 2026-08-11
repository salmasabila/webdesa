<?php
include "config.php";
include "lib/fs_kalender.php";
     session_start();
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{
  ?>
  <center>ADMIN SITEPLAN</center>
            <div class="table-responsive">
<?php
//if ($kd_petugas)
$perintah="select * from data_covid";
$hasil=mysql_query($perintah);
echo("<table align=center id='example1' class='table table-bordered table-striped' style='font-size:90%;'>");
echo("<thead><tr>
<th bgcolor='#3c8dbc' height=25 width=5%><center><b>No</b></center></th>
<th bgcolor='#3c8dbc' width=10%><center><b>KECAMATAN</b></center></th>
<th bgcolor='#3c8dbc' width=10%><center><b>PP</b></center></th>
<th bgcolor='#3c8dbc' width=10%><center><b>ODP</b></center></th>
<th bgcolor='#3c8dbc' width=15%><center><b>PDP</b></center></th>
<th bgcolor='#3c8dbc' width=20%><center><b>POSITIF COVID</b></center></th>
<th bgcolor='#3c8dbc' width=10%><center><b>SEMBUH</b></center></th>
<th bgcolor='#3c8dbc' width=10%><center><b>MENINGGAL</b></center></th>
<th bgcolor='#3c8dbc' width=15%><center><b>EDIT</b></center></th>
<th bgcolor='#3c8dbc' width=10%><center><b>HAPUS</b></center></th>
</tr></thead>");

$no=0;
while ($row=mysql_fetch_array($hasil))
{

  $query="SELECT * from kecamatan where id_kecamatan='$row[kecamatan]'";
  $result=mysql_query($query);
  $data=mysql_fetch_array($result);

$ubah="<a href='isi_surat2.php?aksi=EDIT&id=$row[kecamatan]'><img src=icons/text.gif border=0 alt=Edit></a>";
$hps="<a href='isi_surat3.php?aksi=HAPUS&id=$row[kecamatan]&idt=$idt' onclick='return checkDelete()'><img src=icons/delete20.gif border=0 alt=Hapus></a>";

        $no++;
         
echo " <tr bgcolor='#eeeeee' onMouseOver=[style.background='#ffffcc'] onMouseOut=[style.background='#eeeeee']>";

?>
<td><?php echo $no;?></td>
<td><?php echo $data['nama_kecamatan'];?></td>
<td><?php echo $row['pp'];?></td>
<td><?php echo $row['odp'];?></td>
<td><?php echo $row['pdp'];?></td>
<td><?php echo $row['covid'];?></td>
<td><?php echo $row['sembuh'];?></td>
<td><?php echo $row['meninggal'];?></td>
<td><?php echo $ubah;?></td>
<td><?php echo $hps;?></td>
</tr>
<?php
}
?>
</table>

</div>
<center><a href="logout.php"><button>LOGOUT</button></a></center>
<?php
}
else
{
//include "dulu.php";
  echo "cesss";
}
?>
