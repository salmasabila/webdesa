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
  <title>Aplikasi Siteplan</title>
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
      <h1> <small></small> </h1>
      <ol class="breadcrumb">
        <li><a href="isi_perusahaan.php"><i class="fa fa-dashboard">DAFTAR PELANGGAN</i> 
          <button type="button" class="btn btn-success"><i class="fa fa-align-center">ISI 
          PELANGGAN <?php echo $_SESSION[kd_skpd2];?></i></button>
          </a></li>
      </ol>
      </section> 
      <!-- Main content --><section class="content">
      <div style="overflow-x:auto;"> 
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr> 
              <th>NO</th>
              <th>NPWRD</th>
              <th>NIK</th>
              <th>NAMA WAJIB RETRIBUSI</th>
              <th>ALAMAT</th>
              <th>DESA</th>
              <th>KECAMATAN</th>
              <th>JENIS</th>
              <th>JUMLAH RETRIBUSI</th>
              <th>KATEGORI</th>

			  <th>EDIT</th>
			  <th>DELETE</th>
            </tr>
          </thead>
          <tbody>
            <?php $no=0;
            if ($_GET[kel]){
              $kel="and kelurahan='$_GET[kel]'";

            }else{
              $kel="";
            }
					$resultx=mysqli_query($koneksi,"SELECT * from sub_kategori where kategori='$_GET[jenis]'  order by id asc");
        
					while ($datax=mysqli_fetch_array($resultx))
					{
            $result=mysqli_query($koneksi,"SELECT * from pemohon where propinsi='$datax[id]' $kel order by id asc");
          while ($data=mysqli_fetch_array($result))
          {
            $no=$no+1;
$hr3=substr($data[tgl],8,2);
$bln2=substr($data[tgl],5,2);
$th=substr($data[tgl],0,4);

$idp=sprintf("%03d", $data[id]);

if ($data[kabupaten]==1){
  $kategori="LANGSUNG";

}else{
$kategori="TIDAK LANGSUNG";
}

          $aa=mysqli_query($koneksi,"SELECT * from kecamatan where id_kecamatan='$data[kecamatan]'");
          $aaa=mysqli_fetch_array($aa);

          $bb=mysqli_query($koneksi,"SELECT * from desa where id_desa='$data[kelurahan]'");
          $bbb=mysqli_fetch_array($bb);

          $cc=mysqli_query($koneksi,"SELECT nama from sub_kategori where id='$data[propinsi]'");
          $ccc=mysqli_fetch_array($cc);

    ?>

  
            <tr> 
              <td><?php echo $no; ?></td>
              <td> <?php echo $data [npwp]; ?></td>               
              <td> <?php echo $data [email]; ?></td>
              <td><?php echo $data[nama]; ?></td>
              <td><?php echo $data[alamat]; ?></td>
              <td><?php echo $bbb[nama_desa]; ?></td>
              <td> <?php echo $aaa[nama_kecamatan]; ?></td>
              <td> <?php echo $ccc[nama]; ?></td>
			        <td align="right"> <?php echo number_format($data[akta]); ?></td>
               <td> <?php echo $kategori; ?></td>
              

              <td><a href="edit_perusahaan.php?id=<?php echo $data['id'];?>&jenis=<?php echo $_GET[jenis];?>"> 
                <button  class="btn edit"><i class="fa fa-fw fa-check-square-o"></i></button>
                </a></td>
              <td><a href="hapus_perusahaan.php?id=<?php echo $data['id'];?>"> 
                <button  class="btn edit"><i class="fa fa-fw fa-minus-square-o"></i></button>
                </a></td>
            </tr>
            <?php
			}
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
                <th>11</th>
                <th>12</th>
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
