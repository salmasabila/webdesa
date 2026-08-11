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
  ?>
  </header> 
  <!-- Full Width Column -->
  <div class="content-wrapper"> 
    <div class="container"> 
      <div class="box-body"> 
        
        <form action="p_insert_menara.php" method="POST" name="form1" enctype="multipart/form-data">
          <div class="input-group"> 
            <label>NAMA PERUSAHAAN</label>
            <select class="form-control pull-right" name="perusahaan" id="perusahaan">
              <?php 
              $result=mysqli_query($koneksi,"SELECT * from perusahaan order by nama asc");
          while ($data=mysqli_fetch_array($result))
          {
              ?>
              <option value="<?php echo $data[id];?>"><?php echo $data[nama];?></option>
              <?php
            }
              ?>
            </select>
          </div>
          <div class="input-group date"> 
            <label>NOMOR</label>
            <input type="text" maxlength="16" name="no" class="form-control pull-right" >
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
            <label>SITE ID</label>
            <input type="text" name="site_id" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>SITE NAME</label>
            <input type="text" name="site_name" class="form-control pull-right" >
          </div>
           <div class="input-group date"> 
            <label>Longtitude</label>
            <input type="text" name="lon" class="form-control pull-right" >
          </div>
           <div class="input-group date"> 
            <label>Latitud</label>
            <input type="text" name="lat" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>Dukuh</label>
            <input type="text" name="dukuh" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>RT</label>
            <input type="text" name="rtx" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>RW</label>
            <input type="text" name="rw" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>KECAMATAN</label>
             <?php include "selectwil.php";?>
          </div>
          <div class="input-group date"> 
            <label>KATEGORI</label>
            <input type="text" name="kategori" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>STATUS LAHAN</label>
            <input type="text" name="status_lahan" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>TIPE SITE</label>
           <select name="tipe_site" class="form-control pull-right">
              <option value="GF">Green Field</option>
              <option value="RF">RoofTop</option>
            </select>
          </div>
          <div class="input-group date"> 
            <label>TATA GUNA LAHAN</label>
            <input type="text" name="tata_guna_lahan" class="form-control pull-right" >
          </div>
           <div class="input-group date"> 
            <label>STRUKTUR MENARA</label>
            <input type="text" name="struktur_menara" class="form-control pull-right" >
          </div>
           <div class="input-group date"> 
            <label>TINGGI MENARA</label>
            <input type="text" name="tinggi" class="form-control pull-right" >
          </div>
         <div class="input-group date"> 
            <label>ZONA 1</label>
            <select name="zona1" class="form-control pull-right">
              <option value="Perkotaan">Perkotaan</option>
              <option value="Perdesaan">Perdesaan</option>
            </select>
          </div>
          <div class="input-group date"> 
            <label>ZONA 2</label>
            <select name="zona2" class="form-control pull-right">
              <option value="Permukiman">Permukiman</option>
              <option value="Bukan Permukiman">Bukan Permukiman</option>
              
            </select>
          </div>
          <div class="input-group date"> 
            <label>Jenis Menara</label>
            <select name="menara" class="form-control pull-right">
              <option value="Pole">Pole</option>
              <option value="3 Kaki">3 Kaki</option>
              <option value="4 Kaki">4 kaki</option>
              
            </select>
          </div>
          <div class="input-group date"> 
            <label>Jarak Tempuh</label>
           <input type="text" name="jarak" class="form-control pull-right" >
          </div>
           <div class="input-group date"> 
            <label>AS PLANNED DRAWING</label>
            <select name="drawing" class="form-control pull-right">
              <option value="ADA">ADA</option>
              <option value="TIDAK">TIDAK</option>
              
            </select>
          </div>
           <div class="input-group date"> 
            <label>NOMOR PBB</label>
              <input type="text" name="pbb" class="form-control pull-right" > 
            </select>
          </div>
           <div class="input-group date"> 
            <label>NOMOR SKRD</label>
              <input type="text" name="skrd" class="form-control pull-right" > 
            </select>
          </div>
          
          <div class="input-group date"> 
            <label>BAP KESEPAKATAN WARGA RADIUS</label>
            <input type="file" name="radius" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>SERTIFIKAT LAHAN</label>
            <input type="file" name="sertifikat" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>DATA/KTP PEMILIK LAHAN</label>
            <input type="file" name="ktp" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>SURAT PERSETUJUAN RT</label>
            <input type="file" name="rt" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>BAP NEGOSIASI SEWA MENYEWA LAHAN/RUKO/GEDUNG</label>
            <input type="file" name="negosiasi" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>REKOMENDASI DARI KELURAHAN/DESA</label>
            <input type="file" name="des" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>REKOMENDASI DARI KELKECAMATAN</label>
            <input type="file" name="kec" class="form-control pull-right" >
          </div>
          <div class="input-group date"> 
            <label>TANGGAL JATUH TEMPO SKRD</label>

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
            <label>NOMOR REKOMENDASI</label>
              <input type="text" name="rekom"  class="form-control pull-right" > 
          </div>


  <div class="input-group date"> 
            <label>TANGGAL REKOMENDASI DARI</label>

<table><tr><td>
          <SELECT name='day3' class="form-control pull-right">
<?php
$tgl3x=date('Y-m-d');

$tgl3=substr($tgl3x,8,2);
$bln3=substr($tgl3x,5,2);
$thn3=substr($tgl3x,0,4);

     for ($i=1; $i<=31; $i++){
       if ($i==$tgl3) {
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
       if ($i==$bln3) {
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
         if (date("Y")-1+$i == $thn3) {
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
 </SELECT> </td><td> - </td><td>
          <SELECT name='day4' class="form-control pull-right">
<?php
$tgl4x=date('Y-m-d');

$tgl4=substr($tgl4x,8,2);
$bln4=substr($tgl4x,5,2);
$thn4=substr($tgl4x,0,4);

     for ($i=1; $i<=31; $i++){
       if ($i==$tgl4) {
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
       if ($i==$bln4) {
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
         if (date("Y")-1+$i == $thn4) {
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
            <label>TANGGAL REKOMENDASI</label>

<table><tr><td>
          <SELECT name='day5' class="form-control pull-right">
<?php
$tgl4x=$datax[tgl_rekom];

$tgl4=substr($tgl4x,8,2);
$bln4=substr($tgl4x,5,2);
$thn4  =substr($tgl4x,0,4);

     for ($i=1; $i<=31; $i++){
       if ($i==$tgl4) {
         echo "<option value=$i selected> $i</option>\n";      
       } else {
         echo "<option value=$i> $i</option>\n";       
       }
     }
?>
  </SELECT>

</td><td> 
  <SELECT name='month5' id='selectMonth' class="form-control pull-right">
<?php
     for ($i=1; $i<=12; $i++){
       if ($i==$bln4) {
         echo "<option value=$i selected> ".namabulan("P",$i)."</option>\n";       
       } else {
         echo "<option value=$i> ".namabulan("P",$i)."</option>\n";      
       }     
     }
?>
  </SELECT>
</td><td>
  <SELECT name='year5' id='selectYear' class="form-control pull-right">
<?php
     for ($i=-6; $i<=11; $i++){
         if (date("Y")-1+$i == $thn4) {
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
 </SELECT> </td></tr></table>          
</div>
          
          <div class="input-group date"> 
            <label></label>
           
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
