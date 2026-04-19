<?php
session_start();
include "../config/koneksi.php";

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $data = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($data);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("location:../index.php");
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-box">
        <h2>Login</h2>

        <?php if ($error) echo "<p style='color:red'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>

            <input type="password" id="password" name="password" placeholder="Password" required>
            <div class="show-pass" onclick="togglePass()">👁️ Lihat Password</div>

            <button name="login">Login</button>
        </form>

        <p>Belum punya akun? <a href="register.php">Daftar</a></p>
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