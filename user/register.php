<?php
include "../config/koneksi.php";

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'user')");
        $success = "Registrasi berhasil!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-box">
        <h2>Register</h2>

        <?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
        <?php if ($success) echo "<p style='color:green'>$success</p>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>

            <input type="password" id="password" name="password" placeholder="Password" required>
            <div class="show-pass" onclick="togglePass()">👁️ Lihat Password</div>

            <button name="register">Daftar</button>
        </form>

        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</div>

<script>
function togglePass() {
    var x = document.getElementById("password");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>

</body>
</html>