<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin Siteplan</title>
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
  <link rel="stylesheet" href="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.5.1/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.5.1/dist/leaflet.js"></script>
  <style type="text/css">
    #peta{
      height:100vh;
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class="hold-transition skin-blue layout-top-nav" onLoad="setfocus()">
<div class="wrapper"> <header class="main-header"> 
  <?php include "menu.php";
  $resultx=mysqli_query($koneksi,"SELECT * from menara where id='$_REQUEST[id]'");
  $datax=mysqli_fetch_array($resultx);

          $a="SELECT * from kecamatan where id_kecamatan='$datax[desa]'";
          $aa=mysqli_query($koneksi,$a);
          $aaa=mysqli_fetch_array($aa);

          $b="SELECT * from desa where id_desa='$datax[kecamatan]'";
          $bb=mysqli_query($koneksi,$b);
          $bbb=mysqli_fetch_array($bb);

  ?>
  </header> 
  <!-- Full Width Column -->
  <div class="content-wrapper"> 
    <div class="container"> 
      <div class="box-body"> 
        <table width="100%"><tr><td width="50%">
<table>
        
            <label>
    <tr><td>NAMA PERUSAHAAN </td><td>: </td><td>&nbsp;<b>
            
              <?php 
              $resul=mysqli_query($koneksi,"SELECT * from perusahaan where id='$datax[id_perusahaan]'");
             $dat=mysqli_fetch_array($resul);
              echo $dat[nama];?>
    </td></tr>
    <tr><td>NOMOR</td><td>:</td><td>&nbsp;<b>
    <?php echo $datax[nomor];?>
    </td></tr>
          
     <tr><td>Tanggal</td><td>:</td><td>&nbsp;<b>

<?php
$tgl2=$datax[tanggal];

$tgl=substr($tgl2,8,2);
$bln=substr($tgl2,5,2);
$thn2=substr($tgl2,0,4);

$tgl="$tgl-$bln-$thn2";
echo $tgl;

     ?></td></tr>


    <tr><td> SITE ID </td><td >:</td><td>&nbsp;<b><?php echo $datax[site_id];?></td></tr>
    
    <tr><td>SITE NAME</td><td>:</td><td>&nbsp;<b><?php echo $datax[site_name];?></td></tr>

    <tr><td>Longtitude</td><td>:</td><td>&nbsp;<b><?php echo $datax[lon];?></td></tr> 

    <tr><td>Latitud</td><td>:</td><td>&nbsp;<b><?php echo $datax[lat];?></td></tr>
    <tr><td>Dukuh</td><td>:</td><td> &nbsp;<b> <?php echo $datax[alamat];?></td></tr>
    <tr><td>DESA</td><td>:</td><td> &nbsp;<b><?php echo $bbb[nama_desa];?> </td></tr>
    <tr><td>KECAMATAN</td><td>:</td><td>&nbsp;<b><?php echo $aaa[nama_kecamatan];?> </td></tr>
    <tr><td> KABUPATEN</td><td>:</td><td>&nbsp;<b>SRAGEN</td></tr>
    <tr><td> PROPINSI</td><td>:</td><td>&nbsp;<b>JAWA TENGAH</td></tr>

    <tr><td>Ketinggian</td><td>:</td><td>&nbsp;<b> <?php echo $datax[tinggi];?> Meter</td></tr>
    <tr><td>ZONA </td><td>:</td><td>&nbsp;<b><?php echo $datax[zona];?></td></tr>         
    <tr><td>SUB ZONA </td><td>:</td><td>&nbsp;<b><?php echo $datax[sub_zona]; ?></td></tr>
    <tr><td>Jenis Menara </td><td>:</td><td>&nbsp;<b><?php echo $datax[jenis_menara];?> </td></tr>
    <tr><td>Jarak Tempuh </td><td>:</td><td>&nbsp;<b><?php echo $datax[jarak];?></td></tr>
    <tr><td>AS PLANNED DRAWING</td><td>:</td><td>&nbsp;<b><?php echo $datax[palan_draw];?></td></tr>
          
    <tr><td> BAP KESEPAKATAN WARGA RADIUS </td><td>:</td><td>&nbsp;<b><a href="file/<?php echo $datax[berita_acara];?>">DOWNLOAD</a></td></tr>
    <tr><td>SERTIFIKAT LAHAN </td><td>:</td><td>&nbsp;<b><a href="file/<?php echo $datax[sertifikat];?>">DOWNLOAD</a></td></tr>
    <tr><td> DATA/KTP PEMILIK LAHAN </td><td>:</td><td>&nbsp;<b><a href="file/<?php echo $datax[ktp];?>">DOWNLOAD</a></td></tr>
    <tr><td>BAP NEGOSIASI SEWA MENYEWA LAHAN/RUKO/GEDUNG</td><td>:</td><td>&nbsp;<b><a href="file/<?php echo $datax[bap_sewa];?>">DOWNLOAD</a></td></tr>
    <tr><td>  REKOMENDASI DARI KELURAHAN/DESA</td><td>:</td><td>&nbsp;<b><a href="file/<?php echo $datax[rekom_desa];?>">DOWNLOAD</a> </td></tr>
    <tr><td>  REKOMENDASI DARI KELKECAMATAN </td><td>:</td><td>&nbsp;<b><a href="file/<?php echo $datax[rekom_kec];?>">DOWNLOAD</a></td></tr>

        </label>
      </table>
   </td><td width="50%"> 
     <div id="peta" style="width: 100%; height: 480px"></div>

  <script type="text/javascript">
    var mapOptions = {
      center: [<?php echo $datax[lat];?>,<?php echo $datax[lon];?>],
      zoom: 14
    }

    var peta = new L.map('peta', mapOptions);

    L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {
      attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, <a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
      maxZoom: 20,
      id: 'mapbox.streets',
      accessToken: 'pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw'
    }).addTo(peta);

    var marker = new L.Marker([<?php echo $datax[lat];?>,<?php echo $datax[lon];?>]);
    marker.addTo(peta);

  </script>
   </td></tr></table>
      </div>
    </div>
    <!-- /.container -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer"> 
  <div class="container"> 
    <div class="pull-right hidden-xs"> <b>Version</b> 1.0.0 </div>
    <strong>Copyright &copy; 2020 <a href="">Dinas Komunikasi dan Infromatika</a>.</strong> 
    All rights reserved. </div>
  <!-- /.container -->
  </footer> </div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Select2 -->
