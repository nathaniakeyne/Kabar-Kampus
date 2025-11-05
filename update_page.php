<?php
require './proses/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM pendaftar WHERE id = $id";
$result = mysqli_query($koneksi, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

$minat_topik_array = [];
if (!empty($data['minat_topik'])) {
    $minat_topik_array = explode(', ', $data['minat_topik']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<style>
    .pencet {
        text-decoration: none;
        color: white;
    }
</style>

<body>
    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">← Kembali</a>
        </div>
    </nav>
    <br>
    <div class="d-flex justify-content-center">
        <form method="POST" action="./proses/update.php" class="w-50 bg-light p-4">
            <input type="hidden" name="id" value="<?= $data['id']; ?>">
            <h2 class="text-center">Update Data</h2>

            <div class="row mb-3">
                <div class="col">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama Anda" value="<?=($data['nama']); ?>" required>
                </div>
                <br>
                <div class="col">
                    <label for="exampleInputEmail1">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="contoh@gmail.com" value="<?=($data['email']); ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label for="nama">Nomor Telepon</label>
                    <input type="text" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx" value="<?=($data['no_hp']); ?>" required>
                </div>
                <br>
                <div class="col">
                    <label for="nama">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin ganti password">
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <label for="Jurusan">Jurusan</label>
                    <select class="form-select" name="jurusan" aria-label="Pilih Jurusan" required>
                        <option value="">Pilih Jurusan</option>
                        <option value="Informatika" <?= $data['jurusan'] == 'Informatika' ? 'selected' : ''; ?>>Informatika</option>
                        <option value="Sistem Informasi" <?= $data['jurusan'] == 'Sistem Informasi' ? 'selected' : ''; ?>>Sistem Informasi</option>
                        <option value="Teknik Industri" <?= $data['jurusan'] == 'Teknik Industri' ? 'selected' : ''; ?>>Teknik Industri</option>
                        <option value="Teknik Kimia" <?= $data['jurusan'] == 'Teknik Kimia' ? 'selected' : ''; ?>>Teknik Kimia</option>
                    </select>
                </div>
            </div>

            <hr>
            <div class="form-group-full">
                <label>Minat Topik (Bisa pilih lebih dari satu)</label><br>
                <label><input type="checkbox" name="minat_topik[]" value="Event Kampus" <?= in_array('Event Kampus', $minat_topik_array) ? 'checked' : ''; ?>> Event Kampus</label><br>
                <label><input type="checkbox" name="minat_topik[]" value="Teknologi" <?= in_array('Teknologi', $minat_topik_array) ? 'checked' : ''; ?>> Teknologi</label><br>
                <label><input type="checkbox" name="minat_topik[]" value="Politik" <?= in_array('Politik', $minat_topik_array) ? 'checked' : ''; ?>> Politik</label><br>
                <label><input type="checkbox" name="minat_topik[]" value="Musik" <?= in_array('Musik', $minat_topik_array) ? 'checked' : ''; ?>> Musik</label>
            </div>
            <br>

            <div class="form-group-full">
                <label>Gender:</label><br>
                <input type="radio" name="gender" value="Laki-laki" <?= $data['gender'] == 'Laki-laki' ? 'checked' : ''; ?> required> Laki-laki
                <input type="radio" name="gender" value="Perempuan" <?= $data['gender'] == 'Perempuan' ? 'checked' : ''; ?>> Perempuan
            </div>

            <br>

            <div>
                <label for="floatingTextarea">Alasan Bergabung</label>
                <div class="form-floating">
                    <textarea class="form-control" name="alasan" required><?=($data['alasan']); ?></textarea>
                </div>
            </div>

            <br>

            <div class="row">
                <input class="btn btn-primary col-10" type="submit" value="Update Data" name="submit">
                <a href="index.php" class="btn btn-danger col-2 text-center pencet">Batal</a>
            </div>
        </form>
    </div>

    <br>
</body>

</html>