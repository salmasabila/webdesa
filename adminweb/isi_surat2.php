<?php
//session_start();
// if($_GET['maintenance']==1){

// }else{
// 	echo "<h1>Mohon Maaf Modul sedang dalam Perbaikan</h1>";
// 	return false;
// }
include "config.php";
if (!empty ($username) AND !empty ($pwd))
{
if(!empty($_REQUEST['idt'])){
	$idt = $_REQUEST['idt'];
	$filterting = "where id_tingkat = $idt";
}
$aksi = $_REQUEST['aksi'];
if(!empty($_REQUEST['id']))
	$id = $_REQUEST['id'];
?>
<!-- Calendar Dependency -->
<script language="JavaScript" src="style/javascript/mambojavascript.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" media="all" href="style/calendar-mos.css" title="green" />

<script type="text/javascript" src="style/javascript/calendar.js"></script>

<script type="text/javascript" src="style/javascript/calendar-en.js"></script>

<div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title"><?php echo$aksi;?>  - SURAT TUGAS dan SPPD</h3>

              </div>
            <!-- /.box-header -->
             <!-- /.box-header -->
            <div class="box-body">

<?php
$act=11;
$eee=mysql_fetch_array(mysql_query("select * from petugas where nip='$username' and pswed='$pwd'"));
		$level = $eee['level'];
		$id_ptgs = $eee['id'];
		if(($eee['kd_skpd'])!="-"){
			if(($eee['kd_skpd'])=="11"){
			$filter = "where (kd_skpd = $eee[kd_skpd] or kd_skpd='101' or kd_skpd='100') and";
			$filter3 = "where kd_skpd = $eee[kd_skpd]";
			}
			else{
				$filter = "where (kd_skpd = $eee[kd_skpd] or kd_skpd='100') and";
				$filter3 = "where kd_skpd = $eee[kd_skpd]";
			}
		}
		else{
			$filter = "where ";
		}

$sqlinstansi=mysql_fetch_array(mysql_query("select * from skpd where id_skpd=$eee[kd_skpd]"));
$kodeskpd = $sqlinstansi['kodeskpd'];
$namaskpd = $sqlinstansi['nama_skpd'];

function getRomawi($bln){
        	switch ($bln){
                    case 1:
                        return "I";
                        break;
                    case 2:
                        return "II";
                        break;
                    case 3:
                        return "III";
                        break;
                    case 4:
                        return "IV";
                        break;
                    case 5:
                        return "V";
                        break;
                    case 6:
                        return "VI";
                        break;
                    case 7:
                        return "VII";
                        break;
                    case 8:
                        return "VIII";
                        break;
                    case 9:
                        return "IX";
                        break;
                    case 10:
                        return "X";
                        break;
                    case 11:
                        return "XI";
                        break;
                    case 12:
                        return "XII";
                        break;
              }
       }


$bulan	= date('n');

$romawi = getRomawi($bulan);

$tahun=substr(date("Y"),0,4);

		?>
<form id="form_01" onsubmit="return form_valid(this)" action="isi_surat3.php" method="post" name="form1" class="form-horizontal">
					<?php
				    if ($aksi=="TAMBAH"){
					$rows[0]="";
					$rows[1]="";
					$rows[2]="";
					$rows[3]="";
					$rows[4]="";
					$rows[5]="";
					$rows[6]="";
					$rows[7]="";
					$rows[8]="";
					$rows[9]="";
					$rows[10]="";
					$rows[11]="";
					$rows[12]="";
					$rows[13]="";
					$rows[15]="";
					$rows[16]="";
					$rows[17]="";
					$rows[19]="";}
				elseif ($aksi=="EDIT"){
				    $query="select * from sppd where id=$id";
					$result=mysql_query($query);
					$rows=mysql_fetch_row($result);

					$bulan = date('n',strtotime($rows[19]));
					$romawi = getRomawi($bulan);

					$petugas = explode("-",$rows[5]);
				}
				elseif ($aksi=="COPY"){
				    $query="select * from sppd where id=$id";
					$result=mysql_query($query);
					$rows=mysql_fetch_row($result);

					$petugas = "";
					$rows[15]="";
				}
					include "droppetugas.php";


					print("<input name=\"kd_skpd\" type=\"hidden\" value=\"$eee[kd_skpd]\">");
					print("<input name=\"id\" type=\"hidden\" value=\"$rows[0]\">");
					print("<input name=\"aksi\" type=\"hidden\" value=\"$aksi\">");
					print("<input name=\"kirim\" type=\"hidden\" value='kirim'>");

					?>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Nomor</label>
					  <div class="col-sm-8">
					  	<?php
					  		if($_GET['idt']==1){
					  			$cd = 'DD';
					  		}

					  		if($_GET['idt']==2){
					  			$cd = 'LD';
					  		}

					  		if($_GET['idt']==12){
					  			$cd = 'LN';
					  		}
					  	?>
							<?php



							echo "094 / ";
							print("<input name=\"nomer\" type=\"text\" class=\"kanan\" value=\"$rows[15]\" size=\"5\">");
							echo " / ".$kodeskpd." / ".$cd." / ".$romawi." / ".$tahun;
							?>
						</div>
					</div>
                     <div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Tanggal Berangkat</label>
					  <div class="col-sm-8">
						<input name="tanggal_berangkat" type="text" id="tanggal_berangkat" size="10" value="<?php echo$rows[1];?>" required>
        <button  name="Button2" onclick="return showCalendar('tanggal_berangkat','dd-mm-yyyy');" /><img src="icons/b_calendar.png" height="15"></button>
		</div>
					</div>

					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Tanggal Pulang</label>
					  <div class="col-sm-8">
		<input name="tanggal_pulang" type="text" id="tanggal_pulang" size="10" value="<?php echo$rows[2];?>" required>
        <button  name="Button2" onclick="return showCalendar('tanggal_pulang','dd-mm-yyyy');" /><img src="icons/b_calendar.png" height="15"></button>
		</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Tingkat menurut peraturan perjalanan</label>
					  <div class="col-sm-8">
						<select name="tingkat">
								<?php

									$query2="select * from tingkat order by id_tingkat";
									$result2=mysql_query($query2);
									while ($row2=mysql_fetch_row($result2))
										{
										//if ($row[0]==$row2[0])
										if ($rows[3]==$row2[0] or $idt==$row2[0])
											print("<option value=\"$row2[0]\" selected>$row2[1]</option>");
										else
											print("<option value=\"$row2[0]\">$row2[1]</option>");
										}
								?>
								</select>
						</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Tujuan Daerah</label>
					  <div class="col-sm-8">
								<?php include "selectwil.php";
								//print("<input name=\"tujuan\" type=\"text\" class=\"kanan\" value=\"$rows[4]\" size=\"25\">"); ?>
						</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Alat angkut yang digunakan</label>
					  <div class="col-sm-8">
								<select name="alat" required>
								<?php
									print("<option value=\"0\">- Pilih Alat angkut -</option>");

									$query2="select * from alat order by id_alat";
									$result2=mysql_query($query2);
									while ($row2=mysql_fetch_row($result2))
										{
										//if ($row[0]==$row2[0])
										if ($rows[6]==$row2[0])
											print("<option value=\"$row2[0]\" selected>$row2[1]</option>");
										else
											print("<option value=\"$row2[0]\">$row2[1]</option>");
										}
								?>
								</select>
								</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Kode Anggaran</label>
					  <div class="col-sm-8">
					  <?php print("<input name=\"anggaran\" type=\"text\" class=\"kanan\" value=\"$rows[7]\" size=\"45\">"); ?>
							</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Maksud Perjalanan Dinas</label>
					  <div class="col-sm-8">
						<?php print("<textarea name=\"maksud\" class=\"kanan\" cols=60 rows=3 placeholder='Mengikuti atau Menghadiri' required>$rows[8]</textarea>"); ?>
						</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Dasar</label>
					  <div class="col-sm-8">
						<?php print("<textarea name=\"dasar\" class=\"kanan\"  cols=60 rows=3 >$rows[9]</textarea>"); ?>
						</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Waktu</label>
					  <div class="col-sm-8">
						<?php print("<input name=\"waktu\" type=\"text\" class=\"kanan\" value=\"$rows[10]\" size=\"25\" required>"); ?>
						</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Tempat Pertama</label>
					  <div class="col-sm-8">
						<?php print("<textarea name=\"tempat\" class=\"kanan\"  cols=60 rows=2 required>$rows[11]</textarea>"); ?>
						</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Tempat Kedua</label>
					  <div class="col-sm-8">
						<?php print("<textarea name=\"tempat2\" class=\"kanan\"  cols=60 rows=2>$rows[16]</textarea>"); ?>
						</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Tempat Ketiga</label>
					  <div class="col-sm-8">
						<?php print("<textarea name=\"tempat3\" class=\"kanan\"  cols=60 rows=2>$rows[17]</textarea>"); ?>
						</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Bidang</label>
					  <div class="col-sm-8">
						<select name="bidang">
								<?php
									print("<option value=\"\"> SEKERTARIAT </option>");

									$query3="select * from bidang $filter3 order by id";
									$result3=mysql_query($query3);
									while ($row3=mysql_fetch_row($result3))
										{
										if ($rows[18]==$row3[0])
											print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
										else
											print("<option value=\"$row3[0]\">$row3[1]</option>");
										}
								?>
								</select>
						</div>
					</div>
					<?php
					?>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Pejabat yang tanda tangan</label>
					  <div class="col-sm-8"><?php

					  //echo "select * from petugas $filter (jabatan='I' or jabatan='II' or jabatan='III') order by id";
					  ?>
								<select name="pejabat">
								<?php
									$a = 'Kecamatan';
									$b = 'Rumah';

									if (strpos($namaskpd, $a) !== false and ($eee['kd_skpd']<73)) {
										//$query3="select * from petugas $filter (jabatan='III' or jabatan='II' or pejabat_ttd <> '' or ket like 'sekretaris%%') order by id";
										$query3="select * from petugas where kd_skpd='$eee[kd_skpd]' and (jabatan='III' or jabatan='II' or pejabat_ttd <> '' or ket like 'sekretaris%%') order by id";
										$result3=mysql_query($query3);
										while ($row3=mysql_fetch_row($result3))
											{
											//if ($row[0]==$row2[0])
											if ($rows[13]==$row3[0])
												print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
											else
												print("<option value=\"$row3[0]\">$row3[1]</option>");
											}
											$query5="select * from petugas where id='2518' order by id";
											$result5=mysql_query($query5);
											while ($row5=mysql_fetch_row($result5))
												{
												//if ($row[0]==$row2[0])
												if ($rows[13]==$row5[0])
													print("<option value=\"$row5[0]\" selected>$row5[1]</option>");
												else
													print("<option value=\"$row5[0]\">$row5[1]</option>");
												}
										$query4="select * from petugas where id='33' order by id";
										$result4=mysql_query($query4);
										while ($row4=mysql_fetch_row($result4))
											{
											//if ($row[0]==$row2[0])
											if ($rows[13]==$row4[0])
												print("<option value=\"$row4[0]\" selected>$row4[1]</option>");
											else
												print("<option value=\"$row4[0]\">$row4[1]</option>");
											}
									}
									elseif (strpos($namaskpd, $b) !== false or strpos($namaskpd, "RSUD") !== false) {
										$query3="select * from petugas where kd_skpd='$eee[kd_skpd]' and (jabatan='III' or jabatan='II' or pejabat_ttd <> '' or ket like 'sekretaris%%') order by id";

										$result3=mysql_query($query3);
										while ($row3=mysql_fetch_row($result3))
											{
											//if ($row[0]==$row2[0])
											if ($rows[13]==$row3[0])
												print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
											else
												print("<option value=\"$row3[0]\">$row3[1]</option>");
											}

										$query4="select * from petugas where id='33' order by id";
										$result4=mysql_query($query4);
										while ($row4=mysql_fetch_row($result4))
											{
											//if ($row[0]==$row2[0])
											if ($rows[13]==$row4[0])
												print("<option value=\"$row4[0]\" selected>$row4[1]</option>");
											else
												print("<option value=\"$row4[0]\">$row4[1]</option>");
											}
									}
									elseif ($eee['kd_skpd']=='11') {
										$query3="select * from petugas where (kd_skpd='$eee[kd_skpd]' or kd_skpd='101') and (jabatan='III' or jabatan='II' or pejabat_ttd <> '' or ket like 'sekretaris%%')  order by id";
										$result3=mysql_query($query3);
										while ($row3=mysql_fetch_row($result3))
											{
											//if ($row[0]==$row2[0])
											if ($rows[13]==$row3[0])
												print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
											else
												print("<option value=\"$row3[0]\">$row3[1]</option>");
											}
										$query3="select * from petugas where id='33' order by id";
										$result3=mysql_query($query3);
										while ($row3=mysql_fetch_row($result3))
										{
										//if ($row[0]==$row2[0])
										if ($rows[13]==$row3[0])
											print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
										else
											print("<option value=\"$row3[0]\">$row3[1]</option>");
										}
									}

									elseif ($eee['kd_skpd']=='100') {
										//$query3="select * from petugas $filter (jabatan='III' or jabatan='II' or jabatan='I' or pejabat_ttd <> '' or ket like 'sekretaris%%')  order by id";
										$query3 = "select * from petugas where id=33 or id=838 or id=1331 or id=1403 or id=1522 or id=1523 or id=2556 or id=2520 or id=2519 or id=2518 order by id";

										$result3=mysql_query($query3);
										while ($row3=mysql_fetch_row($result3))
											{
											//if ($row[0]==$row2[0])
											if ($rows[13]==$row3[0])
												print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
											else
												print("<option value=\"$row3[0]\">$row3[1]</option>");
											}
									}
									elseif (strpos($namaskpd, "Sekretariat Daerah") !== false or strpos($namaskpd, "SEKRETARIAT DAERAH") !== false ) {
										$query3="select * from petugas $filter (jabatan='III' or jabatan='II' or pejabat_ttd <> '' or ket like 'sekretaris%%') order by id";
										$result3=mysql_query($query3);
										while ($row3=mysql_fetch_row($result3))
											{
											//if ($row[0]==$row2[0])
											if ($rows[13]==$row3[0])
												print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
											else
												print("<option value=\"$row3[0]\">$row3[1]</option>");
											}
									}
									elseif ($eee['kd_skpd']=='35') {
										$query3="select * from petugas where kd_skpd = $eee[kd_skpd] and (jabatan='III' or jabatan='II' or jabatan='I' or pejabat_ttd <> '' or ket like 'sekretaris%%')  order by id";
										$result3=mysql_query($query3);
										while ($row3=mysql_fetch_row($result3))
											{
											//if ($row[0]==$row2[0])
											if ($rows[13]==$row3[0])
												print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
											else
												print("<option value=\"$row3[0]\">$row3[1]</option>");
											}
										$query3="select * from petugas where id='33' order by id";
										$result3=mysql_query($query3);
										while ($row3=mysql_fetch_row($result3))
										{
										//if ($row[0]==$row2[0])
										if ($rows[13]==$row3[0])
											print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
										else
											print("<option value=\"$row3[0]\">$row3[1]</option>");
										}
									}
									elseif ($eee['kd_skpd']>=73 and $eee['kd_skpd']<=99) {
										$query3="select * from petugas where kd_skpd = $eee[kd_skpd] and (jabatan='IV' or pejabat_ttd <> '' or ket like 'sekretaris%%')  order by id";
										$result3=mysql_query($query3);
										while ($row3=mysql_fetch_row($result3))
											{
											//if ($row[0]==$row2[0])
											if ($rows[13]==$row3[0])
												print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
											else
												print("<option value=\"$row3[0]\">$row3[1]</option>");
											}
										$query3="select * from petugas where kd_skpd = '14' and (jabatan='II' or pejabat_ttd <> '' or ket like 'sekretaris%%') order by id";
										$result3=mysql_query($query3);
										while ($row3=mysql_fetch_row($result3))
										{
										//if ($row[0]==$row2[0])
										if ($rows[13]==$row3[0])
											print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
										else
											print("<option value=\"$row3[0]\">$row3[1]</option>");
										}
									}

									//if($eee['kd_skpd']=='17')
									else {
									$query3="select * from petugas where kd_skpd = $eee[kd_skpd] and (jabatan='II' or pejabat_ttd <> '' or ket like 'sekretaris%%') order by id";
									$result3=mysql_query($query3);
									while ($row3=mysql_fetch_row($result3))
										{
										//if ($row[0]==$row2[0])
										if ($rows[13]==$row3[0])
											print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
										else
											print("<option value=\"$row3[0]\">$row3[1]</option>");
										}
										$query5="select * from petugas where id='2518' or id='2519' or id='2520' order by id";
										$result5=mysql_query($query5);
										while ($row5=mysql_fetch_row($result5))
											{
											//if ($row[0]==$row2[0])
											if ($rows[13]==$row5[0])
												print("<option value=\"$row5[0]\" selected>$row5[1]</option>");
											else
												print("<option value=\"$row5[0]\">$row5[1]</option>");
											}
									$query3="select * from petugas where id='33' order by id";
									$result3=mysql_query($query3);
									while ($row3=mysql_fetch_row($result3))
										{
										//if ($row[0]==$row2[0])
										if ($rows[13]==$row3[0])
											print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
										else
											print("<option value=\"$row3[0]\">$row3[1]</option>");
										}
									}
									/*else{
									$query3="select * from petugas $filter (jabatan='II' or pejabat_ttd <> '' or ket like 'sekretaris%%') order by id";
									$result3=mysql_query($query3);
									while ($row3=mysql_fetch_row($result3))
										{
										//if ($row[0]==$row2[0])
										if ($rows[13]==$row3[0])
											print("<option value=\"$row3[0]\" selected>$row3[1]</option>");
										else
											print("<option value=\"$row3[0]\">$row3[1]</option>");
										}
									}*/
								?>
								</select>
								<?php
//								echo $query3;
								?>
						</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label">Tanggal Pembuatan Surat</label>
					  <div class="col-sm-8">
					  <?php
					  $cekcetak="select * from jabatanttd where kd_sppd = '$rows[0]' and kd_petugas = '$rows[13]'";
						$rowcetak = mysql_fetch_array(mysql_query($cekcetak));
					  ?>
					  <input name="tanggal_surat" type="text" id="tanggal_surat" size="10" value="<?php echo $rows[19]; ?>" required>
						<?php
						//if(!empty($rowcetak['id'])){
							//echo " readonly > ";
						//}
						//else{
						?><button  name="Button2" onclick="return showCalendar('tanggal_surat','dd-mm-yyyy');" /><img src="icons/b_calendar.png" height="15"></button>
					<?php
							//		}
					?>
					</div>
					</div>
					<div class="form-group">
					  <label for="inputEmail3" class="col-sm-4 control-label"></label>
					  <div class="col-sm-8">&nbsp;

<button onclick="check_petugas()" type="button" id="submit3" ><img src="icons/save_f2.png" height="15">&nbsp;<?php
if($aksi=="EDIT")
	echo "Update";
else
	echo "Proses";
?>&nbsp;</button>
									</div>
					</div>
                        </form>
                        
<?php
if($aksi=="EDIT"){
?>
<div class="form-group">
	<label for="inputEmail3" class="col-sm-4 control-label"></label>
		<div class="col-sm-8">
<script language="javascript">

function open_stugas()
{
   window.open("cetakstugas.php?id=<?php echo $id;?>");

   return false;
}
function open_sppd()
{
   window.open("cetaksppd.php?id=<?php echo $id;?>");

   return false;
}

</script>

<input type="button" onclick="return open_stugas();" value="Cetak Surat Tugas" />&ensp;
<input type="button" onclick="return open_sppd();" value="Cetak SPPD" />
		</div>
</div>
<?php
}
?>
<br><br>
<a href="?modul=isi_surat&idt=<?php echo $idt;?>" ><button><img src="icons/restore_f2.png" height="15">&nbsp;Kembali&nbsp;</button></a>
</div></div>
<script>


function form_valid(theForm){
	alert('OKE');
	return false;
	// var tgl_berangkat = document.forms["form1"]["tanggal_berangkat"].value;
	// var tgl_pulang = document.forms["form1"]["tanggal_pulang"].value;
	// var petugass = $("[name='petugas[]']").map(function(){
	// 	return $(this).val();
	// }).get();

	// check_petugas();
	// return(false);





	// for (i = 0; i < petugass.length; i++) {



			// <?php
			// $cari = mysql_query("select id,tgl_berangkat,tgl_kembali,kd_petugas from sppd");


			// while ($carii=mysql_fetch_array($cari)){
			// 	if(empty($id) or $aksi=="COPY"){
			// 		$apetugas = explode("-",$carii['kd_petugas']);



			// 		for ($i = 0; $i < count($apetugas); $i++){

			// 			$ceknama = mysql_fetch_array(mysql_query("select * from petugas where id='$apetugas[$i]'"));
			// 			if($ceknama['nip']=="")
			// 				$nipp ="n";
			// 			else
			// 				$nipp = $ceknama['nip'];
			// 			?>
			// 			var petugassplt = petugass[i].split("|");

			// 			if((petugassplt[1]=="<?php echo $nipp;?>" && petugassplt[1]!="" && petugassplt[1]!="-" ) || (petugassplt[2]=="<?php echo $ceknama['nama'];?>")){
			// 					var startdate = "<?php echo $carii['tgl_berangkat']; ?>";
			// 					var enddate = "<?php echo $carii['tgl_kembali']; ?>";
			// 					var namaptg = "<?php echo $ceknama['nama']; ?>";



			// 					if((tgl_berangkat >= startdate && tgl_berangkat <= enddate) || (startdate >= tgl_berangkat && startdate <= tgl_pulang)){

			// 						alert("Tanggal "+tgl_berangkat+" SPPD an "+namaptg+" Sudah ada!");
			// 						alert("Tanggal "+tgl_berangkat+'==>'+startdate+"\n"+enddate);
			// 						alert("Tanggal "+tgl_pulang+'==>'+startdate+"\n"+enddate);
			// 						theForm.tanggal_berangkat.focus();
			// 						return(false);
			// 					}
			// 				}
			// 		<?php
			// 		}
			// 	}
		 //  }
			?>
		}
	// }
</script>
<?php
}
else
{
include "dulu.php";
}
?>