<script src="bower_components/select2/dist/js/select2.full.min.js"></script>
<!-- InputMask -->
<script src="plugins/input-mask/jquery.inputmask.js"></script>
<script src="plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
<script src="plugins/input-mask/jquery.inputmask.extensions.js"></script>
<!-- date-range-picker -->
<script src="bower_components/moment/min/moment.min.js"></script>
<script src="bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- bootstrap datepicker -->
<script src="bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<!-- bootstrap color picker -->
<script src="bower_components/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
<!-- bootstrap time picker -->
<script src="plugins/timepicker/bootstrap-timepicker.min.js"></script>
<!-- SlimScroll -->
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- iCheck 1.0.1 -->
<script src="plugins/iCheck/icheck.min.js"></script>
<!-- FastClick -->
<script src="bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<script src="bower_components/ckeditor/ckeditor.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>

<script>
  $(document).ready(function() {
    $('#perusahaan').select2();
});
</script>
<!-- Page script -->
<script>
  $(function () {
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    CKEDITOR.replace('editor1')
    //bootstrap WYSIHTML5 - text editor
    $('.textarea').wysihtml5()
  })
  
</script>
<script language="JavaScript">
 
				function form_valid(theForm)
				{
				var kode = document.getElementById('kode').value;
<?php
  $x1="SELECT kd_produk from produk";
  $x2=mysql_query($x1);
  while ($x3=mysql_fetch_array($x2))
  {
  $kode_baru=$x3[kd_produk];
?>
if (kode=="<?php echo $kode_baru;?>")
{
alert("Kode barang sudah ada !");
						theForm.kode.focus();
								return(false);
		}
<?php
}
?>					

				if(theForm.kode.value == "")
						{
						alert("Data penjualan masih kosong !");
						theForm.kode.focus();
								return(false);
					}
					}
</script>
</body>
</html>
<?php
}
else
{
include "index.php";
}
?>
