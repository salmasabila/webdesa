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
  $resultx=mysqli_query($koneksi,"SELECT * from transaksi where id='$_REQUEST[id]'");
  $datax=mysqli_fetch_array($resultx);

  ?>
  </header> 
  <!-- Full Width Column -->
  <div class="content-wrapper"> 
    <div class="container"> 
      <div class="box-body"> 
        
        <form action="p_edit_transaksi2.php" method="POST" name="form1" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?php echo $datax[id];?>">
          <div class="input-group"> 
            <label>NAMA PERUSAHAAN</label>
            <select class="form-control pull-right" name="perusahaan" id="perusahaan">
              <?php 
              $resul=mysqli_query($koneksi,"SELECT * from perusahaan order by nama asc");
          while ($dat=mysqli_fetch_array($resul))
          {
            if ($dat[id]==$datax[id_perusahaan]){
              ?>
               <option value="<?php echo $dat[id];?>" selected><?php echo $dat[nama];?></option>
              <?php

            }else {
              ?>
              <option value="<?php echo $dat[id];?>"><?php echo $dat[nama];?></option>
              <?php
            }
            }
              ?>
            </select>
          </div>
          <div class="input-group date"> 
            <label>JUMLAH SKRD</label>
            <input type="text" name="tagihan" value="<?php echo $datax[tagihan];?>"   class="form-control pull-right" >
          </div>
          <div class="input-group"> 
            <label>STATUS</label>
            <select class="form-control pull-right" name="status" id="status">
              <?php
              if ($datax[status]==1)
                {$aa="selected";}
              else{
                  $bb="selected";
                }

              ?>
               <option value="1" <?php echo $aa;?>>BELUM LUNAS</option>
             
              <option value="2" <?php echo $bb;?>> LUNAS</option>
             
           
            </select>
          </div>
          <div class="input-group"> 
            <label>KEPALA</label>
            <select class="form-control pull-right" name="kepala" id="kepala">
              <?php 
              $resul=mysqli_query($koneksi,"SELECT * from kepala order by nama asc");
          while ($dat=mysqli_fetch_array($resul))
          {
            if ($dat[id]==$datax[id_kepala]){
              ?>
               <option value="<?php echo $dat[id];?>" selected><?php echo $dat[nama];?></option>
              <?php

            }else {
              ?>
              <option value="<?php echo $dat[id];?>"><?php echo $dat[nama];?></option>
              <?php
            }
            }
              ?>
            </select>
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
