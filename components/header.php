<!DOCTYPE html>
<html lang="id">
<?php 
// Jika config.php belum di-include, panggil di sini
if (!isset($koneksi)) {
    include_once "config.php";
}
if (!function_exists('encrypt')) {
    include_once "enkripsi.php";
}

// Gunakan Prepared Statement jika memungkinkan, atau minimal error handling yang baik
try {
    $a = mysqli_query($koneksi, "SELECT * FROM profil LIMIT 1");
    $aa = mysqli_fetch_array($a);
} catch (Exception $e) {
    // Jika profil belum ada atau tabel error, siapkan array kosong
    $aa = ['nama' => 'Desa Bentak', 'alamat' => '-', 'telp' => '-', 'email' => '-', 'twit' => '#', 'fb' => '#', 'puas' => '#', 'ig' => '#'];
}
?>
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?> - Website Resmi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website Resmi <?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?>. Portal informasi dan layanan publik pemerintah desa.">
    <meta name="keywords" content="desa, <?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?>, pemerintahan desa, layanan publik, desa bentak sragen">
    <meta name="author" content="Pemerintah <?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?>">
    
    <!-- Open Graph SEO -->
    <meta property="og:title" content="<?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?> - Website Resmi">
    <meta property="og:description" content="Portal informasi dan layanan publik <?= htmlspecialchars($aa['nama'] ?? 'Desa Bentak'); ?>.">
    <meta property="og:type" content="website">

    <!-- Favicon -->
    <link href="img/sragen.ico" rel="icon">

    <!-- Google Web Fonts (Poppins) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Owl Carousel & Animate.css -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">

    <!-- Custom Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        /* Navbar Modern Styling */
        .navbar {
            transition: all 0.4s ease;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }
        .navbar-brand img {
            max-height: 40px;
        }
        .nav-link {
            font-weight: 500;
            color: var(--dark-text) !important;
            padding: 10px 15px !important;
            transition: color 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary) !important;
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .dropdown-item:hover {
            background-color: var(--background);
            color: var(--primary);
        }
        /* Topbar styling */
        .topbar {
            background-color: var(--primary);
            color: white;
            font-size: 0.85rem;
        }
        .topbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }
        .topbar a:hover {
            color: var(--accent);
        }
    </style>
</head>
<body>
