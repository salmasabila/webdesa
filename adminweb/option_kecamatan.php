<?php
// Load file koneksi.php
include "config.php";

// Ambil data ID Provinsi yang dikirim via ajax post
$id_kota = $_POST['kota'];

// Buat query untuk menampilkan data kota dengan provinsi tertentu (sesuai yang dipilih user pada form)
$sql = mysqli_query($koneksi,"SELECT * FROM kecamatan WHERE id_kota_fk='".$id_kota."' ORDER BY nama_kecamatan");

// Buat variabel untuk menampung tag-tag option nya
// Set defaultnya dengan tag option Pilih
$html = "<option value=''>Pilih</option>";

while($data = mysqli_fetch_array($sql)){ // Ambil semua data dari hasil eksekusi $sql
	$html .= "<option value='".$data['id_kecamatan']."'>".$data['nama_kecamatan']."</option>"; // Tambahkan tag option ke variabel $html
}

$callback = array('data_kecamatan'=>$html); // Masukan variabel html tadi ke dalam array $callback dengan index array : data_kota

echo json_encode($callback); // konversi varibael $callback menjadi JSON
?>
