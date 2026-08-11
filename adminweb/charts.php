<?php 
include "koneksi.php";
include "koneksi2.php";
include('lib/fs_kalender.php');
$tahunx="2020";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Grafik</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
  <!-- Morris chart -->
  <link rel="stylesheet" href="bower_components/morris.js/morris.css">
  <!-- jvectormap -->
  <link rel="stylesheet" href="bower_components/jvectormap/jquery-jvectormap.css">
  <!-- Date Picker -->
  <link rel="stylesheet" href="bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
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
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
<script type="text/javascript" src="js/Chart.js"></script>
</head>
	<style type="text/css">
		body{
			font-family: roboto;
		}
	</style>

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
 

</div>

	  <div class="table-responsive">
<br>
<br>

	<div style="width: 800px;margin: 0px auto;">

		<canvas id="myChart"></canvas>
	</div>

    <!-- Main content -->
    <section>
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
			<?php
					$xz="SELECT sum(a.Total) AS Pagu2 from Ta_Belanja_Rinc_Sub a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun='$tahunx' and b.Kd_Sumber=28";
					$xxz=mssql_query($xz);
					$xxz1=mssql_fetch_array($xxz);
					
					$xz2="SELECT sum(Nilai) AS Nilai2 from Ta_SPM_Rinc a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=28";
					$xxz2=mssql_query($xz2);
					$xxz2=mssql_fetch_array($xxz2);
					
					$xz2="SELECT sum(a.Total) AS Pagu22 from Ta_Belanja_Rinc_Sub a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=28";
					$xxz2=mssql_query($xz2);
					$xxz12=mssql_fetch_array($xxz2);
					
					$xz22="SELECT sum(Nilai) AS Nilai22 from Ta_SPM_Rinc a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=28";
					$xxz22=mssql_query($xz22);
					$xxz22=mssql_fetch_array($xxz22);
					
					$pagu2=$xxz1[Pagu2]+$xxz12[Pagu22];
					$nilai2=$xxz2[Nilai2]+$xxz22[Nilai22];		
			?>
              <h3><?php $persen=($nilai2/$pagu2) * 100; echo round($persen,2);?><sup style="font-size: 20px">%</sup></h3>

              <p>Bagi Hasil Propinsi Rp <?php echo pecahan($pagu2); ?> Realisasi Rp <?php echo pecahan($nilai2); ?></p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
			<?php
					$xz="SELECT sum(a.Total) AS Pagu from Ta_Belanja_Rinc_Sub a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=3";
					$xxz=mssql_query($xz);
					$xxz1=mssql_fetch_array($xxz);
					
					$xz2="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=3";
					$xxz2=mssql_query($xz2);
					$xxz2=mssql_fetch_array($xxz2);		
			?>
              <h3><?php $persen=($xxz2[Nilai]/$xxz1[Pagu]) * 100; echo round($persen,2);?><sup style="font-size: 20px">%</sup></h3>

              <p>DAU Rp <?php $nilaidau=number_format($xxz1[Pagu],2,',','.'); echo $nilaidau; ?> Realisasi Rp <?php echo number_format($xxz2[Nilai],2,',','.'); ?></p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
			<?php
					$xz="SELECT sum(a.Total) AS Pagu3 from Ta_Belanja_Rinc_Sub a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=31";
					$xxz=mssql_query($xz);
					$xxz1=mssql_fetch_array($xxz);
					
					$xz2="SELECT sum(Nilai) AS Nilai3 from Ta_SPM_Rinc a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=31";
					$xxz2=mssql_query($xz2);
					$xxz2=mssql_fetch_array($xxz2);		
			?>
              <h3><?php 
			  if ($xxz1[Pagu3]==0)
			  $persen=0;
			  else
			  $persen=($xxz2[Nilai3]/$xxz1[Pagu3]) * 100;
			   echo round($persen,2);?><sup style="font-size: 20px">%</sup></h3>

              <p>Bantuan Keuangan Propinsi Rp <?php echo pecahan($xxz1[Pagu3]); ?> Realisasi Rp <?php echo pecahan($xxz2[Nilai3]); ?></p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
			<?php
					$xz="SELECT sum(a.Total) AS Pagu4 from Ta_Belanja_Rinc_Sub a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=1";
					$xxz=mssql_query($xz);
					$xxz1=mssql_fetch_array($xxz);
					
					$xz2="SELECT sum(Nilai) AS Nilai4 from Ta_SPM_Rinc a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=1";
					$xxz2=mssql_query($xz2);
					$xxz2=mssql_fetch_array($xxz2);		
			?>
              <h3><?php $persen=($xxz2[Nilai4]/$xxz1[Pagu4]) * 100; echo round($persen,2);?><sup style="font-size: 20px">%</sup></h3>

              <p>PAD Rp <?php echo pecahan($xxz1[Pagu4]); ?> Realisasi Rp <?php echo pecahan($xxz2[Nilai4]); ?></p>
            </div>
            <div class="icon">
              <i class="ion ion-pie-graph"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
		
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
			<?php
					$xz="SELECT sum(a.Total) AS Pagu5 from Ta_Belanja_Rinc_Sub a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=30";
					$xxz=mssql_query($xz);
					$xxz1=mssql_fetch_array($xxz);
					
					$xz2="SELECT sum(Nilai) AS Nilai5 from Ta_SPM_Rinc a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=30";
					$xxz2=mssql_query($xz2);
					$xxz2=mssql_fetch_array($xxz2);		
			?>
              <h3><?php $persen=($xxz2[Nilai5]/$xxz1[Pagu5]) * 100; echo round($persen,2);?><sup style="font-size: 20px">%</sup></h3>

              <p>DANA DESA Rp <?php echo pecahan($xxz1[Pagu5]); ?> Realisasi Rp <?php echo pecahan($xxz2[Nilai5]); ?></p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
			<?php
					$xz="SELECT sum(a.Total) AS Pagu6 from Ta_Belanja_Rinc_Sub a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=4";
					$xxz=mssql_query($xz);
					$xxz1=mssql_fetch_array($xxz);
					
					$xz2="SELECT sum(Nilai) AS Nilai6 from Ta_SPM_Rinc a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=4";
					$xxz2=mssql_query($xz2);
					$xxz2=mssql_fetch_array($xxz2);		
			?>
              <h3><?php $persen=($xxz2[Nilai6]/$xxz1[Pagu6]) * 100; echo round($persen,2);?><sup style="font-size: 20px">%</sup></h3>

              <p>DAK (Dana Alokasi Khusus) Rp <?php echo pecahan($xxz1[Pagu6]); ?> Realisasi Rp <?php echo pecahan($xxz2[Nilai6]); ?></p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
			<?php
					$xz="SELECT sum(a.Total) AS Pagu7 from Ta_Belanja_Rinc_Sub a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=25";
					$xxz=mssql_query($xz);
					$xxz1=mssql_fetch_array($xxz);
					
					$xz2="SELECT sum(Nilai) AS Nilai7 from Ta_SPM_Rinc a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=25";
					$xxz2=mssql_query($xz2);
					$xxz2=mssql_fetch_array($xxz2);		
			?>
              <h3><?php 
			  if ($xxz1[Pagu7]==0)
			  $persen=0;
			  else
			  $persen=($xxz2[Nilai7]/$xxz1[Pagu7]) * 100; echo round($persen,2);?><sup style="font-size: 20px">%</sup></h3>

              <p>DAK Fisik Rp <?php echo pecahan($xxz1[Pagu7]); ?> Realisasi Rp <?php echo pecahan($xxz2[Nilai7]); ?></p>
            </div>
            <div class="icon">
              <i class="ion ion-pie-graph"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
      <!-- /.row -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
			<?php
					$xz="SELECT sum(a.Total) AS Pagu8 from Ta_Belanja_Rinc_Sub a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=26";
					$xxz=mssql_query($xz);
					$xxz1=mssql_fetch_array($xxz);
					
					$xz2="SELECT sum(Nilai) AS Nilai8 from Ta_SPM_Rinc a,Ta_Belanja b where a.Kd_Urusan=b.Kd_Urusan and a.Kd_Bidang=b.Kd_Bidang and a.Kd_Unit=b.Kd_Unit and a.Kd_Sub=b.Kd_Sub and a.Kd_Prog=b.Kd_Prog and a.ID_Prog=b.ID_Prog and a.Kd_Keg=b.Kd_Keg and a.Kd_Rek_1=b.Kd_Rek_1 and a.Kd_Rek_2=b.Kd_Rek_2 and a.Kd_Rek_3=b.Kd_Rek_3 and a.Kd_Rek_4=b.Kd_Rek_4 and a.Kd_Rek_5=b.Kd_Rek_5  and a.Tahun=$tahunx and b.Tahun=$tahunx and b.Kd_Sumber=26";
					$xxz2=mssql_query($xz2);
					$xxz2=mssql_fetch_array($xxz2);		
			?>
              <h3><?php $persen=($xxz2[Nilai8]/$xxz1[Pagu8]) * 100; echo round($persen,2);?><sup style="font-size: 20px">%</sup></h3>

              <p>DAK NON FISIK Rp <?php echo pecahan($xxz1[Pagu8]); ?> Realisasi Rp <?php echo pecahan($xxz2[Nilai8]); ?></p>
            </div>
            <div class="icon">
              <i class="ion ion-pie-graph"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
      <!-- /.row -->
      <!-- Main row -->
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0.0
    </div>
    <strong>Copyright &copy; 2018 <a href="kominfo.sragenkab.go.id">Dinas Kominfo</a>.</strong> All rights
    reserved.
  </footer>

  <!-- Control Sidebar -->
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>

<!-- ./wrapper -->
<script>
		var ctx = document.getElementById("myChart").getContext('2d');
		var myChart = new Chart(ctx, {
			type: 'bar',
			data: {
				labels: ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "Nopember", "Desember"],
				datasets: [{
					label: 'Miliar',
					data: [
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='01' and YEAR(b.Tgl_SP2D)='$tahunx' ";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='02' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					, 
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='03' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='04' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='05' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					, 
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='06' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='07' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='08' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='09' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='10' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='11' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
					echo round($jumlah,2);
					?>
					,
				    <?php 
					$x3="SELECT sum(a.Nilai) AS Nilai from Ta_SPM_Rinc a,Ta_SP2D b where a.No_SPM=b.No_SPM and MONTH(b.Tgl_SP2D)='12' and YEAR(b.Tgl_SP2D)='$tahunx'";
					$xx3=mssql_query($x3);
					$xx13=mssql_fetch_array($xx3);
					$jumlah=$xx13[Nilai]/1000000000;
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
<!-- jQuery 3 -->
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
		
 