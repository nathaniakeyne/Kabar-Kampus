<?php
require 'proses/koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM pendaftar");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pendaftar</title>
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
            padding: 20px 50px;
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
            padding: 20px 60px;
            max-width: 100%;
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: 650;
            margin-bottom: 30px;
            color: #000;
        }

        .custom-table {
            width: 90%;
            position: relative;
            background-color: white;
            border-collapse: collapse;
            border: 1px solid #dee2e6;
            box-shadow: none;
            border-radius: 0;
        }

        .custom-table thead th {
            padding: 22px 16px;
            text-align: left;
            font-weight: 600;
            color: #000;
            font-size: 20px;
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
        }

        .custom-table tbody td {
            padding: 22px 16px;
            border-bottom: 1px solid #dee2e6;
            color: #333;
            font-size: 19px;
        }

        .custom-table tbody tr:last-child td {
            border-bottom: none;
        }

        .action-buttons {
            display: flex;
            gap: 0.25rem;
        }

        .btn-action {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .btn-action.btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-action.btn-warning {
            background-color: #ffc107;
            color: #000;
        }

        .btn-action.btn-danger {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>

<body>
  <nav class="navbar bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand">Kabar Kampus</a>
      <form class="d-flex" role="search">
        <button class="btn btn-success" type="submit"> <a class="pencet" style="color: #fff;" href="registrasi.php">Form Registrasi</a></button>
      </form>
    </div>
  </nav>

    <div class="content-wrapper">
        <h1 class="dashboard-title">Dashboard Pendaftaran</h1>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="custom-table" style="margin: 0 auto; max-width: 90%;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Gender</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= ($row['id']) ?></td>
                            <td><?= ($row['nama']) ?></td>
                            <td><?= ($row['jurusan']) ?></td>
                            <td><?= ($row['gender']) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="update_page.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <a href="proses/delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div>Tidak ada data.</div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>