<?php
$server = "localhost";
$user = "root";
$password = "";
$nama_db = "rungkad";

$koneksi = mysqli_connect("localhost","root","","rungkad");

if ( !$koneksi ){
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>