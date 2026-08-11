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
  <title>Admin Web </title>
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
        <li><a href="impor_penduduk.php">
          <button type="button" class="btn btn-primary">IMPOR</button>
          </a></li>
          <li><a href="isi_penduduk.php">
          <button type="button" class="btn btn-success">TAMBAH</button>
          </a></li>
      </ol>
      </section> 
      <!-- Main content --><section class="content">
      <div style="overflow-x:auto;"> 
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>NO</th> 
              <th>Kebayanan</th>
              <th>Dukuh</th> 
              <th>RW</th>
              <th>RT</th>
              <th>NIK</th>
              <th>NO KK</th>
              <th>Tanggal Lahir</th>
              <th>Nama</th>
              <th>Jenis Kelamin</th>
              <th>Pendidikan</th>
              <th>Pekerjaan</th>
              <th>agama</th>
              <th>status</th>
              <th>golongan darah</th>
              <th>EDIT</th>
              <th>DELETE</th>
            </tr>
          </thead>
          <tbody>
            <?php $no=0;
					$result=mysqli_query($koneksi,"SELECT * from penduduk order by id");
					while ($data=mysqli_fetch_array($result))
					{
            $no=$no+1;

            
            $b=mysqli_query($koneksi,"SELECT * from dukuh where id='$data[dukuh]'");
            $bb=mysqli_fetch_array($b);
          ?>
            <tr> 
              <td><?php echo $no; ?></td>
              <td> <?php echo $data['kebayanan']; ?></td>
              <td><?php echo $data['dukuh'];?></td>
              <td><?php echo $data['rw']; ?></td>
              <td><?php echo $data['rt']; ?></td>
              <td><?php echo $data['nik']; ?></td>
              <td><?php echo $data['nokk']; ?></td>
              <td><?php echo $data['tgl']; ?></td>
              <td><?php echo $data['nama']; ?></td>
              <td><?php echo $data['jk']; ?></td>
              <td><?php echo $data['pendidikan']; ?></td>
              <td><?php echo $data['pekerjaan']; ?></td>
              <td><?php echo $data['agama']; ?></td>
              <td><?php echo $data['status']; ?></td>
               <td><?php echo $data['darah']; ?></td>
                
              <td><a href="edit_penduduk.php?id=<?php echo $data['id'];?>"> 
                <button  class="btn edit"><i class="fa fa-fw fa-check-square-o"></i></button>
                </a></td>
              <td><a href="hapus_penduduk.php?id=<?php echo $data['id'];?>"> 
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
              <th>11</th>
            </tr>
          </tfoot>
        </table>
       
            <!-- /.box-body --></section>
            <!-- /.content -->
          </div>
          <!-- /.container -->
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
