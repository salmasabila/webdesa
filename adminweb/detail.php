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
				</a>
		       </li>
				<li class="active">Kegiatan</li>
				      

			</ol>
		</div><!--/.row-->
		
		<div class="row">
			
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
<?php
$query2="SELECT * from Ta_Kegiatan where Kd_Urusan=$_REQUEST[kd_ur] and Kd_Bidang=$_REQUEST[kd_bid] and Kd_Unit=$_REQUEST[kd_un] and Kd_Sub=$_REQUEST[kd_sub] and Kd_Prog=$_REQUEST[kd_prog] and Kd_Keg=$_REQUEST[kd_keg] and ID_Prog=$_REQUEST[id_prog] and Tahun='$_SESSION[tahun]'";
$result2=mssql_query($query2);
$data2=mssql_fetch_array($result2);
?>
<table>
<tr><td>Kode Rekening</td><td>:</td><td><?php echo "$_REQUEST[kd_ur].$_REQUEST[kd_bid].$_REQUEST[kd_un].$_REQUEST[kd_sub].$_REQUEST[kd_prog].$_REQUEST[kd_keg]";?></td></tr>
<tr><td>Nama Kegiatan</td><td>:</td><td><?php echo $data2[Ket_Kegiatan];?></td></tr>
<tr><td>Pagu Anggaran</td><td>:</td><td><?php 
					$xz="SELECT sum(Total) AS Pagu from Ta_Belanja_Rinc_Sub where Kd_Urusan=$data2[Kd_Urusan] and Kd_Bidang=$data2[Kd_Bidang] and Kd_Unit=$data2[Kd_Unit] and Kd_Sub=$data2[Kd_Sub] and Kd_Prog=$data2[Kd_Prog] and ID_Prog=$data2[ID_Prog] and Kd_Keg=$data2[Kd_Keg]  and Tahun='$_SESSION[tahun]'";
					$xxz=mssql_query($xz);
					$xxz1=mssql_fetch_array($xxz);

echo pecahan($xxz1[Pagu]);  ?></td></tr>
<tr><td valign="top">Sumber Dana</td><td>:</td><td><?php 
					$x="SELECT b.Nm_Sumber from Ta_Belanja a,Ref_Sumber_Dana b  where a.Kd_Urusan=$data2[Kd_Urusan] and a.Kd_Bidang=$data2[Kd_Bidang] and a.Kd_Unit=$data2[Kd_Unit] and a.Kd_Sub=$data2[Kd_Sub] and a.Kd_Prog=$data2[Kd_Prog] and a.ID_Prog=$data2[ID_Prog] and a.Kd_Keg=$data2[Kd_Keg]  and a.Tahun='$_SESSION[tahun]' and a.Kd_Sumber=b.Kd_Sumber";
					$xx=mssql_query($x);
					$xx1=mssql_fetch_array($xx);

