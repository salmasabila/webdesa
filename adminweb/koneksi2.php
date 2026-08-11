<?php
$server = '192.168.45.9:1433';
$username = 'sa';
$password = 'Kominfo1';
$con = mssql_connect($server, $username, $password);
if ($_SESSION[tahun]==2018)
mssql_select_db("simda2018");
elseif ($_SESSION[tahun]==2019)
mssql_select_db("simda2019_monev");
else {
mssql_select_db("simda2020_monev");
}
?>
