<?php
// Daftar produk (bisa nanti diambil dari database)
$produk = [
    ["nama" => "Sempol Ayam 10pcs", "harga" => 15000, "gambar" => "images/sempol.jpg"],
    ["nama" => "Pentol Kriwil", "harga" => 15000, "gambar" => "images/pentol.jpg"],
    ["nama" => "Tahu Bakso", "harga" => 10000, "gambar" => "images/tahubakso.jpg"],
    ["nama" => "Tahu Walik", "harga" => 10000, "gambar" => "images/tahuwalik.jpg"],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tahu Bakso Manakutahu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #fffaf3;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            color: #c95100 !important;
            font-weight: 600;
            font-size: 1.3rem;
        }
        h2 {
            color: #c95100;
            text-align: center;
            margin: 30px 0;
            text-shadow: 1px 1px 2px #ffd8b1;
        }
        .card {
            border: none;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card img {
            border-radius: 10px;
            height: 200px;
            object-fit: cover;
        }
        .price {
            font-weight: 500;
            color: #333;
        }
        .btn-add {
            background-color: transparent;
            border: 1px solid #333;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            color: #333;
        }
        .btn-add:hover {
            background-color: #c95100;
            color: white;
            border-color: #c95100;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">Tahu Bakso Manakutahu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="#">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Keranjang</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Pesanan</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container" style="margin-top: 100px;">
    <h2>Pilihan Menu Lengkap Manakutahu</h2>

    <div class="row justify-content-center">
        <?php foreach ($produk as $p): ?>
        <div class="col-md-3 col-sm-6 text-center mb-4">
            <div class="card">
                <img src="<?= $p['gambar'] ?>" class="card-img-top" alt="<?= $p['nama'] ?>">
                <div class="card-body">
                    <h6 class="card-title"><?= $p['nama'] ?></h6>
                    <p class="price">Rp. <?= number_format($p['harga'], 0, ',', '.') ?></p>
                    <button class="btn btn-add">+</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
