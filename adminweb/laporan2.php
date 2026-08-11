<?php
session_start();
include "koneksi.php";
include "koneksi2.php";
include('lib/fs_kalender.php');

if (!empty ($_SESSION[pengguna]) AND !empty ($_SESSION[tahun]))
{
$tgl=date('Y-m-d');
$bulan=substr($tgl,5,2);
$xxx=substr($tgl,0,4);
$nama_bulan=namabulan("P",$bulan); 
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>E_MONEV | BAGIAN PEMBANGUNAN KAB SRAGEN</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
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
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
<style>
/* Style the Image Used to Trigger the Modal */
#myImg {
  border-radius: 5px;
  cursor: pointer;
  transition: 0.3s;
}

#myImg:hover {opacity: 0.7;}

  </style>
</head>
<body class="hold-transition skin-blue sidebar-mini">
  <!-- Content Wrapper. Contains page content -->
      <div class="box"> 
      <div class="box-header"> </div>
      <div class="callout callout-info">  
<table>
<tr><td>SKPD</td><td>:</td><td><?php echo $_SESSION['nama_unit']; ?></td></tr>
<tr><td>BULAN</td><td>:</td><td><?php echo $nama_bulan; ?>&nbsp;&nbsp; <?php echo $_SESSION[tahun]; ?></td></tr>
</table>
	  </div>
      <!-- /.box-body -->
	      <a href="laporan.php" class="btn btn-primary">Print</a> 

    </div>
    <!-- /.box -->
  </div>
                 <div class="table-responsive">

          
      <table id="example1"  class="table table-bordered table-striped">
        <thead>
<tr bgcolor="#00CCFF"><th rowspan="2">NO</th><th rowspan="2">NAMA PROGRAM/KEGIATAN</th><th>SUMBER DANA APBD Kab/DAK/BANKEU Prov.</th><th colspan="2">NILAI ANGGARAN</th><th colspan="4">REALISASI KEUANGAN</th><th>REALISASI FISIK</th><th>TARGET  FISIK</th><th>KORELASI</th><th rowspan="2">Permasalahan</th><th rowspan="2">Tindak Lamjut</th><th rowspan="2">Dampak</th><th rowspan="2">Foto 0%</th><th rowspan="2">Foto 30%</th><th rowspan="2">Foto 100%</th></tr>
<tr bgcolor="#00CCFF"><th>(tulis salah satu)</th><th>PAGU</th><th>NILAI KONTRAK</th><th>SPMU(RP.)</th><th>%</th><th>SPJ (RP.)</th><th>%</th><th>%</th><th>%</th><th>(tulis angka)</th></tr>
        </thead>
 <tbody>       
