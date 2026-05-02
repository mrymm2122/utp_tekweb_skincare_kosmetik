<?php
include 'koneksi.php';

if(isset($_POST['submit'])) {

    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "assets/" . $gambar);

    mysqli_query($conn, "INSERT INTO produk 
    (nama_produk, harga, deskripsi, gambar, kategori, stok)
    VALUES ('$nama','$harga','$deskripsi','$gambar','$kategori','$stok')");

    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk - PeachyPout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!--Font-->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&family=Pacifico&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #fff6f2;
            font-family: 'Quicksand', sans-serif;
        }

        .navbar {
            background-color: #ffe5d9;
        }

        .navbar-brand {
            font-family: 'Pacifico', cursive;
            color: #e5989b;
        }

        /*FORM BOX*/
        .form-box {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        @media (min-width: 768px) {
            .form-box {
                padding: 30px;
            }
        }

        .btn-peach {
            background-color: #ffb4a2;
            color: white;
            border: none;
            border-radius: 20px;
            width: 100%; 
        }

        .btn-peach:hover {
            background-color: #e5989b;
        }

        footer {
            background-color: #ffe5d9;
            padding: 15px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<!--Navbar-->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">PeachyPout</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
        ☰
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <div class="ms-auto">
        <a href="index.php" class="btn btn-light m-1">Home</a>
        <a href="produk.php" class="btn btn-light m-1">Produk</a>
      </div>
    </div>
  </div>
</nav>

<!--Form-->
<div class="container mt-4 mb-5">

    <!--biar center-->
    <div class="row justify-content-center">
        <div class="col-12 col-md-6">

            <div class="form-box">
                <h4 class="mb-3 text-center">Tambah Produk</h4>

                <form method="POST" enctype="multipart/form-data">

                    <input type="text" name="nama_produk" placeholder="Nama Produk" class="form-control mb-3" required>

                    <input type="number" name="harga" placeholder="Harga" class="form-control mb-3" required>

                    <input type="number" name="stok" placeholder="Stok" class="form-control mb-3" required>

                    <textarea name="deskripsi" placeholder="Deskripsi" class="form-control mb-3"></textarea>

                    <select name="kategori" class="form-control mb-3">
                        <option value="skincare">Skincare</option>
                        <option value="kosmetik">Kosmetik</option>
                    </select>

                    <input type="file" name="gambar" class="form-control mb-3" required>

                    <button type="submit" name="submit" class="btn btn-peach">
                        Simpan Produk
                    </button>

                </form>
            </div>

        </div>
    </div>

</div>

<!-- FOOTER -->
<footer>
    <p>© 2026 PeachyPout</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
