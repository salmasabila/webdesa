<!DOCTYPE html>
<html lang="en">
<head>
	<title>MONALISA</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="login/images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="login/vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="login/vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/css/util.css">
	<link rel="stylesheet" type="text/css" href="login/css/main.css">
<!--===============================================================================================-->
</head>
<body>
	
	<div class="limiter">
		<div class="container-login100" style="background-image: url('login/images/bg-01.jpg');">
			<div class="wrap-login100 p-l-55 p-r-55 p-t-65 p-b-54">
				<form class="login100-form validate-form" role="form" action="index3.php" method="post">
					<span class="login100-form-title p-b-49">
						MONALISA
					</span>

					<div class="wrap-input100 validate-input m-b-23" data-validate = "Username is required">
						<span class="label-input100">Username</span>
						<input class="input100" type="text" name="nama" placeholder="Tulis username">
						<span class="focus-input100" data-symbol="&#xf206;"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Password is required">
						<span class="label-input100">Password</span>
						<input class="input100" type="password" name="password" placeholder="Tulis password">
						<span class="focus-input100" data-symbol="&#xf190;"></span>
					</div>
					
                    <div class="wrap-input100 validate-input m-b-23" data-validate = "Tahun Anggaran is required">
						<span class="label-input100">Tahun Anggaran</span>
						<input class="input100" type="text" name="tahun" placeholder="Tulis Tahun Anggaran">
						<span class="focus-input100" data-symbol="&#xf206;"></span>
					</div>
                    
					<div class="text-right p-t-8 p-b-31">
						<a href="#">
							Lupa password?
						</a>
					</div>
					
					<div class="container-login100-form-btn">
						
          <div class="wrap-login100-form-btn"> 
            <div class="login100-form-bgbtn"></div>
            <button class="login100-form-btn"> Login </button>
          </div>
					</div>

					
				</form>
			</div>
		</div>
	</div>
	

	<div id="dropDownSelect1"></div>
	
<!--===============================================================================================-->
	<script src="login/vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="login/vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="login/vendor/bootstrap/js/popper.js"></script>
	<script src="login/vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="login/vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="login/vendor/daterangepicker/moment.min.js"></script>
	<script src="login/vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
	<script src="login/vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
	<script src="login/js/main.js"></script>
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
        echo "<script>window.location='index2.php'</script>";
	}
	else
	{echo "<script>window.location='index3.php'</script>";
	}
}
?> 
</body>
</html>