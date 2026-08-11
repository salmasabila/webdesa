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
		?>
	</div><!--/.sidebar-->
		
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
		<div class="row">
			<ol class="breadcrumb">
				<li><a href="#">
					<em class="fa fa-home"></em>
				</a></li>
				<li class="active"><?php echo 'Selamat Datang'.' '.$_SESSION['nama_unit'];?></li>
			</ol>
		</div><!--/.row-->
				
		<div class="row">
<ol class="breadcrumb">
				<li><a href="#">
					<em class="fa fa-home"></em>
				</a></li>	
GRAFIK REALISASI ANGGARAN PER BULAN TAHUN ANGGARAN <?php echo $_SESSION[tahun]; ?>
</ol>
      </div>
    </div>
                <div style="width: 800px;margin: 0px auto;">
		<canvas id="myChart"></canvas>
	</div>
		</div><!--/.row-->		

		<!--/.main-->
	<script src="bower_components/jquery/dist/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="bower_components/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Morris.js charts -->
<script src="bower_components/raphael/raphael.min.js"></script>
<script src="bower_components/morris.js/morris.min.js"></script>
<!-- Sparkline -->
<script src="bower_components/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
<!-- jvectormap -->
<script src="plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<!-- jQuery Knob Chart -->
<script src="bower_components/jquery-knob/dist/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="bower_components/moment/min/moment.min.js"></script>
<script src="bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- datepicker -->
<script src="bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- Slimscroll -->
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<script type="text/javascript" src="js/Chart.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
    <script>
		var ctx = document.getElementById("myChart").getContext('2d');
		var myChart = new Chart(ctx, {
			type: 'bar',
			data: {
				labels: ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "Nopember", "Desember"],
				datasets: [{
					label: 'Rupiah',
					data: [
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='01' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]' ";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='02' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					, 
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='03' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='04' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='05' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					, 
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='06' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='07' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='08' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='09' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='10' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='11' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='12' and a.Kd_Urusan=$_SESSION[Kd_Urusan] and a.Kd_Bidang=$_SESSION[Kd_Bidang] and a.Kd_Unit=$_SESSION[Kd_Uning] and a.Kd_Sub=$_SESSION[Kd_Sub] and YEAR(b.Tgl_SP2D)='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai];
					echo round($jumlah,2);
					?>
					],
					backgroundColor: [
					'rgba(255, 99, 132, 0.2)',
					'rgba(54, 162, 235, 0.2)',
					'rgba(255, 206, 86, 0.2)',
					'rgba(75, 192, 192, 0.2)',
					'rgba(153, 102, 255, 0.2)',
					'rgba(153, 102, 255, 0.2)',
					'rgba(15, 102, 255, 0.2)',
					'rgba(153, 102, 255, 0.2)',
					'rgba(189, 192, 255, 0.2)',
					'rgba(177, 102, 93, 0.2)',
					'rgba(102, 99, 66, 0.2)',
					'rgba(255, 159, 64, 0.2)'
					],
					borderColor: [
					'rgba(255,99,132,1)',
					'rgba(54, 162, 235, 1)',
					'rgba(255, 206, 86, 1)',
					'rgba(75, 192, 192, 1)',
					'rgba(153, 102, 255, 1)',
					'rgba(66, 102, 200, 1)',
					'rgba(153, 102, 198, 1)',
					'rgba(153, 206, 44, 1)',
					'rgba(56, 102, 77, 1)',
					'rgba(255, 99, 132, 1)',
					'rgba(153, 233, 255, 1)',
					'rgba(255, 159, 64, 1)'
					],
					borderWidth: 1
				}]
			},
			options: {
				scales: {
					yAxes: [{
						ticks: {
							beginAtZero:true
						}
					}]
				}
			}
		});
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
