<?php
include "config.php";

$result=mysqli_query($koneksi,"SELECT * from desa where id_kecamatan_fk like '%3314%'");
					while ($data=mysqli_fetch_array($result))
					{
						$query2="UPDATE menara set desa='$data[id_desa]' where desa='$data[nama_desa]'";
                        mysqli_query($koneksi,$query2);
					}
?>