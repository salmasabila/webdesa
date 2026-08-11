<?php 
session_start();
include "koneksi.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin Corona</title>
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
  ?>
  </header> 
  <!-- Full Width Column -->
  <div class="content-wrapper"> 
    <div class="container"> 
      <div class="box-body"> 
        
        <form action="p_insert_pdp.php" method="POST" name="form1" enctype="multipart/form-data">
          <div class="input-group date"> 
            <label>NIK</label>
            <input type="number" maxlength="16" name="nik" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>Nama</label>
            <input type="text" name="nama" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>KECAMATAN</label>
             <?php include "selectwil.php";?>
          </div>
          <div class="input-group date"> 
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>Umur</label>
            <input type="text" name="umur" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>Jenis Kelamin</label>
            <select name="kelamin" class="form-control pull-right">
              <option value="Laki-Laki">Laki-Laki</option>
              <option value="Perempuan">Perempuan</option>
              
            </select>
          </div>
          <div class="input-group date"> 
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>RIWAYAT PERJALANAN</label>
            <input type="text" name="riwayat" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <labe>Tanggal</label>
<table><tr><td>
          <SELECT name='day' class="form-control pull-right">
<?php
$tgl2=date('Y-m-d');

$tgl=substr($tgl2,8,2);
$bln=substr($tgl2,5,2);
$thn2=substr($tgl2,0,4);

     for ($i=1; $i<=31; $i++){
       if ($i==$tgl) {
         echo "<option value=$i selected> $i</option>\n";      
       } else {
         echo "<option value=$i> $i</option>\n";       
       }
     }
?>
  </SELECT>

</td><td> 
  <SELECT name='month' id='selectMonth' class="form-control pull-right">
<?php
     for ($i=1; $i<=12; $i++){
       if ($i==$bln) {
         echo "<option value=$i selected> ".namabulan("P",$i)."</option>\n";       
       } else {
         echo "<option value=$i> ".namabulan("P",$i)."</option>\n";      
       }     
     }
?>
  </SELECT>
</td><td>
  <SELECT name='year' id='selectYear' class="form-control pull-right">
<?php
     for ($i=-6; $i<=11; $i++){
         if (date("Y")-1+$i == $thn2) {
             echo "<option value=".(date("Y")-1+$i)." selected>".(date("Y")-1+$i)."</option>\n";
         } else {
             echo "<option value=".(date("Y")-1+$i).">".(date("Y")-1+$i)."</option>\n";
         }
         if ($i==0) {
             $range = (date("Y")-1+$i);
         } else {
             $range = $range.",".(date("Y")-1+$i);
         }
     }
?>
 </SELECT> </td></tr></table>            </div>
          <div class="input-group date"> 
            <label>GEJALA</label>
            <input type="text" name="gejala" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>TANGGAL AWAL</label>

<table><tr><td>
          <SELECT name='day2' class="form-control pull-right">
<?php
$tgl2=date('Y-m-d');

$tgl=substr($tgl2,8,2);
$bln=substr($tgl2,5,2);
$thn2=substr($tgl2,0,4);

     for ($i=1; $i<=31; $i++){
       if ($i==$tgl) {
         echo "<option value=$i selected> $i</option>\n";      
       } else {
         echo "<option value=$i> $i</option>\n";       
       }
     }
?>
  </SELECT>

</td><td> 
  <SELECT name='month2' id='selectMonth' class="form-control pull-right">
<?php
     for ($i=1; $i<=12; $i++){
       if ($i==$bln) {
         echo "<option value=$i selected> ".namabulan("P",$i)."</option>\n";       
       } else {
         echo "<option value=$i> ".namabulan("P",$i)."</option>\n";      
       }     
     }
?>
  </SELECT>
</td><td>
  <SELECT name='year2' id='selectYear' class="form-control pull-right">
<?php
     for ($i=-6; $i<=11; $i++){
         if (date("Y")-1+$i == $thn2) {
             echo "<option value=".(date("Y")-1+$i)." selected>".(date("Y")-1+$i)."</option>\n";
         } else {
             echo "<option value=".(date("Y")-1+$i).">".(date("Y")-1+$i)."</option>\n";
         }
         if ($i==0) {
             $range = (date("Y")-1+$i);
         } else {
             $range = $range.",".(date("Y")-1+$i);
         }
     }
?>
 </SELECT> </td></tr></table>          </div>
          <div class="input-group date"> 
            <label>AWAL PENGAMATAN</label>
<table><tr><td>
          <SELECT name='day3' class="form-control pull-right">
