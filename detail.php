<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk - PeachyPout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&family=Pacifico&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #fff6f2;
            font-family: 'Quicksand', sans-serif;
            color: #6d6875;
        }

        .navbar {
            background-color: #ffe5d9;
        }

        .navbar-brand {
            font-family: 'Pacifico', cursive;
            color: #e5989b;
        }

        .detail-box {
            background: white;
            padding: 25px;
            border-radius: 20px;
            margin-top: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .detail-img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
        }

        .btn-peach {
            background-color: #ffb4a2;
            color: white;
            border-radius: 20px;
        }

        .btn-peach:hover {
            background-color: #e5989b;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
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
        <a href="about.php" class="btn btn-light m-1">About</a>
      </div>
    </div>
  </div>
</nav>

<!-- CONTENT -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-12">

            <div class="detail-box">

                <img src="assets/<?php echo $data['gambar']; ?>" class="detail-img">

                <h3 class="mt-3"><?php echo $data['nama_produk']; ?></h3>

                <p><b>Rp <?php echo $data['Harga']; ?></b></p>

                <p><?php echo $data['deskripsi']; ?></p>

                <p><b>Stok:</b> <?php echo $data['stok']; ?></p>

                <!-- STATUS -->
                <?php if($data['stok'] == 0) { ?>
                    <p style="color:red;">Stok Habis</p>
                <?php } elseif($data['stok'] < 10) { ?>
                    <p style="color:orange;">Stok Hampir Habis</p>
                <?php } else { ?>
                    <p style="color:green;">Stok Tersedia</p>
                <?php } ?>

                <a href="produk.php" class="btn btn-peach mt-2">Kembali</a>

            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center mt-5 p-3" style="background:#ffe5d9;">
    <p>© 2026 PeachyPout</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
