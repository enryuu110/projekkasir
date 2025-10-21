<?php
include 'koneksi.php';
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Ambil data user dari tabel table_registrasi
    $result = mysqli_query($conn, "SELECT * FROM registrasi WHERE username='$username'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password_user'])) {
        // Simpan data ke session
        $_SESSION['username'] = $username;
        echo "<script>alert('Login berhasil!'); window.location='mainpage.php';</script>";
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kasir</title>
</head>
<body>
    <center>
        <br><br>
        <h2>Login Akun Kasir</h2>
        <form action="Login.php" method="POST">
            <table border="0" cellpadding="5">
                <tr>
                    <td><label for="username">Username:</label></td>
                    <td><input type="text" id="username" name="username" required></td>
                </tr>
                <tr>
                    <td><label for="password">Password:</label></td>
                    <td><input type="password" id="password" name="password" required></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="login" value="Login">
                    </td>
                </tr>
            </table>
        </form>
        <br>
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </center>
</body>
</html>
