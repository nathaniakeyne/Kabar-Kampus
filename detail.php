<?php
require 'proses/koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM pendaftar WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

$minat_topik = $data['minat_topik'] ?: 'Tidak ada';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #fff;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #e9ecef;
            padding: 10px 20px;
            border-bottom: 1px solid #dee2e6;
        }

        .navbar-brand {
            font-weight: 600;
            color: #000;
            font-size: 25px;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
            padding: 8px 16px;
            font-size: 16px;
            font-weight: 500;
        }

        .content-wrapper {
            padding: 30px 20px;
            max-width: 100%;
        }

        .card {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(228, 224, 224, 0.05);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #000;
        }

        .detail-item {
            margin-bottom: 12px;
            font-size: 1rem;
            color: #333;
        }

        .detail-label {
            font-weight: 600;
            display: inline-block;
            min-width: 120px;
        }

        .btn-dark {
            background-color: #212529;
            border: none;
            padding: 8px 16px;
            font-size: 16px;
            font-weight: 500;
        }

        .btn-dark:hover {
            background-color: #1c1f23;
        }
    </style>
</head>

<body>
    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand">Kabar Kampus</a>
            <form class="d-flex" role="search">
                <button class="btn btn-success" type="submit">
                    <a class="pencet text-white text-decoration-none" href="registrasi.php">Form Registrasi</a>
                </button>
            </form>
        </div>
    </nav>

    <div class="content-wrapper">
        <div class="mx-auto" style="max-width: 90%;">
            <div class="card">
                <h5 class="card-title">Data Pendaftar</h5>

                <div class="detail-item">
                    <span class="detail-label">ID:</span> <?= ($data['id']) ?>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nama:</span> <?= ($data['nama']) ?>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email:</span> <?= ($data['email']) ?>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nomor Telepon:</span> <?= ($data['no_hp']) ?>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Password:</span> <?= ($data['password']) ?>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Jurusan:</span> <?= ($data['jurusan']) ?>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Minat Topik:</span> <?= ($minat_topik) ?>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Gender:</span> <?= ($data['gender']) ?>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Alasan:</span> <?= ($data['alasan']) ?>
                </div>
            </div>

            <a href="index.php" class="btn btn-dark mt-3">
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>