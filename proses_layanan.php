<?php
include "config.php";
include "enkripsi.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid.']);
    exit;
}

$id = $_POST['jenis_layanan_id'] ?? '';
$nama = mysqli_real_escape_string($koneksi, $_POST['nama'] ?? '');
$tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal'] ?? '');
$pesan = mysqli_real_escape_string($koneksi, $_POST['pesan'] ?? '');

if (empty($nama) || empty($tanggal)) {
    echo json_encode(['status' => 'error', 'message' => 'Data Nama dan Tanggal wajib diisi.']);
    exit;
}

try {
    if ($id == '12') { // Survei
        $nilai = mysqli_real_escape_string($koneksi, $_POST['nilai'] ?? '0');
        if (empty($nilai)) {
            echo json_encode(['status' => 'error', 'message' => 'Tingkat kepuasan wajib diisi.']);
            exit;
        }
        $query = "INSERT INTO layanan_survei (nama, tanggal, nilai, pesan) VALUES ('$nama', '$tanggal', '$nilai', '$pesan')";
        
    } elseif ($id == '15') { // Administrasi
        $jenis_surat = mysqli_real_escape_string($koneksi, $_POST['jenis_surat'] ?? '');
        if (empty($jenis_surat)) {
            echo json_encode(['status' => 'error', 'message' => 'Jenis surat wajib diisi.']);
            exit;
        }
        $query = "INSERT INTO layanan_administrasi (nama, tanggal, jenis_surat, pesan) VALUES ('$nama', '$tanggal', '$jenis_surat', '$pesan')";
        
    } elseif ($id == '16') { // Aduan
        $kategori_aduan = mysqli_real_escape_string($koneksi, $_POST['kategori_aduan'] ?? '');
        if (empty($kategori_aduan) || empty($pesan)) {
            echo json_encode(['status' => 'error', 'message' => 'Kategori dan Detail aduan wajib diisi.']);
            exit;
        }
        $query = "INSERT INTO layanan_aduan (nama, tanggal, kategori_aduan, pesan) VALUES ('$nama', '$tanggal', '$kategori_aduan', '$pesan')";
        
    } elseif ($id == '17') { // Daring
        $jenis_layanan = mysqli_real_escape_string($koneksi, $_POST['jenis_layanan'] ?? '');
        if (empty($jenis_layanan)) {
            echo json_encode(['status' => 'error', 'message' => 'Jenis layanan wajib diisi.']);
            exit;
        }
        $query = "INSERT INTO layanan_daring (nama, tanggal, jenis_layanan, pesan) VALUES ('$nama', '$tanggal', '$jenis_layanan', '$pesan')";
        
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Jenis layanan tidak valid.']);
        exit;
    }

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Pengajuan layanan berhasil dikirim!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data ke database.']);
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
}
?>
