<?php 
include "koneksi.php";
include "koneksi2.php";
include('lib/fs_kalender.php');
$tgl=date('Y-m-d');
$bulan=substr($tgl,5,2);
$tahun=substr($tgl,0,4);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Monev</title>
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
  <link href="css/fonts.css" rel="stylesheet" type="text/css">
  <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link href="assets/css/keen-static.css" rel="stylesheet" type='text/css' />
  <link href="assets/css/keen-dashboards.css" rel="stylesheet" type='text/css' />


  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-blue sidebar-mini">
            <div class="alert alert-info alert-dismissible"> 
    <div class="container">

      <header class="navbar navbar-static">
        <div class="navbar-header">
		<img src="css/logo.png" width="175" height="80">
        </div>
		<?php include"nav.php"; ?>
      </header>
	  </div>
	  </div>
<div class="box-body">
                <div class="form-group">
<select name="tahun_anggaran" class="form-control input-lg">
        
		   <option values="2018">2020</option>

</div>

</div>
          </select>

	  <div class="table-responsive">
<br>
<br>
          
            <table id="example1" class="table table-bordered table-striped">
              <thead>
<tr bgcolor="#00CCFF"><th>NO</th><th>NAMA PROGRAM/KEGIATAN</th><th>SUMBER DANA APBD Kab/DAK/BANKEU Prov.</th><th>DETAIL</th></tr>
        </thead>
              <tbody>
<?php
$no=0;
$query2="SELECT * from monev_rinc where tahun='2020'";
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
No_ID=$data2[No_ID]  and Tahun='2020'";
	$result=mssql_query($query);
	$data=mssql_fetch_array($result);

echo $data[Keterangan]; ?></th>
<th><?php echo $data2[kd_sumber]; ?></th>

<th>
<button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#myModal" data-whatever="<?php echo $data2[foto0];?>" data-whatever2="<?php echo $data2[foto30];?>" data-whatever3="<?php echo $data2[foto100];?>" data-judul="Detail Kegiatan"
data-namakeg = "<?php echo $data[Keterangan]; ?>" data-sumberdana ="<?php echo $data2[kd_sumber]; ?>" data-pagu = "<?php $angka=pecahan($data[Total]); echo "$angka"; ?>" data-nilaikontrak = "<?php echo pecahan($data2[nilai_kontrak]); ?>" data-spmu = "<?php echo pecahan($data2[spmu]); ?>" data-persenspmu = "<?php
if ($data2[spmu]==0  ){ echo "0 %";}else{
						$persen= ($data2[spmu]/$data2[nilai_kontrak]) * 100;
						echo round($persen,2); echo "%";
						} ?>" data-spj = "<?php echo pecahan($data2[spj]); ?>" data-persenspj = "<?php
