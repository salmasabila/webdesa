<?php 
session_start();
include "koneksi.php";
include "koneksi2.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[pengguna]) AND !empty ($_SESSION[password]))
{
include "atas.php";
?>

					<li class="dropdown"><a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
						<em class="fa fa-bell"></em><span class="label label-info"></span>
					</a>
						<ul class="dropdown-menu dropdown-alerts">
							<li><a href="#">
								<div><em class="fa fa-envelope"></em> 1 New Message
									<span class="pull-right text-muted small">3 mins ago</span></div>
							</a></li>
							<li class="divider"></li>
							<li><a href="#">
								<div><em class="fa fa-heart"></em> 12 New Likes
									<span class="pull-right text-muted small">4 mins ago</span></div>
							</a></li>
							<li class="divider"></li>
							<li><a href="#">
								<div><em class="fa fa-user"></em> 5 New Followers
									<span class="pull-right text-muted small">4 mins ago</span></div>
							</a></li>
						</ul>
					</li>
				</ul>
			</div>
		</div><!-- /.container-fluid -->
	</nav>
	<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
		<div class="profile-sidebar">
			<div class="profile-usertitle">
				<div class="profile-usertitle-name"><?php echo $_SESSION['nama_unit'];?></div>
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
				<li class="active">Dashboard</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			
    <div class="col-lg-12"> 
      <h1 class="page-header">INPUT</h1>
    </div>
		</div><!--/.row-->
      <!-- /.panel-->
      <div class="panel panel-default"> 
        <div class="panel-heading">Monev</div>
        <div class="panel-body"> <div class="col-md-6"> 
          <form role="form">
            <div class="form-group"> 
              <label>Kode Urusan</label> 
              <input class="form-control" name="kd_urusan" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_ur];?>">
              <label>Kode Bidang</label>
              <input class="form-control" name="kd_bidang" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_bid];?>">
              <label>Kode Unit</label>
              <input class="form-control" name="kd_unit" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_un];?>">
              <label>Kode Sub Unit</label>
              <input class="form-control" name="kd_sub" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_sub];?>">
              <label>Kode Program</label>
              <input class="form-control" name="kd_prog" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_prog];?>">
              <label>Kode Kegiatan</label>
              <input class="form-control" name="kd_keg" placeholder="Placeholder" value="<?php echo $_REQUEST[kd_keg];?>">
              <label>Realisasi Fisik</label>
              <input class="form-control" name="fisik" placeholder="Placeholder" value="">
            
              <label>Korelasi dengan tujuh skala prioritas program bupati wakil bupati sragen 
              </label>
			  <select class="form-control" name="korelasi">
			  <option value="1">1</option>
			  <option value="2">1</option>
			  <option value="3">1</option>
			  <option value="4">1</option>
			  <option value="5">1</option>
			  <option value="6">1</option>
			  <option value="7">1</option>
			  </select>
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
              <input type="file" name="foto0">
            </div>
            <div class="form-group"> 
              <label>Foto 30 %</label>
              <input type="file" name="foto3">
            </div>
            <div class="form-group"> 
              <label>Foto 100 %</label>
              <input type="file" name="foto100">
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