<?php
$no=0;
$query2="SELECT * from monev_rinc where Kd_Urusan=$_SESSION[Kd_Urusan] and Kd_Bidang=$_SESSION[Kd_Bidang] and Kd_Unit=$_SESSION[Kd_Uning] and Kd_Sub=$_SESSION[Kd_Sub]  and tahun='$_SESSION[tahun]'";
$result2=mysql_query($query2);
while ($data2=mysql_fetch_array($result2))
{
$no=$no+1;
$urusan=substr($data2[ID_Prog],0,1);
$prog=substr($data2[ID_Prog],1,2); 
$urusan=sprintf("%02d", $urusan);
$kd_bidang=sprintf("%02d", $data2[Kd_Bidang]);
$kd_unit=sprintf("%02d", $data2[Kd_Unit]);
$kd_sub=sprintf("%02d", $data2[Kd_Sub]);
$kd_prog=sprintf("%02d", $prog);
$kd_keg=sprintf("%02d", $data2[Kd_Keg]);
$kd_ref_1=sprintf("%02d", $data2[Kd_Rek_1]);
$kd_ref_2=sprintf("%02d", $data2[Kd_Rek_2]);	
$kd_ref_3=sprintf("%02d", $data2[Kd_Rek_3]);	
$kd_ref_4=sprintf("%02d", $data2[Kd_Rek_4]);	
$kd_ref_5=sprintf("%02d", $data2[Kd_Rek_5]);
$no_rinc=sprintf("%02d", $data2[No_Rinc]);
$no_id=sprintf("%02d", $data2[No_ID]);					
?>

<tr>
<th><?php echo "$urusan.$kd_bidang.$kd_unit.$kd_sub.$kd_prog.$kd_keg.$kd_ref_1.$kd_ref_2.$kd_ref_3.$kd_ref_4.$kd_ref_5.$no_rinc.$no_id"; ?></th>
<th><?php 
        $query="SELECT * from Ta_Belanja_Rinc_Sub where Kd_Urusan=$data2[Kd_Urusan] and 
Kd_Bidang=$data2[Kd_Bidang] and 
Kd_Unit=$data2[Kd_Unit] and 
Kd_Sub=$data2[Kd_Sub] and 
Kd_Prog=$data2[Kd_Prog] and 
ID_Prog=$data2[ID_Prog] and 
Kd_Keg=$data2[Kd_Keg] and 
Kd_Rek_1=$data2[Kd_Rek_1] and 
Kd_Rek_2=$data2[Kd_Rek_2] and 
Kd_Rek_3=$data2[Kd_Rek_3] and 
Kd_Rek_4=$data2[Kd_Rek_4] and 
Kd_Rek_5=$data2[Kd_Rek_5] and 
No_Rinc=$data2[No_Rinc] and 
No_ID=$data2[No_ID]  and Tahun='$_SESSION[tahun]'";
	$result=mssql_query($query);
	$data=mssql_fetch_array($result);

echo $data[Keterangan]; ?></th>
<th><?php echo $data2[kd_sumber]; ?></th>
<th><?php $angka=pecahan($data[Total]); echo "$angka"; ?></th>
<th><?php echo pecahan($data2[nilai_kontrak]); ?>						
</th>
<th>
<?php echo pecahan($data2[spmu]); ?>	

</th>
<th><?php
if ($data2[spmu]==0  ){ echo "0 %";}else{
						$persen= ($data2[spmu]/$data2[nilai_kontrak]) * 100;
						echo round($persen,2); echo "%";
						} ?>						
</th>
<th>
<?php echo pecahan($data2[spj]); ?>						
</th>
<th><?php
if ($data2[spj]==0){ echo "0 %";}else{
						$persen= ($data2[spj]/$data2[nilai_kontrak]) * 100;
						echo round($persen,2); echo "%";
						} ?>	
</th>
<th><?php echo $data2[realisasi_fisik]; ?></th>
<th><?php echo $data2[target_fisik]; ?></th>
<th><?php echo $data2[korelasi]; ?></th>
<th><?php echo $data2[permasalahan]; ?></th>
<th><?php echo $data2[tindak_lanjut];?></th>
<th><?php echo $data2[dampak]; echo $data2[ID_Prog];?></th>
<th>
<button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#myModal" data-whatever="<?php echo $data2[foto0];?>">FOTO</button>

	    
</th>
<th>
<button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#myModal2" data-whatever="<?php echo $data2[foto30];?>">FOTO</button>

	    
</th>
<th>
<button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#myModal3" data-whatever="<?php echo $data2[foto100];?>">FOTO</button>

</th>
</tr>
<?php
}
?>
</tbody>
</table>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" >
<div class="modal-dialog" role="document"> 
          <div class="modal-content"> 
            <div class="modal-header"> 
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title" id="myModalLabel">Foto 0 %</h4>
            </div>
            <div class="modal-body"> 
              <center>
			   
              </center>
            </div>
            <div class="modal-footer"> 
              <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
          </div>
        </div>
	</div>

<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog" role="document"> 
          <div class="modal-content"> 
            <div class="modal-header"> 
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title" id="myModalLabel">Foto 30 %</h4>
            </div>
            <div class="modal-body"> 
              
            </div>
            <div class="modal-footer"> 
              <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
          </div>
        </div>
	</div>

<div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	    <div class="modal-dialog" role="document"> 
          <div class="modal-content"> 
            <div class="modal-header"> 
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title" id="myModalLabel">Foto 100 %</h4>
            </div>
            <div class="modal-body"> 
            </div>
            <div class="modal-footer"> 
              <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
          </div>
        </div>
	</div>

    </div>
    <!-- /.row -->
    <!-- /.content -->
    <div class="box"> 
      <div class="box-header"> </div>
      <div class="callout callout-info"> <b>Version</b> 1.0 <strong>Copyright 
        &copy; 2018 <a href="https://kominfo.sragenkab.go.id">Dinas Komunikasi 
        dan Infromatika</a>.</strong> Kabupaten Sragen. </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
        <!-- /.col -->
     
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- DataTables -->
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- page script -->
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
  modal.find('.modal-body').html('<center><img src="upload/' + recipient + '" width="500" height="400"></center>')
})

$('#myModal2').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // Button that triggered the modal
  var recipient = button.data('whatever') // Extract info from data-* attributes
  // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
  // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
  var modal = $(this)
  modal.find('.modal-body').html('<center><img src="upload/' + recipient + '" width="500" height="400"></center>')
})

$('#myModal3').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // Button that triggered the modal
  var recipient = button.data('whatever') // Extract info from data-* attributes
  // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
  // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
  var modal = $(this)
  modal.find('.modal-body').html('<center><img src="upload/' + recipient + '" width="500" height="400"></center>')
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
else
$pecahan=substr($uang,0,$pjg-9).",".substr($uang,$pjg-9,3).",".substr($uang,$pjg-6,3).",".substr($uang,$pjg-3,3);
return $pecahan;
}
?>		

