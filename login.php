<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = "SELECT * FROM pengguna WHERE nama_pengguna='$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // login tanpa hashing
        if ($password === $row['kata_sandi']) {
            // cek peran
            if ($row['peran'] === 'admin') {
    $_SESSION['admin'] = $row['nama_pengguna'];
    $_SESSION['id_pengguna'] = $row['id_pengguna'];
    $_SESSION['peran'] = 'admin';
    header("Location: dashboard.php");
    exit;
} elseif ($row['peran'] === 'pengguna') {
    $_SESSION['pengguna'] = $row['nama_pengguna'];
    $_SESSION['id_pengguna'] = $row['id_pengguna'];
    $_SESSION['peran'] = 'pengguna';
    header("Location: index.php");
    exit;
}

        } else {
            $error = "Kata sandi salah!";
        }
    } else {
        $error = "Nama pengguna tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>    
    <link rel="stylesheet" href="auth.css">
</head>
<body>

<div class="form-container">
    <h2>Login</h2>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</div>

</body>

</html>
