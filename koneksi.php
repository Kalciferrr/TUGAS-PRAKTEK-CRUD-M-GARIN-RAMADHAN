<?php
// koneksi.php - sesuaikan credentials jika perlu
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'profil_db';

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
// helper: escape
function esc($v) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, trim($v));
}
?>