if ($data2[spj]==0){ echo "0 %";}else{
						$persen= ($data2[spj]/$data2[nilai_kontrak]) * 100;
						echo round($persen,2); echo "%";
						} ?>	" data-realisasifisik = "<?php echo $data2[realisasi_fisik]; ?>" data-targetfisik = "<?php echo $data2[target_fisik]; ?>" data-korelasi = "<?php echo $data2[korelasi]; ?>" data-permasalahan = "<?php echo $data2[permasalahan]; ?>" data-tidaklanjut = "<?php echo $data2[tindak_lanjut];?>" data-dampak = "<?php echo $data2[dampak];?>"><font color="#ff7f00">DETAIL</font></button>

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
              <h4 class=modal-title ></h4>
            </div>
            <div class="modal-body"> 
			<table>
			<tr><td>NAMA PROGRAM/KEGIATAN</td><td> : </td>
			<td><div class=modal-namakeg></div></td></tr>
			<tr><td>SUMBER DANA</td><td> : </td>
			<td><div class=modal-sumber_dana></div></td></tr>
			<tr><td>NILAI ANGGARAN PAGU</td><td> : </td>
			<td><div class=modal-pagu></div></td></tr>
			<tr><td>NILAI ANGGARAN NILAI KONTAK</td><td> : </td>
			<td><div class=modal-nilai_kontrak></div></td></tr>
			<tr><td>REALISASI KEUANGAN SPMU</td><td> : </td>
			<td><div class=modal-spmu></div></td></tr>
			<tr><td> % </td><td> : </td>
			<td><div class=modal-persen_spmu></div></td></tr>
			<tr><td>REALISASI KEUANGAN SPJ</td><td> : </td>
			<td><div class=modal-spj></div></td></tr>
			<tr><td>%</td><td> : </td>
			<td><div class=modal-persen_spj></div></td></tr>
			<tr><td>REALISASI FISIK %</td><td> : </td>
			<td><div class=modal-realisasi_fisik></div></td></tr>
			<tr><td>TARGET FISIK %</td><td> : </td>
			<td><div class=modal-target_fisik></div></td></tr>
			<tr><td>KORELASI</td><td> : </td>
			<td><div class=modal-korelasi></div></td></tr>
			<tr><td>Permasalahan</td><td> : </td>
			<td><div class=modal-permasalahan></div></td></tr>
			<tr><td>Tindak Lanjut</td><td> : </td>
			<td><div class=modal-tidak_lanjut></div></td></tr>
			<tr><td>Dampak</td><td> : </td>
			<td><div class=modal-dampak></div></td></tr>
			</table>
                        <table>
                        <tr><td>Foto 0 %</td><td>Foto 30 %</td>
                        <tr><td><div class=img_modal></td><td><div class=img_modal2></td></tr>
                        <tr><td>Foto 100%</td><td></td></tr>
                        <tr><td><div class=img_modal3></td><td></td></tr>
                        </table>
                        
			<center>
			   
              </center>
            </div>
            <div class="modal-footer"> 
              <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
          </div>
        </div>
	</div>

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
  var button = $(event.relatedTarget); // Button that triggered the modal
  var recipient = button.data('whatever'); // Extract info from data-* attributes
  var recipient2 = button.data('whatever2');
  var recipient3 = button.data('whatever3');
  var r_judul = button.data('judul');
  var r_namakeg = button.data('namakeg');
  var r_sumber_dana = button.data('sumberdana');
  var r_pagu = button.data('pagu');
  var r_nilai_kontrak = button.data('nilaikontrak');
  var r_spmu = button.data('spmu');
  var r_persen_spmu = button.data('persenspmu');
  var r_spj = button.data('spj');
  var r_persen_spj = button.data('persenspj');
  var r_realisasi_fisik = button.data('realisasifisik');
  var r_target_fisik = button.data('targetfisik');
  var r_korelasi = button.data('korelasi');
  var r_permasalahan = button.data('permasalahan');
  var r_tindak_lanjut = button.data('tidaklanjut');
  var r_dampak = button.data('dampak');

  // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
  // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
  var modal = $(this);
  
   // Update the dynamic portions of the modal dialog.
  modal.find('.modal-title').text(r_judul);
  modal.find('.modal-namakeg').text(r_namakeg);
  modal.find('.modal-sumber_dana').text(r_sumber_dana);
  modal.find('.modal-pagu').text(r_pagu);
  modal.find('.modal-nilai_kontrak').text(r_nilai_kontrak);
  modal.find('.modal-spmu').text(r_spmu);
  modal.find('.modal-persen_spmu').text(r_persen_spmu);
  modal.find('.modal-spj').text(r_spj);
  modal.find('.modal-persen_spj').text(r_persen_spj);
  modal.find('.modal-realisasi_fisik').text(r_realisasi_fisik);
  modal.find('.modal-target_fisik').text(r_target_fisik);
  modal.find('.modal-korelasi').text(r_korelasi);
  modal.find('.modal-permasalahan').text(r_permasalahan);
  modal.find('.modal-tidak_lanjut').text(r_tindak_lanjut);
  modal.find('.modal-dampak').text(r_dampak);
  modal.find('.img_modal').html('<center><img src="upload/' + recipient + '" width="250" height="175"></center>');
  modal.find('.img_modal2').html('<center><img src="upload/' + recipient2 + '" width="250" height="175"></center>');
  modal.find('.img_modal3').html('<center><img src="upload/' + recipient3 + '" width="250" height="175"></center>');
})
</script>
</div>
</body>
</html>
<?php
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