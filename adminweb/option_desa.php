<?php
// Load file koneksi.php
include "config.php";

// Ambil data ID Provinsi yang dikirim via ajax post
$id_kecamatan = $_POST['kecamatan'];

// Buat query untuk menampilkan data kota dengan provinsi tertentu (sesuai yang dipilih user pada form)
$sql = mysqli_query($koneksi,"SELECT * FROM desa WHERE id_kecamatan_fk='".$id_kecamatan."' ORDER BY nama_desa");

// Buat variabel untuk menampung tag-tag option nya
// Set defaultnya dengan tag option Pilih
$html = "<option value=''>Pilih</option>";

while($data = mysqli_fetch_array($sql)){ // Ambil semua data dari hasil eksekusi $sql
	$html .= "<option value='".$data['id_desa']."'>".$data['nama_desa']."</option>"; // Tambahkan tag option ke variabel $html
}

$callback = array('data_desa'=>$html); // Masukan variabel html tadi ke dalam array $callback dengan index array : data_kota

echo json_encode($callback); // konversi varibael $callback menjadi JSON
?>
