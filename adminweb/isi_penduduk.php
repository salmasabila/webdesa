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
  ?>
  </header> 
  <!-- Full Width Column -->
  <div class="content-wrapper"> 
    <div class="container"> 
      <div class="box-body"> 
        <form action="p_insert_penduduk.php" method="POST" enctype="multipart/form-data">
          <div class="input-group">  
          </div>
          <div class="input-group date"> 
            <label>kebayanan</label>
            <select name="kebayanan" class="form-control pull-right">
              <?php 
              $a=mysqli_query($koneksi,"SELECT kebayanan from penduduk group by kebayanan");
              while ($aa=mysqli_fetch_array($a))
              {
              ?>
              <option value="<?php echo $aa['kebayanan'];?>"><?php echo $aa['kebayanan'];?></option>
              <?php 
              }
              ?>
            </select>
          </div>
          <div class="input-group date"> 
            <label>Dukuh</label>
            <select name="dukuh" class="form-control pull-right">
               <?php 
              $b=mysqli_query($koneksi,"SELECT dukuh from penduduk group by dukuh");
              while ($bb=mysqli_fetch_array($b))
              {
             
              ?>
              <option value="<?php echo $bb['dukuh'];?>"><?php echo $bb['dukuh'];?></option>
              <?php 
               }
              
              ?>
            </select>
          </div>
           <div class="input-group date"> 
            <label>rw</label>
            <input type="text" name="rw" class="form-control pull-right" >
          </div>
           <div class="input-group date"> 
            <label>rt</label>
            <input type="text" name="rt" class="form-control pull-right" >
          </div> 
          <div class="input-group date"> 
            <label>nik</label>
            <input type="text" name="nik" class="form-control pull-right" >
          </div> 
          <div class="input-group date"> 
            <label>nokk</label>
            <input type="text" name="nokk" class="form-control pull-right" >
          </div> 
          <div class="input-group date"> 
            <label>Tempat Lahir</label>
            <input type="text"  name="tmpt_lahir" class="form-control pull-right" >
          </div> 
          <div class="input-group date"> 
            <label>tanggal lahir</label>
            <input type="date" name="tgl" class="form-control pull-right" >
          </div> 
          <div class="input-group date"> 
            <label>nama</label>
            <input type="text" name="nama" class="form-control pull-right" >
          </div>
           <div class="input-group date"> 
            <label>Jenis Kelamin</label>
            <select name="jk" class="form-control pull-right"> 
              
              <option value="L" >Laki-Laki</option>
              <option value="P" >Perempuan</option>
            </select>
          </div> 
          <div class="input-group date"> 
            <label>pendidikan</label>
            <select name="pendidikan" class="form-control pull-right">
              <?php 
              $c=mysqli_query($koneksi,"SELECT pendidikan from penduduk group by pendidikan");
              while ($cc=mysqli_fetch_array($c))
              {
             
              ?>
              <option value="<?php echo $cc['pendidikan'];?>"><?php echo $cc['pendidikan'];?></option>
              <?php 
              }
              ?>
            </select>
          </div> 
            <div class="input-group date"> 
            <label>pekerjaan</label>
            <select name="pekerjaan" class="form-control pull-right">
              <?php 
              $c=mysqli_query($koneksi,"SELECT pekerjaan from penduduk group by pekerjaan");
              while ($cc=mysqli_fetch_array($c))
              {   
              ?>
              <option value="<?php echo $cc['pekerjaan'];?>"><?php echo $cc['pekerjaan'];?></option>
              <?php 
              }
              ?>
            </select>
          </div> 
          <div class="input-group date"> 
            <label>STATUS</label>
            <select name="status" class="form-control pull-right">
              <?php 
              $c=mysqli_query($koneksi,"SELECT status from penduduk group by status");
              while ($cc=mysqli_fetch_array($c))
              {   
              ?>
              <option value="<?php echo $cc['status'];?>"><?php echo $cc['status'];?></option>
              <?php 
              }
              ?>
            </select>
          </div> 
            <div class="input-group date"> 
            <label>Agama</label>
             <select name="agama" class="form-control pull-right">
              <option value="ISLAM">ISLAM</option>
              <option value="KRISTEN">KRISTEN</option>
              <option value="KATOLIK">KATOLIK</option>
              <option value="HINDU">HINDU</option>
              <option value="BUDHA">BUDHA</option>
              <option value="KONGHUCU">KONGHUCU</option>
              <option value="ALIRAN KEPERCAYAAN">ALIRAN KEPERCAYAAN</option>
             </select>
          </div> 
           <div class="input-group date"> 
            <label>Status Penduduk</label>
             <select name="status_p" class="form-control pull-right">
              

              <option value="AKTIF">AKTIF</option>
              <option value="MENINGGAL">MENINGGAL</option>
              <option value="PINDAH DOMISILI">PINDAH DOMISILI</option>
             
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
    <strong>Copyright &copy; 2020 <a href="kominfo.sragenkab.go.id">DINAS KOMUNIKASI 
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
    //Initialize Select2 Elements
    $('.select2').select2()

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({ timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A' })
    //Date range as a button
    $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
        $('#daterange-btn span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Date picker
    $('#datepicker').datepicker({
      autoclose: true
    })

    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
      checkboxClass: 'icheckbox_minimal-blue',
      radioClass   : 'iradio_minimal-blue'
    })
    //Red color scheme for iCheck
    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
      checkboxClass: 'icheckbox_minimal-red',
      radioClass   : 'iradio_minimal-red'
    })
    //Flat red color scheme for iCheck
    $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
      checkboxClass: 'icheckbox_flat-green',
      radioClass   : 'iradio_flat-green'
    })

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    //Timepicker
    $('.timepicker').timepicker({
      showInputs: false
    })
  })
</script>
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
