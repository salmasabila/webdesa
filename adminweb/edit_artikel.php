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
  <title>Admin WEB</title>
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
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper"> <header class="main-header"> 
  <?php include "menu.php";

  $resultx=mysqli_query($koneksi,"SELECT * from artikel where id='$_REQUEST[id]'");
  $datax=mysqli_fetch_array($resultx);
  ?>
  </header> 
  <!-- Full Width Column -->
  <div class="content-wrapper"> 
    <div class="container"> 
      <div class="box-body"> 
        <form action="p_edit_artikel.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?php echo $_REQUEST['id'];?>">
          <div class="input-group"></div>
          <div class="input-group date"> 
            <label>File Produx Max 2 mb</label>
            <input type="hidden" name="gambar1" value="<?php echo $datax['gambar']?>" class="form-control pull-right" >
            <input type="file" name="gambar" class="form-control pull-right">
          </div>
          <div class="input-group date"> 
            <label>Nama</label><input type="text" name="judul" value="<?php echo $datax['judul']?>" class="form-control pull-right" >
          </div>
           <div class="input-group date"> 
            <label>Tahun</label>
            <input type="text" name="tahun" value="<?php echo $datax['tahun']?>" class="form-control pull-right" >
          </div>
           <div class="input-group date"> 
            <label>Jenis</label>
            <select name="jenis" class="form-control pull-right">
              <?php 
              if ($datax[jenis]==1){
                $a="selected";
              }else{
                $b="selected";
              }
              ?>
               <option value="1" <?php echo $a;?>>File</option>
               <option value="2" <?php echo $b;?>>Link</option>
            </select>
          
          </div>
          <div class="input-group date"> 
            <label>Isi</label>
              <input type="text" name="ket" value="<?php echo $datax['isi']?>" class="form-control pull-right" size="100">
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
    <strong>Copyright &copy; 2019 <a href="kominfo.sragenkab.go.id">DINAS KOMUNIKASI 
    DAN INFORMATIKA KAB.SRAGEN</a>.</strong> All rights reserved. </div>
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

</body>
</html>
<?php
}
else
{
include "index.php";
}
?>
