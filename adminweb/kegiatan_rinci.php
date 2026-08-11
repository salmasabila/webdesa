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
				<li class="active">Kegiatan</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			
    <div class="col-lg-12"> 
      <h1 class="page-header">Kegiatan</h1>
    </div>
		</div><!--/.row-->
		 
                <div class="container-fluid outer">
                    <div class="row-fluid">
                        <!-- .inner -->
                        <div class="span12 inner">
                            <!--Begin Datatables-->
                            <div class="row-fluid">
                                <div class="span12">
<div class="box"> <header> 
                <div class="icons"><i class="icon-edit"></i></div>
                <h5>Kegiatan</h5>
                <div class="toolbar"> <a href="#actionTable" data-toggle="collapse" class="accordion-toggle minimize-box"> 
                  <i class="icon-chevron-up"></i> </a> </div>
                </header> 
                <div class="table-responsive">
                  <table class="table table-bordered" id="datable">
                    <thead>
                      <tr> 
                        <th rowspan="2">NO</th>
						<th rowspan="2">KODE REKENING</th>
                        <th rowspan="2">NAMA KEGIATAN</th>
                        <th>SUMBER DANA</th>
                        <th colspan="2">NILAI ANNGGARAN</th>
                        <th colspan="4">REALISASI KEUANGAN</th>
						<th rowspan="2">ACTION</th>
                      </tr>
					  <tr>
                        <th>(Tulis Salah Satu)</th>
                        <th>PAGU</th>
                        <th>NILAI KONTRAK</th>
						<th>SPMU</th>
						<th>%</th>
						<th>SPJ</th>
						<th>%</th>
					  </tr>
                    </thead>
                    <tbody>
					<?php
					$no=0;
					$query="SELECT * from Ta_Program where Kd_Urusan=$_SESSION[Kd_Urusan] and Kd_Bidang=$_SESSION[Kd_Bidang] and Kd_Unit=$_SESSION[Kd_Uning] and Kd_Sub=$_SESSION[Kd_Sub] and Tahun=2018";
					$result=mssql_query($query);
					while ($data=mssql_fetch_array($result))
					{
					$no=$no+1;
					?>
					<tr bgcolor="#33CCFF"><td><?php echo "$no"; ?></td>
                    <td><strong><?php echo "$data[Kd_Urusan]$data[Kd_Bidang]$data[Kd_Unit]$data[Kd_Sub]$data[Kd_Prog]";?></td>
					</strong><td colspan="9"><strong>
					<?php echo "$data[Ket_Program]";?></strong>
					</td></tr>
					<?php
					$nox=0;
					$query2="SELECT * from Ta_Kegiatan where Kd_Urusan=$_SESSION[Kd_Urusan] and Kd_Bidang=$_SESSION[Kd_Bidang] and Kd_Unit=$_SESSION[Kd_Uning] and Kd_Sub=$_SESSION[Kd_Sub] and Kd_Prog=$data[Kd_Prog] and Tahun=2018";
					$result2=mssql_query($query2);
					while ($data2=mssql_fetch_array($result2))
					{
					$nox=$nox+1;
					$x="SELECT * from Ref_Sumber_Dana where Kd_Sumber='$data2[Kd_Sumber]'";
					$xx=mssql_query($x);
					$xx1=mssql_fetch_array($xx);
					?>
                      <tr bgcolor="#FFCC66"> 
                        <td><?php echo $nox;?></td>
                        <td><?php echo "$data2[Kd_Urusan]$data2[Kd_Bidang]$data2[Kd_Unit]$data2[Kd_Sub]$data2[Kd_Prog]$data2[Kd_Keg]";?></td>
                        <td><?php echo "$data2[Ket_Kegiatan]"; ?></td>
                        <td><?php echo "$xx1[Nm_Sumber]"; ?></td>
						<td align="left" colspan="8"><?php $angka=pecahan($data2[Pagu_Anggaran]); echo "$angka"; ?></td>
						</tr>
					   <?php
					$x3="SELECT  Nilai from Ta_SPM_Rinc where Kd_Urusan=$_SESSION[Kd_Urusan] and Kd_Bidang=$_SESSION[Kd_Bidang] and Kd_Unit=$_SESSION[Kd_Uning] and Kd_Sub=$_SESSION[Kd_Sub] and Kd_Prog=$data2[Kd_Prog] and Kd_Keg=$data2[Kd_Keg]and ID_Prog=$data2[ID_Prog]";
					$xx3=mssql_query($x3);
					while ($xx13=mssql_fetch_array($xx3))
					{
					   ?>
					   <tr><td colspan="5"></td>
						<td>
						<?php
					$x2="SELECT  Nilai from Ta_Kontrak where Kd_Urusan=$_SESSION[Kd_Urusan] and Kd_Bidang=$_SESSION[Kd_Bidang] and Kd_Unit=$_SESSION[Kd_Uning] and Kd_Sub=$_SESSION[Kd_Sub] and Kd_Prog=$data2[Kd_Prog] and Kd_Keg=$data2[Kd_Keg] and ID_Prog=$data2[ID_Prog]";
					$xx2=mssql_query($x2);
					$xx12=mssql_fetch_array($xx2);
					$angka2=pecahan($xx12[Nilai]);
					echo $angka2;
						?>
						</td>
						<td>
						<?php
					$angka3=pecahan($xx13[Nilai]);
					echo $angka3;
						?>
						</td>
						<td>-</td>
						<td>
						<?php
					$x4="SELECT  Nilai from Ta_SPJ_Rinc where Kd_Urusan=$_SESSION[Kd_Urusan] and Kd_Bidang=$_SESSION[Kd_Bidang] and Kd_Unit=$_SESSION[Kd_Uning] and Kd_Sub=$_SESSION[Kd_Sub] and Kd_Prog=$data2[Kd_Prog] and Kd_Keg=$data2[Kd_Keg] and ID_Prog=$data2[ID_Prog]";
					$xx4=mssql_query($x4);
					$xx14=mssql_fetch_array($xx4);
					$angka4=pecahan($xx14[Nilai]);
					echo $angka4;
						?>
						</td>
						<td>-</td>
                        <td> <a href="monev.php?kd_ur=<?php echo $data2[Kd_Urusan];?>&kd_bid=<?php echo $data2[Kd_Bidang];?>&kd_un=<?php echo $data2[Kd_Unit];?>&kd_sub=<?php echo $data2[Kd_Sub];?>&kd_prog=<?php echo $data2[Kd_Prog];?>&kd_keg=<?php echo $data2[Kd_Keg];?>&id_prog=<?php echo $data2[ID_Prog];?>&kd_sumber=<?php echo $data2[Kd_Sumber];?>"><button  class="btn edit"><i class="icon-edit"></i></button></a>
                          <button class="btn btn-danger remove" data-toggle="confirmation"><i class="icon-remove"></i></button></td>
                      </tr>
					  <?php
					  }
					  }
					  }
					 ?>
                    </tbody>
                  </table>
                </div>
              </div>
                             
                           
							<hr>
                            <!-- .row-fluid -->
                            <div class="row-fluid">
                                <!-- .span12 -->
                                <div class="span12">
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
