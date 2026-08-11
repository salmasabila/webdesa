<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin Puskesmas</title>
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

  <!-- Script Autocomplete -->
  <link rel="stylesheet" href="assets/autokomplet/jquery-ui.css">
		<script src="assets/autokomplet/jquery-1.12.4.js"></script>
        <script src="assets/autokomplet/jquery-ui.js"></script>
        <script>
        $( function() {
          $( "#almt" ).autocomplete({
            source: "data.php",
			select: function(event,id_ne){
      		$('.alamat').val(id_ne.item.id);
      		}
          });
        } );
        </script>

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
<!-- Formulir Data Diri -->
        <form action="change-password-p.php" method="POST" enctype="multipart/form-data">
          <div class="input-group date"> 
            <label>Ubah Password</label>
              <input type="password" name="pswed" class="form-control pull-right">
          </div> <br>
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
        <strong>Copyright &copy; 2021 <a href="">Dinas Komunikasi dan Infromatika</a>.</strong> 
        All rights reserved. 
      </div>
    <!-- /.container -->
    </div>
  </footer> 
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
<!-- <script language="JavaScript">
 
				function form_valid(theForm)
				{
				var kode = document.getElementById('kode').value;
      <?php
        // $x1="SELECT kd_produk from produk";
        // $x2=mysql_query($x1);
        // while ($x3=mysql_fetch_array($x2))
        // {
        // $kode_baru=$x3[kd_produk];
      ?>
      if (kode=="<?php //echo $kode_baru;?>")
      {
      alert("Kode barang sudah ada !");
                  theForm.kode.focus();
                      return(false);
          }
      <?php
      //}
      ?>					

				if(theForm.kode.value == "")
						{
						alert("Data penjualan masih kosong !");
						theForm.kode.focus();
								return(false);
					}
					}
</script> -->
</body>
</html>
<?php
}
else
{
include "index.php";
}
?>