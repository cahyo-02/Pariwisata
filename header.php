<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <head>
  <meta charset="UTF-8">
  <title>Eksplor Indonesia</title>
  <link rel="stylesheet" href="style.css">
</head>

</head>
<body>
  <header>
    <h1>Eksplor Indonesia</h1>
    <nav>
      <a href="index.php">Beranda</a> |
      <a href="favorit.php">Favorit</a> |
      <a href="kategori.php?k=alam">Kategori</a> |
      <?php if (isset($_SESSION['admin']) || isset($_SESSION['pengguna'])): ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
      <?php endif; ?>
      <form action="cari.php" method="get" style="display:inline;">
        <input type="text" name="q" placeholder="Cari destinasi...">
        <button type="submit">Cari</button>
      </form>
    </nav>
    <hr>
  </header>
