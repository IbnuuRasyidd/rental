<?php

include 'data.php';

// data.php bisa dibuat terpisah dan di-include, tapi di sini langsung di index.php:
$rentals = [
    ["Fortuner", 1000000, "fortuner.jpg"],
    ["Creta",    900000,  "creta.jpg"],
    ["CRV",      700000,  "crv.jpg"]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Rental Kami</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .product-card { text-align: center; padding: 12px; }
    .product-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;      /* crop rapi tanpa merusak rasio */
      border-radius: 10px;
    }
    .hero-plain{
      min-height: 360px;
      background-image:
        linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)),
        url('img/fortuner.jpg');
      background-size: cover;
      background-position: center;
      padding: 64px 0;
      color: #fff;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Rental Kami</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero-plain d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 fw-bold mb-2">Rental Mobil Mudah & Cepat</h1>
    <p class="lead mb-4">Fortuner • Creta • CRV — siap jalan kapan pun Anda perlu</p>
    <a href="#produk" class="btn btn-light btn-lg">Lihat Produk</a>
  </div>
</section>

<!-- PRODUK -->
<div class="container mt-5">
  <section id="produk">
    <h2 class="text-center mb-4">Jenis Mobil</h2>
    <div class="row">
      <?php foreach ($rentals as $indexarray => $nilai) { ?>
        <div class="col-md-4 mb-4">
          <div class="product-card">
            <img src="img/<?= htmlspecialchars($nilai[2]) ?>" alt="<?= htmlspecialchars($nilai[0]) ?>" loading="lazy">
            <h5 class="mt-2"><?= htmlspecialchars($nilai[0]) ?></h5>
            <h5 class="mt-2">Rp <?= number_format($nilai[1], 0, ',', '.') ?></h5>
            <a href="pesan.php?indexarray=<?= $indexarray ?>" class="btn btn-primary mt-2">Pesan</a>
          </div>
        </div>
      <?php } ?>
    </div>
  </section>
</div>

<!-- TENTANG KAMI -->
<div class="container mt-5">
  <section id="tentang">
    <div class="card shadow-lg">
      <div class="card-body text-center">
        <h2 class="card-title">Tentang Kami</h2>
        <p class="card-text">Selamat datang di <strong>Rental Kami</strong>. Kami menyediakan mobil bersih & terawat.</p>
        <hr>
        <h5>Hubungi Kami</h5>
        <p><strong>📍 Alamat:</strong> Jalan Flamboyan III</p>
        <p><strong>📞 Telepon:</strong> <a href="tel:+62895383875089">+62 895-3838-75089</a></p>
        <p><strong>📧 Email:</strong> <a href="mailto:rentalkami@gmail.com">rentalkami@gmail.com</a></p>
      </div>
    </div>
  </section>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3 mt-5">
  <p>&copy; <?= date('Y') ?> Rental Kami.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