echo $xx1[Nm_Sumber];?></td></tr>
<tr><td valign="top">Nilai Kontrak</td><td>:</td><td>
</td></tr>
</table>
                <div class="table-responsive">

                  <table class="table table-bordered" id="datable">
                    <thead >
                      <tr> 
                        <th>NO</th>
						<th>KODE REKENING</th>
                        <th>KETERANGAN</th>
                        <th>JUMLAH</th>
                        <th>SATUAN</th>
                        <th>NILAI</th>
                        <th>TOTAL</th>
                        <th>REALISASI</th>
						<th>MONEV</th>
                      </tr>
					  <tr>
                    </thead>
                    <tbody>
					<?php
					$no=0;
					$query="SELECT * from Ta_Belanja_Rinc where Kd_Urusan=$data2[Kd_Urusan] and Kd_Bidang=$data2[Kd_Bidang] and Kd_Unit=$data2[Kd_Unit] and Kd_Sub=$data2[Kd_Sub] and Kd_Prog=$data2[Kd_Prog] and ID_Prog=$data2[ID_Prog] and Kd_Keg=$data2[Kd_Keg]  and Tahun='$_SESSION[tahun]'";
					$result=mssql_query($query);
					while ($data=mssql_fetch_array($result))
					{
					$no=$no+1;
					?>
					<tr bgcolor="#33CCFF">
                        <td><strong><?php echo $no;?></strong>
						</td>
                        <td><strong>
<?php echo "$data[Kd_Rek_1].$data[Kd_Rek_2].$data[Kd_Rek_3].$data[Kd_Rek_4].$data[Kd_Rek_5].$data[No_Rinc]";?></strong>	</td>
                        <td><strong>
						<?php echo $data[Keterangan];?></strong></td>
						<td>
						</td>
                        <td>
						</td>
                        <td>
						</td>
                        <td><strong><?php
					$query4="SELECT sum(Total) AS Total2 from Ta_Belanja_Rinc_Sub where Kd_Urusan=$data[Kd_Urusan] and Kd_Bidang=$data[Kd_Bidang] and Kd_Unit=$data[Kd_Unit] and Kd_Sub=$data[Kd_Sub] and Kd_Prog=$data[Kd_Prog] and ID_Prog=$data[ID_Prog] and Kd_Keg=$data[Kd_Keg] and Kd_Keg=$data[Kd_Keg] and Kd_Rek_1=$data[Kd_Rek_1] and Kd_Rek_2=$data[Kd_Rek_2] and Kd_Rek_3=$data[Kd_Rek_3] and Kd_Rek_4=$data[Kd_Rek_4] and Kd_Rek_5=$data[Kd_Rek_5] and No_Rinc=$data[No_Rinc]  and Tahun='$_SESSION[tahun]' ";
					$result4=mssql_query($query4);
					$data4=mssql_fetch_array($result4);
					 echo pecahan($data4[Total2]);
					 ?></strong>
						</td>
						<td>
						<?php
					$x3="SELECT  Nilai from Ta_SPM_Rinc where Kd_Urusan=$data[Kd_Urusan] and Kd_Bidang=$data[Kd_Bidang] and Kd_Unit=$data[Kd_Unit] and Kd_Sub=$data[Kd_Sub] and Kd_Prog=$data[Kd_Prog] and ID_Prog=$data[ID_Prog] and Kd_Keg=$data[Kd_Keg] and Kd_Rek_1=$data[Kd_Rek_1] and Kd_Rek_2=$data[Kd_Rek_2] and Kd_Rek_3=$data[Kd_Rek_3] and Kd_Rek_4=$data[Kd_Rek_4] and Kd_Rek_5=$data[Kd_Rek_5] and No_ID=$data[No_Rinc]  and Tahun='$_SESSION[tahun]'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$angka3=pecahan($xx13[Nilai]);
					echo $angka3;
						?>
						</td>
						<td>
						</td>
						</tr>
						<?php
					$query3="SELECT * from Ta_Belanja_Rinc_Sub where Kd_Urusan=$data[Kd_Urusan] and Kd_Bidang=$data[Kd_Bidang] and Kd_Unit=$data[Kd_Unit] and Kd_Sub=$data[Kd_Sub] and Kd_Prog=$data[Kd_Prog] and ID_Prog=$data[ID_Prog] and Kd_Keg=$data[Kd_Keg] and Kd_Keg=$data[Kd_Keg] and Kd_Rek_1=$data[Kd_Rek_1] and Kd_Rek_2=$data[Kd_Rek_2] and Kd_Rek_3=$data[Kd_Rek_3] and Kd_Rek_4=$data[Kd_Rek_4] and Kd_Rek_5=$data[Kd_Rek_5] and No_Rinc=$data[No_Rinc]  and Tahun='$_SESSION[tahun]'";
					$result3=mssql_query($query3);
					while ($data3=mssql_fetch_array($result3))
					{
						?>
					<tr>
                        <td>
						</td>
                        <td>
<?php echo "$data3[Kd_Rek_1].$data3[Kd_Rek_2].$data3[Kd_Rek_3].$data3[Kd_Rek_4].$data3[Kd_Rek_5].$data3[No_Rinc].$data3[No_ID]";?>	</td>
                        <td>
						<?php echo $data3[Keterangan];?></td>
						<td><?php echo $data3[Jml_Satuan];?>
						</td>
                        <td><?php echo $data3[Satuan123];?>
						</td>
                        <td><?php echo pecahan($data3[Nilai_Rp]);?>
						</td>
                        <td><?php echo pecahan($data3[Total]);?>
						</td>
						<td>
						</td>
                        <td>
						<?php
						$query5="SELECT id_monev,ID_Prog from monev_rinc where Kd_Urusan=$data3[Kd_Urusan] and Kd_Bidang=$data3[Kd_Bidang] and Kd_Unit=$data3[Kd_Unit] and Kd_Sub=$data3[Kd_Sub] and Kd_Prog=$data3[Kd_Prog] and Kd_Keg=$data3[Kd_Keg] and ID_Prog=$data3[ID_Prog] and Kd_Rek_1=$data3[Kd_Rek_1] and Kd_Rek_2=$data3[Kd_Rek_2] and Kd_Rek_3=$data3[Kd_Rek_3] and Kd_Rek_4=$data3[Kd_Rek_4] and Kd_Rek_5=$data3[Kd_Rek_5] and No_Rinc=$data3[No_Rinc] and No_ID=$data3[No_ID] and tahun=$_SESSION[tahun]";
						$result5=mysql_query($query5);
						$data5=mysql_fetch_array($result5);
						
						if ($data5[ID_Prog]){
						?> 
						<a href="edit_rinc.php?id_monev=<?php echo $data5[id_monev];?>"><button  class="btn edit"><i class="icon-edit"></i></button></a></td><?php }else{ ?>
						<a href="monev_rinc.php?kd_ur=<?php echo $data3[Kd_Urusan];?>&kd_bid=<?php echo $data3[Kd_Bidang];?>&kd_un=<?php echo $data3[Kd_Unit];?>&kd_sub=<?php echo $data3[Kd_Sub];?>&kd_prog=<?php echo $data3[Kd_Prog];?>&kd_keg=<?php echo $data3[Kd_Keg];?>&id_prog=<?php echo $data3[ID_Prog];?>&kd_rek_1=<?php echo $data3[Kd_Rek_1];?>&kd_rek_2=<?php echo $data3[Kd_Rek_2];?>&kd_rek_3=<?php echo $data3[Kd_Rek_3];?>&kd_rek_4=<?php echo $data3[Kd_Rek_4];?>&kd_rek_5=<?php echo $data3[Kd_Rek_5];?>&no_rinc=<?php echo $data3[No_Rinc];?>&no_id=<?php echo $data3[No_ID];?>"><button  class="btn edit"><i class="icon-book"></i></button></a>
                                                 <?php } ?></td>
						</tr>
						<?php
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
	
  $(function () {
    $('#datable2').DataTable()
    $('#datable2').DataTable({
      'paging'      : false,
      'lengthChange': false,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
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
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>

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
