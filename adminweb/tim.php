<?php 
include "koneksi.php";
include "koneksi2.php";
include('lib/fs_kalender.php');
$tgl=date('Y-m-d');
$bulan=substr($tgl,5,2);
//$tahun=substr($tgl,0,4);
$tahunx="2020";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Belanja Perangkat Daerah</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
  <link href="css/fonts.css" rel="stylesheet" type="text/css">
  <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link href="assets/css/keen-static.css" rel="stylesheet" type='text/css' />
  <link href="assets/css/keen-dashboards.css" rel="stylesheet" type='text/css' />


  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-blue sidebar-mini">

            <div class="alert alert-info alert-dismissible"> 
    <div class="container">

      <header class="navbar navbar-static">
        <div class="navbar-header">
		<img src="css/logo.png" width="175" height="80">
        </div>
		<?php include"nav.php"; ?>
      </header>
	  </div>
	  </div>
  <div class="box"> 
<div class="box-body">


</div>

	  <div class="table-responsive">
<br>
<br>

<header> 
    <h5>BELANJA SKPD APBD <?php echo $tahunx; ?> <b> 
      <?php
					$xz2="SELECT sum(Total) AS Pagu2 from Ta_Belanja_Rinc_Sub where Tahun='$tahunx'";
					$xxz2=mssql_query($xz2);
					$xxz12=mssql_fetch_array($xxz2);
					$total=number_format($xxz12[Pagu2],2,',','.');
					echo $total;
			 ?>
      </b> REALISASI<b> 
      <?php  
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and YEAR(b.Tgl_SP2D)='$tahunx' ";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$nilai=number_format($xx13[Nilai],2,',','.');
					echo $nilai;
                                        if ($xxz12[Pagu2]!=0)
					$persen=($xx13[Nilai]/$xxz12[Pagu2])*100;
                                        else
                                        $persen=0;
					?>
      </b> PERSENTASE <b> 
      <?php
					
					echo round($persen,2);
			  ?>
      %</b> </h5>
    <div class="toolbar"> 
      
    <div class="btn-group"> <a href="#borderedTable" data-toggle="collapse" class="btn btn-default btn-sm minimize-box"> 
      <i class="fa fa-angle-up"></i> </a> <a class="btn btn-danger btn-sm close-box"><i class="fa fa-times"></i></a> 
    </div>
    </div>
    </header> 
    <div style="overflow-x:auto;">
      <table class="table table-bordered responsive-table">
        <thead>
          <tr> 
            <th>NO</th>
            <th>SKPD</th>
            <th>BELANJA TIDAK LANGSUNG</th>
            <th>REALISASI BELANJA TIDAK LANGSUNG</th>
            <th>PERSENTASE</th>
            <th>BELANJA  LANGSUNG</th>
            <th>REALISASI BELANJA  LANGSUNG</th>
            <th>PERSENTASE</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=0;
	$query="SELECT * from pengguna";
	$result=mysql_query($query);
	while ($data=mysql_fetch_array($result))
	{
	$no=$no+1;
				  ?>
          <tr> 
            <td> 
              <?php echo $no;?>
            </td>
            <td> 
              <?php echo $data[nama_unit] ?>
            </td>
            <td> 
              <?php 
	$xz="SELECT sum(Total) AS Pagu from Ta_Belanja_Rinc_Sub where Kd_Urusan=$data[Kd_Urusan] and Kd_Bidang=$data[Kd_Bidang] and Kd_Unit=$data[Kd_Unit] and Kd_Sub=$data[Kd_Sub] and Kd_Rek_1=5 and Kd_Rek_2=1 and Tahun='$tahunx'";
	$xxz=mssql_query($xz);
	$xxz1=mssql_fetch_array($xxz);
	echo pecahan($xxz1[Pagu]);
			 ?>
            </td>
            <td> 
              <?php
	$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.Kd_Urusan=$data[Kd_Urusan] and a.Kd_Bidang=$data[Kd_Bidang] and a.Kd_Unit=$data[Kd_Unit] and a.Kd_Sub=$data[Kd_Sub] and a.Kd_Rek_1=5 and a.Kd_Rek_2=1 and a.No_SPM=b.No_SPM and YEAR(b.Tgl_SP2D)='$tahunx' ";
	$xx3=mssql_query($x3);
	$xx13=mssql_fetch_array($xx3);
	echo pecahan($xx13[Nilai]);
					  ?>
            </td>
            <td> 
              <?php
			  if ($xxz1[Pagu]!=0 ){
	$persen=($xx13[Nilai]/$xxz1[Pagu])*100;
					echo round($persen,2);} else { 
					echo "0";}
	?>
              % </td>
            <td> 
              <?php 
	$xz="SELECT sum(Total) AS Pagu from Ta_Belanja_Rinc_Sub where Kd_Urusan=$data[Kd_Urusan] and Kd_Bidang=$data[Kd_Bidang] and Kd_Unit=$data[Kd_Unit] and Kd_Sub=$data[Kd_Sub] and Kd_Rek_1=5 and Kd_Rek_2=2 and Tahun='$tahunx'";
	$xxz=mssql_query($xz);
	$xxz1=mssql_fetch_array($xxz);
	echo pecahan($xxz1[Pagu]);
					  ?>
            </td>
            <td> 
              <?php
	$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.Kd_Urusan=$data[Kd_Urusan] and a.Kd_Bidang=$data[Kd_Bidang] and a.Kd_Unit=$data[Kd_Unit] and a.Kd_Sub=$data[Kd_Sub]  and a.Kd_Rek_1=5 and a.Kd_Rek_2=2 and a.No_SPM=b.No_SPM and YEAR(b.Tgl_SP2D)='$tahunx' ";
	$xx3=mssql_query($x3);
	$xx13=mssql_fetch_array($xx3);
	echo pecahan($xx13[Nilai]);
					  ?>
            </td>
            <td> 
              <?php
			  			  if ($xxz1[Pagu]!=0 ){
	$persen=($xx13[Nilai]/$xxz1[Pagu])*100; 
					echo round($persen,2); } else {
					echo "0";
					}
	?>
              % </td>
          </tr>
          <?php
					}
					?>
        </tbody>
      </table>
  </div>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- DataTables -->
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- page script -->
<script>
  $(function () {
    $('#example1').DataTable()
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
</script>
</body>
</html>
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
