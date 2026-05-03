<?php
include 'koneksi.php';

// FILTER KATEGORI
if(isset($_GET['kategori'])) {
    $kategori = $_GET['kategori'];
    $query = mysqli_query($conn, "SELECT * FROM produk WHERE kategori='$kategori'");
} else {
    $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY kategori");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Produk - PeachyPout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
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

        .section-title {
            color: #e5989b;
            margin-top: 40px;
            text-align: left;
            font-weight: bold;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.03);
        }

        /* 🔥 FIX GAMBAR BIAR BESAR */
        .card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            border-radius: 10px;
        }

        .btn-stok {
            border-radius: 50%;
            width: 28px;
            height: 28px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        footer {
            background-color: #ffe5d9;
            padding: 15px;
            text-align: center;
            margin-top: 40px;
        }

        .card a:hover h6 {
            color: #e5989b;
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

<div class="container">

<?php 
$current_kategori = "";

// JUDUL KALAU FILTER
if(isset($_GET['kategori'])) {
    echo "<h3 class='section-title'>" . strtoupper($_GET['kategori']) . "</h3>";
    echo "<div class='row'>";
}

while($row = mysqli_fetch_assoc($query)) {

    // GROUP KATEGORI
    if(!isset($_GET['kategori'])) {
        if($current_kategori != $row['kategori']) {
            if($current_kategori != "") echo "</div>";

            echo "<h3 class='section-title'>" . strtoupper($row['kategori']) . "</h3>";
            echo "<div class='row'>";

            $current_kategori = $row['kategori'];
        }
    }
?>

    <!-- 🔥 GRID FIX -->
    <div class="col-12 col-md-3">
        <div class="card p-3 mb-4">

            <!-- LINK DETAIL -->
            <a href="detail.php?id=<?php echo $row['id']; ?>" style="text-decoration:none; color:black;">
                <img src="assets/<?php echo $row['gambar']; ?>">
                <h6 class="mt-2"><?php echo $row['nama_produk']; ?></h6>
            </a>

            <!-- HARGA -->
            <p class="mb-1">Rp <?php echo $row['Harga']; ?></p>

            <!-- STOK -->
            <div class="d-flex align-items-center justify-content-between mb-2">
                <small>Stok: <?php echo $row['stok']; ?></small>

                <div class="d-flex gap-1">
                    <a href="update_stok.php?id=<?php echo $row['id']; ?>&aksi=tambah" 
                       class="btn btn-light btn-sm btn-stok">+</a>

                    <a href="update_stok.php?id=<?php echo $row['id']; ?>&aksi=kurang" 
                       class="btn btn-light btn-sm btn-stok">-</a>
                </div>
            </div>

            <!-- STATUS -->
            <?php if($row['stok'] == 0) { ?>
                <small style="color:red;">Stok Habis</small>
            <?php } elseif($row['stok'] < 10) { ?>
                <small style="color:orange;">Stok Hampir Habis</small>
            <?php } else { ?>
                <small style="color:green;">Stok Tersedia</small>
            <?php } ?>

            <!-- HAPUS -->
            <a href="hapus.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-danger btn-sm mt-2"
               onclick="return confirm('Yakin mau hapus?')">
               Hapus
            </a>

        </div>
    </div>

<?php } ?>

<?php 
// TUTUP ROW TERAKHIR
if(!isset($_GET['kategori'])) {
    echo "</div>";
}
?>

</div>

<!-- FOOTER -->
<footer>
    <p>© 2026 PeachyPout</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
