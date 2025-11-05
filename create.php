<?php
require './proses/koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $password = $_POST['password'];
    $jurusan = $_POST['jurusan'];
    
    $minat_topik = "";
    if (isset($_POST['minat_topik'])) {
        $minat_topik = implode(', ', $_POST['minat_topik']);
    }
    
    $gender = $_POST['gender'];
    $alasan = $_POST['alasan'];
    
    $query = "INSERT INTO pendaftar (nama, email, no_hp, password, jurusan, minat_topik, gender, alasan, created_at) 
              VALUES ('$nama', '$email', '$no_hp', '$password', '$jurusan', '$minat_topik', '$gender', '$alasan', NOW())";
    
    if (mysqli_query($koneksi, $query)) {
        header("location: index.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
} else {
    header("location: registrasi.php");
}
?>