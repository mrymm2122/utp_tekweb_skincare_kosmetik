<!DOCTYPE html>
<html>
<head>
    <title>PeachyPout - Skincare & Kosmetik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&family=Pacifico&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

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
            font-size: 24px;
            color: #e5989b;
        }

        h1 {
            font-family: 'Pacifico', cursive;
            color: #e5989b;
        }

        .btn-peach {
            background-color: #ffb4a2;
            color: white;
            border: none;
            border-radius: 20px;
        }

        .btn-peach:hover {
            background-color: #e5989b;
        }

        .section-title {
            font-family: 'Nunito', sans-serif;
            color: #e5989b;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .hero-text {
            text-align: center;
            margin-top: 40px;
        }

        /*BANNER*/
        .hero-banner {
            background: url('assets/banner.png') center/cover no-repeat;
            height: 250px;
            border-radius: 20px;
            position: relative;
            margin-top: 20px;
        }

        @media (min-width: 768px) {
            .hero-banner {
                height: 400px;
            }
        }

        .btn-banner {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            padding: 10px 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card img {
            height: 200px;
            object-fit: cover;
        }

        /*ABOUT*/
        .about-box {
            background-color: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            text-align: center;
            line-height: 1.8;
            max-width: 800px;
            margin: auto;
        }

        footer {
            background-color: #ffe5d9;
            padding: 20px;
            text-align: center;
            margin-top: 50px;
            color: #6d6875;
        }
    </style>
</head>

<body>

<!--Navbar-->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">PeachyPout</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
        ☰
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <div class="ms-auto">
        <a href="index.php" class="btn btn-light m-1">Home</a>
        <a href="produk.php" class="btn btn-light m-1">Produk</a>
        <a href="tambah.php" class="btn btn-peach m-1">Tambah</a>
      </div>
    </div>
  </div>
</nav>

<!--Hero-->
<div class="container hero-text">
    <h1>Just Peachy, Always Glowy</h1>
    <p class="text-muted">Temukan skincare & kosmetik terbaik untuk tampil cantik setiap hari!</p>

    <div class="hero-banner">
        <a href="produk.php" class="btn btn-peach btn-banner">
            Belanja Sekarang
        </a>
    </div>
</div>

<!--Kategori-->
<div class="container text-center mt-5">
    <h3 class="section-title">Kategori</h3>

    <a href="produk.php?kategori=skincare" class="btn btn-peach m-2">Skincare</a>
    <a href="produk.php?kategori=kosmetik" class="btn btn-peach m-2">Kosmetik</a>
</div>

<!--Produk unggulan-->
<div class="container mt-5">
    <h3 class="text-center section-title mb-4">Produk Unggulan</h3>
    <div class="row">

        <div class="col-6 col-md-4">
            <div class="card p-3">
                <img src="assets/Facial wash.png" class="img-fluid rounded">
                <h5 class="mt-3">Facial Wash</h5>
                <p>Membersihkan wajah dengan lembut</p>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="card p-3">
                <img src="assets/Serum glow.png" class="img-fluid rounded">
                <h5 class="mt-3">Serum Glow</h5>
                <p>Mencerahkan dan melembabkan kulit</p>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="card p-3">
                <img src="assets/Lipstik Matte.png" class="img-fluid rounded">
                <h5 class="mt-3">Lipstick Matte</h5>
                <p>Warna tahan lama dan elegan</p>
            </div>
        </div>

    </div>
</div>

<!--About-->
<div class="container mt-5">
    <h3 class="text-center section-title mb-4">Tentang Kami</h3>

    <div class="about-box">
        Berawal dari keinginan untuk mengubah rutinitas kecantikan yang membosankan menjadi momen paling manis dalam harimu, PeachyPout hadir sebagai destinasi utama untuk produk skincare dan makeup yang tidak hanya ampuh, tapi juga menyenangkan untuk digunakan. Kami percaya bahwa kecantikan sejati dimulai dari kulit yang sehat dan segar (fresh like a peach!), itulah sebabnya setiap produk kami dikurasi dengan fokus pada formula yang menghidrasi, aman bagi skin barrier, dan memberikan hasil glowing yang alami. Di PeachyPout, kami tidak hanya menawarkan solusi kecantikan, tapi kami mengajakmu untuk jatuh cinta lagi dengan dirimu sendiri melalui tekstur yang nyaman dan hasil yang bikin kamu selalu pout-ready setiap saat karena bagimu, tampil cantik haruslah terasa semudah dan sesegar buah persik.
    </div>
</div>

<!--Footer-->
<footer>
    <p>© 2026 PeachyPout | Skincare & Kosmetik</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
