<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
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
            <a class="navbar-brand" href="/index.php">← Kembali</a>
        </div>
    </nav>
    <br>
    <div class="d-flex justify-content-center">
        <form method="POST" action ="create.php" class="w-50 bg-light p-4">
            <h2 class="text-center">Formulir Pendaftaran Akun</h2>

            <div class="row mb-3">
                <div class="col">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama Anda">

                </div>
                <br>
                <div class="col">
                    <label for="exampleInputEmail1">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="contoh@gmail.com">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col ">
                    <label for="nama">Nomor Telepon</label>
                    <input type="text" class="form-control" name="no_hp"
                        placeholder="08xxxxxxxxxx">
                </div>

                <br>

                <div class="col ">
                    <label for="nama">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Masukkan Password">
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <label for="Jurusan">Jurusan</label>
                    <select class="form-select" name="jurusan" aria-label="Pilih Jurusan">
                        <option selected>Pilih Jurusan</option>
                        <option value="Informatika">Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Teknik Industri">Teknik Industri</option>
                        <option value="Teknik Kimia">Teknik Kimia</option>
                    </select>
                </div>
            </div>

            <hr>
            <div class="form-group-full">
                <label>Minat Topik (Bisa pilih lebih dari satu)</label><br>
                <label><input type="checkbox" name="minat_topik[]" value="Event Kampus"> Event Kampus</label><br>
                <label><input type="checkbox" name="minat_topik[]" value="Teknologi"> Teknologi</label><br>
                <label><input type="checkbox" name="minat_topik[]" value="Politik"> Politik</label><br>
                <label><input type="checkbox" name="minat_topik[]" value="Musik"> Musik</label>
            </div>
            <br>

            <div class="form-group-full">
                 <label>Gender:</label><br>
                <input type="radio" name="gender" value="Laki-laki" required> Laki-laki
                <input type="radio" name="gender" value="Perempuan"> Perempuan
            </div>

            <br>

            <div>
                <label for="floatingTextarea">Alasan Bergabung</label>
                <div class="form-floating">
                    <!-- <label for="floatingTextarea">Alasan anda bergabung</label> -->
                    <textarea class="form-control" placeholder="Leave a comment here" name="alasan"></textarea>
                </div>
            </div>

            <br>

            <div class="row">
                <input class="btn btn-primary col-10" type="submit" value="Registrasi" name="submit" name="submit">
                <input class="btn btn-danger col-2" type="reset" value="Reset">
            </div>
        </form>
    </div>

    <br>
</body>

</html>