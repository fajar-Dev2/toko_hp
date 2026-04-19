<?php
session_start();
include "config/koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Produk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="header">
    <h1 class="logo">📱 Toko HP Fajar</h1>

    <nav class="navbar">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="produk.php">Produk</a>
    </nav>
</header>

<section class="produk-preview">
    <h2>Produk Terbaru</h2>

    <div class="card-container">
        <div class="card">
            <h3>iPhone 13</h3>
            <p>Rp 10.000.000</p>
        </div>

        <div class="card">
            <h3>Samsung S23</h3>
            <p>Rp 9.000.000</p>
        </div>

        <div class="card">
            <h3>Xiaomi Note 12</h3>
            <p>Rp 3.000.000</p>
        </div>
    </div>
</section>

</body>
</html>