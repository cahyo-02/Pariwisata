<?php 
session_start();
require_once 'header.php'; 

if (!isset($_GET['q'])) {
    echo "<p>Masukkan kata kunci pencarian.</p>";
    require_once 'footer.php';
    exit;
}

$q = $_GET['q'];
$hasil = cariDestinasi($q);
?>
<h2>Hasil Pencarian untuk "<?php echo htmlspecialchars($q); ?>"</h2>

<ul>
  <?php foreach ($hasil as $d): ?>
    <li><a href="detail.php?t=<?php echo $d['tautan']; ?>"><?php echo $d['judul']; ?></a> - <?php echo $d['lokasi']; ?></li>
  <?php endforeach; ?>
</ul>

<?php require_once 'footer.php'; ?>
