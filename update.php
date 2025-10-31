<?php 
    include "config/koneksi.php";

    $id = $_GET['id'];

    $sql = "SELECT * FROM mahasiswa WHERE id='$id'";
    $result = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .a {
            padding-right: 20px;
        }

        .def {
            margin-left: 200px;
            margin-right: 200px;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
        crossorigin="anonymous"></script>



    <header class="p-3 text-bg-dark ">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start"> <a
                    href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none"> <svg
                        class="bi me-2" width="40" height="32" role="img" aria-label="Bootstrap">
                        <use xlink:href="#bootstrap"></use>
                    </svg> </a>
                <h4 class="a">SPEDA</h4>
                <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                    <!-- <li><a href="#" class="nav-link px-2 text-white">SPEDA</a></li> -->
                    <li><a href="index.html" class="nav-link px-2 text-secondary a">Home</a></li>
                    <li><a href="tambah.html" target="_blank" class="nav-link px-2 text-white">Tambah Mahasiswa</a></li>
                </ul>
            </div>
        </div>
    </header>

    <div class="def">
        <h4>Update Mahasiswa</h4><br>
        <form action="logic/update.php" method="POST">
            <div>
                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                <label for="nim">NIM</label>
                <input type="text" name="nim" class="form-control mb-2" placeholder="NIM" value="<?= $data['nim']?>">
                <label for="nama">Nama</label>
                <input type="text" name="nama" class="form-control mb-2" placeholder="NAMA" value="<?= $data['nama']?>">
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="kelamin" value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'checked' : '' ?>>
                <label class="form-check-label" for="kelamin">
                    Laki-Laki
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="kelamin" value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'checked' : '' ?>>
                <label class="form-check-label" for="kelamin">
                    Perempuan
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

</body>
</html>