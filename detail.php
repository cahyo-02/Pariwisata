<?php
session_start();
require_once 'header.php';
require_once 'koneksi.php';

if (!isset($_GET['t'])) {
  echo "<p>Destinasi tidak ditemukan.</p>";
  require_once 'footer.php';
  exit;
}

$tautan = $_GET['t'];
$query = mysqli_query($koneksi, "SELECT * FROM destinasi WHERE tautan = '$tautan'");
$destinasi = mysqli_fetch_assoc($query);

if (!$destinasi) {
  echo "<p>Data tidak ditemukan.</p>";
  require_once 'footer.php';
  exit;
}

// ==== CEK LOGIN SAAT KIRIM ULASAN ====
if (isset($_POST['kirim_ulasan'])) {
  if (!isset($_SESSION['pengguna']) && !isset($_SESSION['admin'])) {
    header("Location: login.php?msg=Harap login untuk memberikan ulasan");
    exit;
  }

  $id_user = $_SESSION['id_user'] ?? null;
  $id_destinasi = $destinasi['id_destinasi'];
  $nama = $_POST['nama'];
  $rating = $_POST['rating'];
  $komentar = $_POST['komentar'];

  if (!empty($nama) && !empty($komentar)) {
    $stmt = $koneksi->prepare("INSERT INTO ulasan (id_destinasi, nama_pengguna, rating, komentar, tanggal) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("isis", $id_destinasi, $nama, $rating, $komentar);
    $stmt->execute();

    header("Location: detail.php?t=" . urlencode($tautan) . "&success=1");
    exit;
  } else {
    header("Location: detail.php?t=" . urlencode($tautan) . "&error=1");
    exit;
  }
}

$ulasan = mysqli_query($koneksi, "SELECT * FROM ulasan WHERE id_destinasi = " . $destinasi['id_destinasi'] . " ORDER BY tanggal DESC");
?>

<!-- TAMPILAN DETAIL DESTINASI -->
 <div class="detail-container">

<?php if ($destinasi['gambar']) : ?>
  <img src="uploads/<?php echo htmlspecialchars($destinasi['gambar']); ?>" class="detail-image"><br><br>
<?php endif; ?>


<h2><?php echo htmlspecialchars($destinasi['judul']); ?></h2>
<p><b>Lokasi:</b> <?php echo htmlspecialchars($destinasi['lokasi']); ?></p>
<p><?php echo nl2br(htmlspecialchars($destinasi['deskripsi_lengkap'])); ?></p>

<?php if (isset($_SESSION['pengguna']) || isset($_SESSION['admin'])): ?>
  <a href="favorit.php?tambah=<?php echo $destinasi['id_destinasi']; ?>">Tambah ke Favorit</a>
<?php else: ?>
  <p style="color:red;">Silakan <a href="login.php">login</a> untuk menambahkan ke favorit.</p>
<?php endif; ?>
<hr>

<!-- NOTIFIKASI -->
<?php if (isset($_GET['success'])): ?>
  <p style="color:green;">Ulasan berhasil dikirim!</p>
<?php elseif (isset($_GET['error'])): ?>
  <p style="color:red;">Nama dan komentar wajib diisi!</p>
<?php endif; ?>

<!-- FORM TAMBAH ULASAN -->
<h3>Tulis Ulasan</h3>
<?php if (isset($_SESSION['pengguna']) || isset($_SESSION['admin'])): ?>
  <form action="" method="post">
    <label>Nama:</label><br>
    <input type="text" name="nama" required><br>

    <label>Rating:</label><br>
    <select name="rating" required>
      <option value="5">⭐⭐⭐⭐⭐ (5)</option>
      <option value="4">⭐⭐⭐⭐ (4)</option>
      <option value="3">⭐⭐⭐ (3)</option>
      <option value="2">⭐⭐ (2)</option>
      <option value="1">⭐ (1)</option>
    </select><br>

    <label>Komentar:</label><br>
    <textarea name="komentar" rows="4" required></textarea><br>

    <button type="submit" name="kirim_ulasan">Kirim Ulasan</button>
  </form>
<?php else: ?>
  <p style="color:red;">Silakan <a href="login.php">login</a> untuk menulis ulasan.</p>
<?php endif; ?>

<hr>

<!-- DAFTAR ULASAN -->
<h3>Ulasan Pengunjung</h3>
<?php if (mysqli_num_rows($ulasan) > 0): ?>
  <?php while ($u = mysqli_fetch_assoc($ulasan)): ?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
      <strong><?php echo htmlspecialchars($u['nama_pengguna']); ?></strong>
      <span style="color:gold;"><?php echo str_repeat("⭐", (int)$u['rating']); ?></span><br>
      <small><?php echo date('d M Y', strtotime($u['tanggal'])); ?></small>
      <p><?php echo nl2br(htmlspecialchars($u['komentar'])); ?></p>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p>Belum ada ulasan untuk destinasi ini.</p>
<?php endif; ?>
 </div>
<?php require_once 'footer.php'; ?>
