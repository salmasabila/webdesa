<?php 
if (!isset($koneksi)) {
    include_once "config.php";
}
if (!function_exists('encrypt')) {
    include_once "enkripsi.php";
}

include_once "components/header.php";
include_once "components/navbar.php";
