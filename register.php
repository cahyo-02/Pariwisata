<?php
include "koneksi.php";

$error = "";

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $password = $_POST['password'];

    // CEK username apakah sudah dipakai
    $cek = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE nama_pengguna='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan!";
    } else {

        // SIMPAN AKUN BARU (default peran = pengguna)
        $query = "INSERT INTO pengguna (nama_pengguna, nama_lengkap, kata_sandi, peran)
                  VALUES ('$username', '$nama_lengkap', '$password', 'pengguna')";

        if (mysqli_query($koneksi, $query)) {
            // berhasil → pindah ke login.php
            header("Location: login.php");
            exit;
        } else {
            $error = "Gagal membuat akun!";
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Daftar Akun</title>
    <link rel="stylesheet" href="auth.css">
</head>

<body>

    <div class="form-container">
        <h2>Register</h2>

        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>

            <input type="text" name="nama_lengkap" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="register">Register</button>
        </form>

        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>

</body>

</html>
