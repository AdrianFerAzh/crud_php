<?php
$host = "localhost";
$user = "root";       // default user XAMPP
$pass = "";           // password biasanya kosong di XAMPP
$db   = "db_mahasiswa";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
