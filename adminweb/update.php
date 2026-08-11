
<?PHP
include "config.php";
$result=mysqli_query($koneksi,"SELECT * from pemohon ");
					while ($data=mysqli_fetch_array($result))

{
$cc=mysqli_query($koneksi,"SELECT * from sub_kategori where id='$data[propinsi]'");
$ccc=mysqli_fetch_array($cc);

$query="UPDATE pemohon SET kategori='$ccc[kategori]' where id='$data[id]'";

	
        
        if (mysqli_query($koneksi,$query))
        {

	    }else{
	    	echo "GAGAL".$query;
	    }

}
?>