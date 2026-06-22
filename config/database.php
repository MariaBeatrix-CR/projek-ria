<?php

$host = "localhost";
$username = "root";
$password = "";
$database ="surat_masuk_keluar";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi GAGAL: ". mysqli_connect_error());
}

?>