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
  <title>Admin WEB - Layanan Administrasi</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper"> 
  <header class="main-header"> 
  <?php include "menu.php";?>
  </header> 
  
  <div class="content-wrapper"> 
    <div class="container"> 
      <section class="content-header"> 
      <h1> Layanan Administrasi <small>Daftar Pengajuan</small> </h1>
      <ol class="breadcrumb">
        <li></li>
      </ol>
      </section> 
      
      <section class="content">
      <div style="overflow-x:auto;"> 
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr> 
              <th>NO</th>
              <th>NIK</th>
              <th>NAMA</th>
              <th>TANGGAL</th>
              <th>JENIS SURAT</th>
              <th>PESAN</th>
              <th>WAKTU SUBMIT</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $no=0;
            $result=mysqli_query($koneksi,"SELECT * from layanan_administrasi order by id desc");
            while ($data=mysqli_fetch_array($result))
            {
              $no=$no+1;
            ?>
            <tr> 
              <td><?php echo $no; ?></td>
              <td><?php echo htmlspecialchars($data['nik']); ?></td>
              <td><?php echo htmlspecialchars($data['nama']); ?></td>
              <td><?php echo htmlspecialchars($data['tanggal']); ?></td>
              <td><?php echo htmlspecialchars($data['jenis_surat']); ?></td>
              <td><?php echo htmlspecialchars($data['pesan']); ?></td>
              <td><?php echo htmlspecialchars($data['created_at']); ?></td>
            </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      </div>
      </section>
    </div>
  </div>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script>
  $(function () {
    $('#example1').DataTable({
      "order": [[ 0, "asc" ]]
    })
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
