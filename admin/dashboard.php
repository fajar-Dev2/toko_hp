<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("location:../index.php");
}
?>

<h2>Dashboard Admin</h2>
<a href="tambah_produk.php">Tambah Produk</a>
<a href="logout.php">Logout</a>