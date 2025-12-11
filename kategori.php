  <?php 
  session_start();
  require_once 'header.php'; 

  if (!isset($_GET['k'])) {
      echo "<p>Kategori tidak ditemukan.</p>";
      require_once 'footer.php';
      exit;
  }

  $tautan = $_GET['k'];
  $destinasi = getDestinasiByKategori($tautan);
  ?>
  <h2>Destinasi dalam Kategori "<?php echo htmlspecialchars($tautan); ?>"</h2>

  <ul>
    <?php foreach ($destinasi as $d): ?>
      <li><a href="detail.php?t=<?php echo $d['tautan']; ?>"><?php echo $d['judul']; ?></a> - <?php echo $d['lokasi']; ?></li>
    <?php endforeach; ?>
  </ul>

  <?php require_once 'footer.php'; ?>