<?php
$tgl2=date('Y-m-d');

$tgl=substr($tgl2,8,2);
$bln=substr($tgl2,5,2);
$thn2=substr($tgl2,0,4);

     for ($i=1; $i<=31; $i++){
       if ($i==$tgl) {
         echo "<option value=$i selected> $i</option>\n";      
       } else {
         echo "<option value=$i> $i</option>\n";       
       }
     }
?>
  </SELECT>

</td><td> 
  <SELECT name='month3' id='selectMonth' class="form-control pull-right">
<?php
     for ($i=1; $i<=12; $i++){
       if ($i==$bln) {
         echo "<option value=$i selected> ".namabulan("P",$i)."</option>\n";       
       } else {
         echo "<option value=$i> ".namabulan("P",$i)."</option>\n";      
       }     
     }
?>
  </SELECT>
</td><td>
  <SELECT name='year3' id='selectYear' class="form-control pull-right">
<?php
     for ($i=-6; $i<=11; $i++){
         if (date("Y")-1+$i == $thn2) {
             echo "<option value=".(date("Y")-1+$i)." selected>".(date("Y")-1+$i)."</option>\n";
         } else {
             echo "<option value=".(date("Y")-1+$i).">".(date("Y")-1+$i)."</option>\n";
         }
         if ($i==0) {
             $range = (date("Y")-1+$i);
         } else {
             $range = $range.",".(date("Y")-1+$i);
         }
     }
?>
 </SELECT> </td></tr></table>          </div>
          <div class="input-group date"> 
            <label>AKHIR PENGAMATAN</label>
<table><tr><td>
          <SELECT name='day4' class="form-control pull-right">
<?php
$tgl2=date('Y-m-d');

$tgl=substr($tgl2,8,2);
$bln=substr($tgl2,5,2);
$thn2=substr($tgl2,0,4);

     for ($i=1; $i<=31; $i++){
       if ($i==$tgl) {
         echo "<option value=$i selected> $i</option>\n";      
       } else {
         echo "<option value=$i> $i</option>\n";       
       }
     }
?>
  </SELECT>

</td><td> 
  <SELECT name='month4' id='selectMonth' class="form-control pull-right">
<?php
     for ($i=1; $i<=12; $i++){
       if ($i==$bln) {
         echo "<option value=$i selected> ".namabulan("P",$i)."</option>\n";       
       } else {
         echo "<option value=$i> ".namabulan("P",$i)."</option>\n";      
       }     
     }
?>
  </SELECT>
</td><td>
  <SELECT name='year4' id='selectYear' class="form-control pull-right">
<?php
     for ($i=-6; $i<=11; $i++){
         if (date("Y")-1+$i == $thn2) {
             echo "<option value=".(date("Y")-1+$i)." selected>".(date("Y")-1+$i)."</option>\n";
         } else {
             echo "<option value=".(date("Y")-1+$i).">".(date("Y")-1+$i)."</option>\n";
         }
         if ($i==0) {
             $range = (date("Y")-1+$i);
         } else {
             $range = $range.",".(date("Y")-1+$i);
         }
     }
?>
 </SELECT> </td></tr></table>          </div>
          <label>KONDISI UMUM</label>
          <div class="form-group"> 
            <textarea id="kondisi_umum" name="kondisi_umum" rows="10" cols="80">
			  </textarea>
          </div>
          
          </div>
          <div class="input-group date"> 
            <label>TATA LAKSANA</label>
            <input type="text" name="tata_laksana" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>JENIS PDP</label>
            <select name="jenis_odp"  class="form-control pull-right">
              
              <option value="1" selected>PDP LAMA</option>
              <option value="3" selected>PDP BARU</option>
        
              
            </select>
          </div>
          </div>
		   <label>STATUS</label>
          <div class="input-group date"> 
            <select name="status"  class="form-control pull-right">
              
              <option value="1" selected>RAWAT</option>
              <option value="4">RUJUK</option>
			   <option value="2">SEMBUH</option>
         <option value="3">MENINGGAL</option>
              
            </select>
          </div>
          <div class="input-group date"> 
            <label>KONTAK</label>
            <input type="text" name="kontak" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
          
            <input  type="submit" class="btn btn-primary" value="SIMPAN">
          </div>
        </form>
      </div>
    </div>
    <!-- /.container -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer"> 
  <div class="container"> 
    <div class="pull-right hidden-xs"> <b>Version</b> 1.0.0 </div>
    <strong>Copyright &copy; 2019 <a href="">Dinas Komunikasi dan Infromatika</a>.</strong> 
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
