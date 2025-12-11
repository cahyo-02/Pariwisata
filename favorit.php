<?php
session_start();
require_once 'header.php';
require_once 'koneksi.php';
require_once 'functions.php';

// ===== CEK LOGIN =====
if (!isset($_SESSION['id_pengguna'])) {
    echo "<p style='color:red;'>Silakan <a href='login.php'>login</a> untuk mengakses daftar favorit.</p>";
    require_once 'footer.php';
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];

// === Fungsi tambah ke favorit ===
if (isset($_GET['tambah'])) {
    $id_destinasi = $_GET['tambah'];

    // Cegah duplikasi favorit
    $cek = mysqli_query($koneksi, "SELECT * FROM favorit WHERE id_pengguna='$id_pengguna' AND id_destinasi='$id_destinasi'");
    if (mysqli_num_rows($cek) == 0) {
        $query = "INSERT INTO favorit (id_pengguna, id_destinasi) VALUES ('$id_pengguna', '$id_destinasi')";
        mysqli_query($koneksi, $query);
    }

    header("Location: favorit.php?success=1");
    exit;
}

// === Fungsi hapus dari favorit ===
if (isset($_GET['hapus'])) {
    $id_destinasi = $_GET['hapus'];
    $query = "DELETE FROM favorit WHERE id_pengguna='$id_pengguna' AND id_destinasi='$id_destinasi'";
    mysqli_query($koneksi, $query);

    header("Location: favorit.php?deleted=1");
    exit;
}

// === Ambil daftar favorit ===
$sql = "SELECT d.id_destinasi, d.judul, d.tautan, d.gambar
        FROM favorit f
        JOIN destinasi d ON f.id_destinasi = d.id_destinasi
        WHERE f.id_pengguna = '$id_pengguna'";

$result = mysqli_query($koneksi, $sql);

$favorit = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $favorit[] = $row;
    }
}
?>

<h2>Daftar Favorit</h2>

<?php 
if (isset($_GET['success'])) {
    echo "<p style='color:green;'>Destinasi berhasil ditambahkan ke favorit!</p>";
} elseif (isset($_GET['deleted'])) {
    echo "<p style='color:red;'>Destinasi telah dihapus dari favorit.</p>";
}
?>

<?php if (count($favorit) == 0): ?>

    <p>Belum ada destinasi favorit.</p>

<?php else: ?>

<div class="fav-container">
<?php foreach ($favorit as $d): ?>
    <div class="fav-card">

        <a href="detail.php?t=<?= htmlspecialchars($d['tautan']); ?>">
            <img src="uploads/<?= htmlspecialchars($d['gambar']); ?>" 
                 alt="<?= htmlspecialchars($d['judul']); ?>">
        </a>

        <div class="info">
            <h3><?= htmlspecialchars($d['judul']); ?></h3>

            <a class="hapus-btn" 
               href="favorit.php?hapus=<?= $d['id_destinasi']; ?>"
               onclick="return confirm('Hapus dari favorit?')">
               Hapus
            </a>
        </div>

    </div>
<?php endforeach; ?>
</div>

<?php endif; ?>


<?php require_once 'footer.php'; ?>
