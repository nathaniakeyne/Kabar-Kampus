<?php
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $jurusan = $_POST['jurusan'];
    
    $minat_topik = "";
    if (isset($_POST['minat_topik'])) {
        $minat_topik = implode(', ', $_POST['minat_topik']);
    }
    
    $gender = $_POST['gender'];
    $alasan = $_POST['alasan'];

    $ambil_lama = mysqli_query($koneksi, "SELECT password FROM pendaftar WHERE id = $id");
    $data_lama = mysqli_fetch_assoc($ambil_lama);
    $password_lama = $data_lama['password'];

    // cek mau ganti pass/tidak
    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
    } else {
        $password = $password_lama;
    }

    $query = "UPDATE pendaftar SET 
                nama = '$nama',
                email = '$email',
                no_hp = '$no_hp',
                password = '$password',
                jurusan = '$jurusan',
                minat_topik = '$minat_topik',
                gender = '$gender',
                alasan = '$alasan'
              WHERE id = $id";

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>