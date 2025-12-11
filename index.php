<?php session_start();
include 'koneksi.php';
require_once 'header.php';
$query = "SELECT d.*, k.nama_kategori FROM destinasi d JOIN kategori k ON d.id_kategori = k.id_kategori ORDER BY d.dibuat_pada DESC";
$result = mysqli_query($koneksi, $query); ?>
<!DOCTYPE html>
<html>

<head>
  <title>Eksplor Indonesia</title>
</head>

<body>
  <div class="hero">
  <div class="hero-content">
    <h1>Nikmati Keindahan Indonesia</h1>
    <p>Destinasi wisata alam, edukasi, dan hiburan menantimu!</p>

   
  </div>
</div>

<div class="section">
  <div class="section-title">Daftar Destinasi</div>

  <div class="destinasi-container">
    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
      <div class="destinasi-card">
        <?php if ($row['gambar']) : ?>
          <a href="detail.php?t=<?= $row['tautan'] ?>">
          <img src="uploads/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['judul']); ?>">
        <?php endif; ?>

        <div class="destinasi-body">
          <h2>
            <a href="detail.php?t=<?= $row['tautan'] ?>">
              <?= htmlspecialchars($row['judul']); ?>
            </a>
          </h2>
          <p><b>Kategori:</b> <?= htmlspecialchars($row['nama_kategori']); ?></p>
          <p><b>Lokasi:</b> <?= htmlspecialchars($row['lokasi']); ?></p>
          <p><?= htmlspecialchars($row['deskripsi_singkat']); ?></p>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

</body>

</html>