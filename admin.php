<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
</head>
<body>
    <h2>Selamat datang, <?php echo $_SESSION['admin']; ?>!</h2>
    <p>Ini adalah halaman admin.</p>

    <a href="logout.php">Logout</a>
</body>
</html>
