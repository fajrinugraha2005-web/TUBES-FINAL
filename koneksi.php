<?php
$koneksi = new mysqli("localhost", "root", "", "UMKM_db");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

?>