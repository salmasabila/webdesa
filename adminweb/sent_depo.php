<?php 
session_start();
include "koneksi.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[pengguna]) AND !empty ($_SESSION[password]))
{
if ($_POST[depo_kirim]){
$depo_kirim=$_POST[depo_kirim];
}else{
$depo_kirim=$_REQUEST[depo_kirim];
}	
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Aplikasi KMS 2.0</title>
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
<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper"> <header class="main-header"> 
  <?php include "menu.php";
  ?>
  </header> 
  <!-- Full Width Column -->
  <div class="content-wrapper"> 
    <div class="container"> 
      <div class="box-body"> 
        <form action="sent_depo.php" method="POST" name="form1" onSubmit="return form_valid(this)"><div class="input-group"> 
          <label>Kode Barang</label><input type="hidden" name="depo_kirim" value="<?php echo $depo_kirim ?>">
          <input type="text" name="kode" class="form-control pull-right" onKeyDown="if(event.keycode==13){document.getElementById('form1').submit;()}" autofocus >
        </form>
      </div>
    </div>
    <?php
   if ($_POST[kode]){
  $query="SELECT kd_produk,nm_produk from produk where kd_produk='$_POST[kode]'";
  $result=mysql_query($query);
  $data=mysql_fetch_array($result);
  
 
		  ?>
    <div class="box-body"> 
      <form action="p_insert_kirim.php" method="POST" >
	  <table><tr><td>
	  <div class="input-group date"> 
          <label>Id Produk</label>
          <input type="text" name="kode" value="<?php echo $_POST[kode];?>" class="form-control pull-right" >
        </div></td>
		<td>
		<div class="input-group date"> 
          <label>Nama Produk</label>
          <input type="text" name="nama" value="<?php echo $data[nm_produk];?>" class="form-control pull-right" >
        </div>
		 </td><td>
<div class="input-group date"> 
          <label>Pilih DEPO</label>
          <select name="depo" class="form-control pull-right">
            <?php
		  $query2="SELECT kd_depo,nama_depo from depo where kd_depo='$_POST[depo_kirim]'";
  $result2=mysql_query($query2);
 while ($data2=mysql_fetch_array($result2)){
		  ?>
            <option value="<?php echo $data2[kd_depo];?>"><?php echo $data2[kd_depo];?></option>
            <?php } ?>
          </select>
        </div>		 </td>
		<td>
<div class="input-group"> 
              <label>Jumlah</label>
              <input type="text" name="jumlah" class="form-control pull-right" >
            </div>		</td>
		<td> <br>
		          <input  type="submit" class="btn btn-primary" value="ADD">
		</td>
		</tr></table>
        
        
        
        
      </form>
   
    <?php
	}
	else {
	}
	?>
	      <div style="overflow-x:auto;"> 
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr> 
              <th>ID PRODUK</th>
              <th>NAMA PRODUK</th>
              <th>HARGA</th>
              <th>JUMLAH KIRIM</th>
              <th>DEPO</th>
              <th>STATUS</th>
            </tr>
          </thead>
          <tbody>
            <?php
					$no=0;
					$query="SELECT * from stok where status=0";
					$result=mysql_query($query);
					while ($data=mysql_fetch_array($result))
					{
$query2="SELECT * from produk where kd_produk='$data[id_produk]'";
$result2=mysql_query($query2);
$data2=mysql_fetch_array($result2);

$query3="SELECT nama_depo from depo where kd_depo='$data[id_depo]'";
$result3=mysql_query($query3);
$data3=mysql_fetch_array($result3);
					
$hr3=substr($data[tgl_keg],8,2);
$bln2=substr($data[tgl_keg],5,2);
$th=substr($data[tgl_keg],0,4);

$tglskrg = $hr3." ".namabulan("P",$bln2)." ".$th;
					?>
            <tr> 
              <td><?php echo $data[id_produk]; ?></td>
              <td><?php echo $data2[nm_produk]; ?></td>
              <td> <?php echo pecahan($data2[harga_jual])  ?></td>
              <td> <?php echo $data[stok_log_masuk]?></td>
              <td> <?php echo $data3[nama_depo]?></td>
              <td> </td>
            </tr>
            <?php
			$depo= $data[id_depo];
			}
 $tgl2=date("Y-m-d");
 $query4="SELECT resi from stok where tgl_masuk='$tgl2' and status=1 order by resi DESC";
$result4=mysql_query($query4);
$data4=mysql_fetch_array($result4);
$tgl=date("dmY");
$noo=substr($data4[0],11,4);
$nox=$noo+1;

	$resi="KMS$tgl";
			?>
          </tbody>
          <tfoot>
            <tr> 
              <th colspan="4"><?php echo $resi;printf("%04d",$nox);?></th>
              <th><a href="cetakkirim.php?resi=<?php echo $resi;printf("%04d",$nox);?>&depo=<?php echo $depo;?>" target="_blank"><button class="btn-danger">CETAK</button></a></th>
              <th><a href="kirimdepo2.php?resi=<?php echo $resi;printf("%04d",$nox);?>"><button class="btn-info">KIRIM</button></a></th>
            </tr>
          </tfoot>
        </table>
     </div>
  </div>
  <!-- /.container -->
</div>
  <!-- /.content-wrapper -->
  <footer class="main-footer"> 
  <div class="container"> 
    <div class="container"> 
    <div class="pull-right hidden-xs"> <b>Version</b> 1.0.0 </div>
    <strong>Copyright &copy; 2019 <a href="">KMS MART</a>.</strong> All rights reserved. </div>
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
<script language="JavaScript">
 
				function form_valid(theForm)
				{			
			if(theForm.kode.value == "")
						{
						alert("Kode produk kosong !");
						theForm.kode.focus();
								return(false);
					}
		<?php
  $x1="SELECT kd_produk from produk";
  $x2=mysql_query($x1);
  while ($x3=mysql_fetch_array($x2))
  {
  $kode_baru=$x3[kd_produk];
?>
else if (theForm.kode.value=="<?php echo $kode_baru;?>")
{
		}
<?php
}
?>
else
{
alert("KODE BARANG TIDAK ADA !");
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

