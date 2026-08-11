<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Emonev - Login</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
	<!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->
</head>
<body bgcolor="#33CCFF">

	<div class="row">
		<div class="col-xs-10 col-xs-offset-1 col-sm-10 col-sm-offset-2 col-md-4 col-md-offset-4">
		
			<div class="panel panel-orange">
			
            
				<div class="panel-heading">SI-MONEV</div>
				
				<div class="panel-body">
					<form role="form" action="index.php" method="post">
						<fieldset>
							<div class="form-group">
								<input class="form-control" placeholder="Username" name="nama" type="text" autofocus="">
							</div>
							<div class="form-group">
								<input class="form-control" placeholder="Password" name="password" type="password" value="">
							</div>
							<div class="form-group">
								<input class="form-control" placeholder="Tahun Anggaran" name="tahun" type="text" value="">
							</div>
							<div class="form-group">
							 <button class="btn btn-info">Login</button>
							</div>
							</fieldset>
					</form>
				</div>
	
            
				<div class="panel-heading">Diskominfo Kab. Sragen</div>
				
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->	
	
<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	 <?php
require("koneksi.php");

if(isset($_POST['nama']))
{

	$spf=sprintf("Select * from pengguna where username='%s' and password='%s' and Tahun='%s'",$_POST['nama'],md5($_POST['password']),$_POST['tahun']);
	//$spf=sprintf("Select * from user where users='%s' and pass='%s' ",$_POST['username'],md5($_POST['password']));
	$rs=mysql_query($spf);
	$rw=mysql_fetch_array($rs);
	$rc=mysql_num_rows($rs);
	
	if($rc==1)
	{
     session_start();
     //session_register("pengguna");
     //session_register("password");
     //session_register("id");
	 //session_register("skpd");
		$_SESSION['pengguna']=$rw['username'];
		$_SESSION['password']=$rw['password'];
		$_SESSION['tahun']=$rw['Tahun'];
		$_SESSION['nama_unit']=$rw['nama_unit'];
		$_SESSION['Kd_Urusan']=$rw['Kd_Urusan'];
		$_SESSION['Kd_Bidang']=$rw['Kd_Bidang'];
		$_SESSION['Kd_Uning']=$rw['Kd_Unit'];
		$_SESSION['Kd_Sub']=$rw['Kd_Sub'];
		//$_SESSION['email']=$rw['email'];
		$_SESSION['id']=$rw['id'];
		//echo "<script>window.location='konten.php?nik=$pwd'</script>";
        echo "<script>window.location='index2.php'</script>";
	}
	else
	{echo "<script>window.location='index.php'</script>";
	}
}
?> 
</body>
</html>
