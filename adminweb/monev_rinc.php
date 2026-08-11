<?php 
session_start();
include "koneksi.php";
include "koneksi2.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[pengguna]) AND !empty ($_SESSION[password]))
{
include "atas.php";

?>

					
			</div>
		</div><!-- /.container-fluid -->
	</nav>
	<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
		<div class="profile-sidebar">
			<div class="profile-usertitle">
				<div class="profile-usertitle-name"></div>
				<div class="profile-usertitle-status"><span class="indicator label-success"></span>Online</div>
			</div>
			<div class="clear"></div>
		</div>
		<div class="divider"></div>
		
		<?php
		include "menu.php";
		
						$query5="SELECT * from monev where id_monev='$_REQUEST[id_monev]'";
						$result5=mysql_query($query5);
						$data5=mysql_fetch_array($result5);
		
		?>
	</div><!--/.sidebar-->
		
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
		<div class="row">
			<ol class="breadcrumb">
				<li><a href="#">
					<em class="fa fa-home"></em>
				</a></li>
				<li class="active">Input</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			
    <div class="col-lg-12"> 
      <h1 class="page-header">INPUT</h1>
    </div>
		</div><!--/.row-->
      <!-- /.panel-->
      <div class="panel panel-default"> 
        <div class="panel-heading">Monev </div>
        <div class="panel-body"> <div class="col-md-6"> 
          <form action="p_insert_monev_rinc.php" method="POST" enctype="multipart/form-data">
            <div class="form-group"> 
              <label>Kode Urusan</label> 
              <input class="form-control" name="kd_urusan" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_ur];?>" readonly>
              <label>Kode Bidang</label>
              <input class="form-control" name="kd_bidang" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_bid];?>" readonly>
              <label>Kode Unit</label>
              <input class="form-control" name="kd_unit" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_un];?>" readonly>
              <label>Kode Sub Unit</label>
              <input class="form-control" name="kd_sub" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_sub];?>" readonly>
              <label>Kode Program</label>
              <input class="form-control" name="kd_prog" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_prog];?>" readonly>
              <label>Kode Kegiatan</label>
              <input class="form-control" name="kd_keg" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_keg];?>" readonly>
              <label>ID_Prog</label>
              <input class="form-control" name="id_prog" placeholder="Placeholder" value="<?php echo $_REQUEST[id_prog];?>" readonly>
              <label>Kode Rekening 1</label>
              <input class="form-control" name="kd_rek_1" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_rek_1];?>" readonly>
              <label>Kode Rekening 2</label>
              <input class="form-control" name="kd_rek_2" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_rek_2];?>" readonly>
              <label>Kode Rekening 3</label>
              <input class="form-control" name="kd_rek_3" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_rek_3];?>" readonly>
              <label>Kode Rekening 4</label>
              <input class="form-control" name="kd_rek_4" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_rek_4];?>" readonly>
              <label>Kode Rekening 5</label>
              <input class="form-control" name="kd_rek_5" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_rek_5];?>" readonly>
              <label>Nomor Rincian</label>
              <input class="form-control" name="no_rinc" placeholder="Placeholder" value="<?php echo $_REQUEST[no_rinc];?>" readonly>
              <label>Nomor ID</label>
              <input class="form-control" name="no_id" placeholder="Placeholder" value="<?php echo $_REQUEST[no_id];?>" readonly>
              
			  <label>Realisasi Fisik</label>
              <input class="form-control" name="fisik"  value="<?php echo $data5[realisasi_fisik];?>">
			  <label>Target Fisik</label>
              <input class="form-control" name="target"  value="<?php echo $data5[target_fisik];?>">
              <label>Korelasi dengan tujuh skala prioritas program bupati wakil bupati sragen 
              </label>
			  <?php
			  if ($data5[korelasi]==1)
			  $a1="selected";
			  elseif ($data5[korelasi]==2)
			  $a2="selected";
			  elseif ($data5[korelasi]==3)
			  $a3="selected";
			  elseif ($data5[korelasi]==4)
			  $a4="selected";
			  elseif ($data5[korelasi]==5)
			  $a5="selected";
			  elseif ($data5[korelasi]==6)
			  $a6="selected";
			  elseif ($data5[korelasi]==7)
			  $a7="selected";
			  ?>
			  <select class="form-control" name="korelasi">
			  <option value="1" <?php echo $a1 ?>>1. Pembangunan Infrastuktur menyeluruh dan berkualitas</option>
			  <option value="2" <?php echo $a2 ?>>2. Menjadikan Desa sebagai Basis Pembangunan</option>
			  <option value="3" <?php echo $a3 ?>>3. Sekolah Gratis SD sampai dengan SMA dan Anggaran Pelatihan Guru 1 Milyar per Tahun</option>
			  <option value="4" <?php echo $a4 ?>>4. Meningkatkan Kualitas dan mendekatkan Pelayanan Kesehatan dengan mendirikan 3 Rumah Sakit Tipe "D"</option>
			  <option value="5" <?php echo $a5 ?>>5. Memberdayakan UMKM dan menciptakan 25 Ribu Lapangan Kerja Baru</option>
			  <option value="6" <?php echo $a6 ?>>6. Perbaikan Kesejahteraan Pegawai baik di Lingkungan Pemerintah maupun Swasta</option>
			  <option value="7" <?php echo $a7 ?>>7. Pemberdayaan Perempuan dengan Pelatihan Ketrampilan</option>
			  </select>
            </div>
            <div class="form-group"> 
              <label>Nilai Kontrak</label>
              <input type="text" name="nilai_kontrak" class="form-control" >
            </div>
            <div class="form-group"> 
              <label>Perusahaan</label>
              <input type="text" name="perusahaan" class="form-control" >
            </div>
            <div class="form-group"> 
              <label>Jangka Waktu</label>
              <input type="text" name="jangka_waktu" class="form-control" >
            </div>
            <div class="form-group"> 
              <label>Permasalahan</label>
              <textarea name="permasalahan" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group"> 
              <label>Tindak Lanjut</label>
              <textarea name="tinjut" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group"> 
              <label>Dampak</label>
              <textarea name="dampak" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group"> 
              <label>Foto 0 %</label>
              <input name="foto0" type="file" id="foto0">
			  
            </div>
            <div class="form-group"> 
              <label>Foto 30 %</label>
              <input name="foto3" type="file" id="foto3">
			  
            </div>
            <div class="form-group"> 
              <label>Foto 100 %</label>
              <input name="foto100" type="file" id="foto100" >
			  
              <label>Sumber Dana  
              </label>
			  <select class="form-control" name="kd_sumber">
			  <?php
			  if ($_REQUEST[kd_sumber]=="")
			$query="SELECT * from Ref_Sumber_Dana";
			else
			$query="SELECT * from Ref_Sumber_Dana where Kd_Sumber='$_REQUEST[kd_sumber]'";
			$result=mssql_query($query);
			while ($data=mssql_fetch_array($result))
			{
			  ?>
			  <option value="<?php echo $data[Kd_Sumber];?>"><?php echo $data[Nm_Sumber];?></option>
			  <?php
			  }
			  ?>
			  </select>
            </div>
              <button type="submit" class="btn btn-primary">Simpan</button>
              <button type="reset" class="btn btn-default">Reset</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- /.panel-->
			</div><!-- /.col-->
			
  <div class="col-sm-12"> 
    <p class="back-link">Dinas Komunikasi dan Informatika 2018</a></p>
  </div>
		</div><!-- /.row -->
	</div>	<!--/.main-->
        <script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
        <script>window.jQuery || document.write('<script src="assets/js/vendor/jquery-1.10.1.min.js"><\/script>')</script>

        <!--
        <script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
        <script>window.jQuery.ui || document.write('<script src="assets/js/vendor/jquery-ui-1.10.0.custom.min.js"><\/script>')</script>
        -->

        <script src="assets/js/vendor/bootstrap.min.js"></script>

        <script type="text/javascript" src="assets/js/lib/jquery.tablesorter.min.js"></script>
        <script type="text/javascript" src="assets/js/lib/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="assets/js/lib/DT_bootstrap.js"></script>
        <script src="assets/js/lib/responsive-tables.js"></script>
        <script type="text/javascript">
            $(function() {
                metisTable();
            });
        </script>
        <script type="text/javascript" src="assets/js/main.js"></script>
        
        
        <script type="text/javascript" src="assets/js/style-switcher.js"></script>

	<script>
		window.onload = function () {
	var chart1 = document.getElementById("line-chart").getContext("2d");
	window.myLine = new Chart(chart1).Line(lineChartData, {
	responsive: true,
	scaleLineColor: "rgba(0,0,0,.2)",
	scaleGridLineColor: "rgba(0,0,0,.05)",
	scaleFontColor: "#c5c7cc"
	});
};
	</script>
<?php 
}
else
{
include "index.php";
}
function pecahan($uang)
{
$pjg=strlen($uang);
if ($pjg<=3)
$pecahan=$uang;
elseif ($pjg<=6)
$pecahan=substr($uang,0,$pjg-3).",".substr($uang,$pjg-3,3);
elseif ($pjg<=9)
$pecahan=substr($uang,0,$pjg-6).",".substr($uang,$pjg-6,3).",".substr($uang,$pjg-3,3);
else
$pecahan=substr($uang,0,$pjg-9).",".substr($uang,$pjg-9,3).",".substr($uang,$pjg-6,3).",".substr($uang,$pjg-3,3);
return $pecahan;
}
?>		
</body>
</html>