<?php
session_start();
include 'config.php';
$username=$_SESSION['username'];
session_destroy();
echo "<script>window.location='index.php'</script>";
?>