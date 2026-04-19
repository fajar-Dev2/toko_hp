<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Toko HP Fajar</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="header">
    <h1 class="logo">📱 Toko HP Fajar</h1>

    <nav class="navbar">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="produk.php">Produk</a>

        <?php if (!isset($_SESSION['username'])) { ?>
            <a href="user/login.php">Login</a>
            <a href="user/register.php">Register</a>
        <?php } else { ?>
            <a href="user/logout.php">Logout</a>
        <?php } ?>
    </nav>
</header>

<section class="hero">
    <h2>Temukan HP Terbaikmu 🔥</h2>
    <p>Harga murah, kualitas premium, garansi resmi</p>
    <a href="produk.php" class="btn">Lihat Produk</a>
</section>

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