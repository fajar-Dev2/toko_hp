<?php
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO produk 
    VALUES('', '$_POST[nama_hp]', '$_POST[harga]', '$_POST[deskripsi]', '')");

    echo "Produk berhasil ditambahkan!";
}
?>

<form method="POST">
    <input type="text" name="nama_hp" placeholder="Nama HP"><br>
    <input type="number" name="harga" placeholder="Harga"><br>
    <textarea name="deskripsi"></textarea><br>
    <button name="simpan">Simpan</button>
</form>