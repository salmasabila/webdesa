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
  <title>Aplikasi Sibares</title>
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
  <?php include "menu.php";?>
  </header> 
  <!-- Full Width Column -->
  <div class="content-wrapper"> 
    <div class="container"> 
      <!-- Content Header (Page header) -->
      <section class="content-header"> 
      <h1> <small>
         <form action="" method="post">
           <div class="input-group date"> 
            <labe>Tanggal</label>
       <SELECT name='tahun' class="form-control pull-right">
<?php

     for ($i=-6; $i<=1; $i++){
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
 </SELECT></div>
 <div class="input-group date"> 
          
            <input  type="submit" class="btn btn-primary" value="PILIH">
 </div>

</form>

      </small> </h1>
      <ol class="breadcrumb">
        <a href="simpan_transaksi.php"><input type="submit" class="btn btn-warning" value="TRANSAKSI"></a>
      </ol>
      </section> 
      <!-- Main content --><section class="content">
      <div style="overflow-x:auto;"> 
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr> 
              <th>NO</th>
              <th>NAMA PELANGGAN</th>
              <th>NPWRD</th>
              <th>ID BILING</th>
              <th>JUMLAH RETRIBUSI</th>
              <th>STATUS</th>
              <th>BULAN</th>
              <th>TAHUN</th>
			  <th>EDIT</th>
         <th>EDIT DATA</th>
			  <th>DELETE</th>
            </tr>
          </thead>
          <tbody>
            <?php $no=0;

          if ($_POST[tahun]=="")
          {
             $tahun=date('Y');
             $bulan=date('m');
          }else{
            $tahun=$_POST[tahun];
             $bulan=$_POST[bulan];
          }

					$result=mysqli_query($koneksi,"SELECT * from transaksi where bulan='$bulan' and tahun='$tahun' order by id desc");
					while ($data=mysqli_fetch_array($result))
					{
            $no=$no+1;
$hr3=substr($data[jatuh_tempo],8,2);
$bln2=substr($data[jatuh_tempo],5,2);
$th=substr($data[jatuh_tempo],0,4);

$tanggal="$hr3-$bln2-$th";

          $bb=mysqli_query($koneksi,"SELECT * from pemohon where id='$data[id_pelanggan]'");
          $bbb=mysqli_fetch_array($bb);


            $a2="SELECT * from kecamatan where id_kecamatan='$bbb[desa]'";
          $aa2=mysqli_query($koneksi,$a2);
          $aaa2=mysqli_fetch_array($aa2);

          $b2="SELECT * from desa where id_desa='$bbb[kecamatan]'";
          $bb2=mysqli_query($koneksi,$b2);
          $bbb2=mysqli_fetch_array($bb2);

         
    ?>

  
            <tr> 
              <td><?php echo $no; ?></td>
              <td><?php echo $bbb[nama]; ?></td>
              <td><?php echo $data[npwp]; ?></td>
              <td><?php echo $data[id_biling]; ?></td>
              <td><?php echo number_format($data[jumlah]); ?></td>
              <td> <?php if ($data[status]==1) echo "BELUM LUNAS";
              else echo "LUNAS"; ?></td>
                <td> <?php echo $data[bulan]; ?></td>
              <td> <?php echo $data[tahun]; ?></td>


			     
              <td><a href="p_edit_transaksi.php?id=<?php echo $data['id'];?>"> 
                <button  class="btn edit">LUNASI</i></button>
                </a></td>
                <td><a href="edit_transaksi.php?id=<?php echo $data['id'];?>"> 
                <button  class="btn edit"><i class="fa fa-fw fa-plus-square-o"></i></button>
                </a></td>
              <td><a href="hapus_transaksi.php?id=<?php echo $data['id'];?>"> 
                <button  class="btn edit"><i class="fa fa-fw fa-minus-square-o"></i></button>
                </a></td>
            </tr>
            <?php
			}
			?>
          </tbody>
          <tfoot>
            <tr> 
              <th>1</th>
              <th>2</th>
              <th>3</th>
              <th>4</th>
              <th>5</th>
              <th>6</th>
              <th>7</th>
              <th>8</th>
              <th>9</th>
              <th>10</th>
            </tr>
          </tfoot>
        </table>
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" > 
          <div class="modal-dialog" role="document"> 
            <div class="modal-content"> 
              <div class="modal-header"> 
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Foto Kegiatan</h4>
              </div>
              <div class="modal-body"> 
                <center>
                </center>
              </div>
            </div>
            <!-- /.box-body --></section>
            <!-- /.content -->
          </div>
          <!-- /.container -->
        </div>
        <div class="modal-footer"> 
          <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-wrapper -->
  
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

<!-- FastClick -->
<script src="bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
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
  
  $('#myModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // Button that triggered the modal
  var recipient = button.data('whatever') // Extract info from data-* attributes
  // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
  // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
  var modal = $(this)
  modal.find('.modal-body').html('<center><img src="upload/' + recipient + '" width="100%" height="100%"></center>')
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
