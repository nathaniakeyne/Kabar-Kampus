<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "tugas3";

//var inti konek ke database
$koneksi = new mysqli($hostname, $username, $password, $database); 

if($koneksi->connect_error) {
    die("maaf koneksi gagal:". $koneksi->connect_error);
}
?>