<script>
	var aksi = '<?= $_GET['aksi']; ?>';

	<?php if(!empty($_GET['id'])){ ?>
			var id_sppd = <?= $_GET['id']; ?>;
	<?php } ?>
	window.onload = function(){
		document.getElementById('tesButton').disabled = false;

		
	}

	function check_petugas(){
		var formdata = new FormData();

		var tgl_berangkat = document.forms["form1"]["tanggal_berangkat"].value;
		var tgl_pulang = document.forms["form1"]["tanggal_pulang"].value;
		var petugass = $("[name='petugas[]']").map(function(){
			return $(this).val();
		}).get();

		var petugas = [];

		petugass.forEach(function(item,index){
			var pp = item.split('|');

			petugas.push(pp[0]);
		});

		formdata.append("type","check");
		<?php if(!empty($_GET['id'])){ ?>
			formdata.append("id_sppd",id_sppd);
		<?php } ?>
		formdata.append("aksi",aksi);
		formdata.append("start",tgl_berangkat);
		formdata.append("end",tgl_pulang);
		formdata.append("id",petugas);

		var xhttp = new XMLHttpRequest();
		xhttp.onreadystatechange = function() {
			if (this.readyState == 4 && this.status == 200) {
			  var res = JSON.parse(this.responseText);

			  if(res.status=='success'){
			  	if(res.code==1){
			  		alert('Tanggal tersebut sudah digunakan petugas terkait.');
			  	}else{
			  		document.getElementById("form_01").submit();
			  	}
			  }
			}
		};
		xhttp.open("POST", "helper.php", true);
		xhttp.send(formdata);
	}

</script>
