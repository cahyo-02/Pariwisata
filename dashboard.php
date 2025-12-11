<?php
session_start();
require 'koneksi.php';

// Cek login dan peran admin
if (!isset($_SESSION['peran']) || $_SESSION['peran'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// === Fungsi Tambah Destinasi ===
if (isset($_POST['tambah'])) {
    $judul = trim($_POST['judul']);
    $id_kategori = $_POST['id_kategori'];
    $lokasi = $_POST['lokasi'];
    $deskripsi_singkat = $_POST['deskripsi_singkat'];
    $deskripsi_lengkap = $_POST['deskripsi_lengkap'];

    // Buat tautan otomatis dari judul
    $tautan = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul)));

    // Upload gambar
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $namaFile = time() . '_' . basename($_FILES['gambar']['name']);
        $target = "uploads/" . $namaFile;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        $gambar = $namaFile;
    }

    // Simpan ke database
    $query = "INSERT INTO destinasi (judul, tautan, id_kategori, lokasi, deskripsi_singkat, deskripsi_lengkap, gambar)
              VALUES ('$judul', '$tautan', '$id_kategori', '$lokasi', '$deskripsi_singkat', '$deskripsi_lengkap', '$gambar')";
    if (!mysqli_query($koneksi, $query)) {
        die("Gagal menambah destinasi: " . mysqli_error($koneksi));
    }

    header("Location: dashboard.php");
    exit;
}

// === Fungsi Hapus Destinasi ===
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM destinasi WHERE id_destinasi=$id");
    header("Location: dashboard.php");
    exit;
}

// === Fungsi Hapus Ulasan ===
if (isset($_GET['hapus_ulasan'])) {
    $id_ulasan = $_GET['hapus_ulasan'];
    mysqli_query($koneksi, "DELETE FROM ulasan WHERE id_ulasan=$id_ulasan");
    header("Location: dashboard.php");
    exit;
}

// === Ambil Data ===
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
$destinasi = mysqli_query($koneksi, "SELECT * FROM destinasi ORDER BY id_destinasi DESC");
$ulasan = mysqli_query($koneksi, "SELECT u.*, d.judul FROM ulasan u 
                                JOIN destinasi d ON u.id_destinasi = d.id_destinasi 
                                ORDER BY u.tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Pariwisata</title>
    <link rel="stylesheet" href="../backend/admin.css">
</head>

<body>
<div class="container">
    <h2>Dashboard Admin</h2>
    <p>Halo, <?php echo $_SESSION['admin']; ?> </p>
    <a href="logout.php" class="logout-btn">Logout</a>

    <!-- === FORM TAMBAH DESTINASI === -->
    <div class="form-section">
        <h3>Tambah Destinasi Baru</h3>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul:</label>
                <input type="text" name="judul" required>
            </div>

            <div class="form-group">
                <label>Kategori:</label>
                <select name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while($k = mysqli_fetch_assoc($kategori)) : ?>
                        <option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Lokasi:</label>
                <input type="text" name="lokasi">
            </div>

            <div class="form-group">
                <label>Deskripsi Singkat:</label>
                <textarea name="deskripsi_singkat"></textarea>
            </div>

            <div class="form-group">
                <label>Deskripsi Lengkap:</label>
                <textarea name="deskripsi_lengkap"></textarea>
            </div>

            <div class="form-group">
                <label>Gambar:</label>
                <input type="file" name="gambar">
            </div>

            <button type="submit" name="tambah">Tambah Destinasi</button>
        </form>
    </div>

    <hr>

    <!-- === TABEL DESTINASI === -->
    <div class="table-section">
        <h3>Daftar Destinasi</h3>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
            <?php $no=1; while($d = mysqli_fetch_assoc($destinasi)) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($d['judul']); ?></td>
                <td><?= htmlspecialchars($d['id_kategori']); ?></td>
                <td><?= htmlspecialchars($d['lokasi']); ?></td>
                <td>
                    <?php if ($d['gambar']) : ?>
                        <img src="uploads/<?= $d['gambar']; ?>" width="100">
                    <?php else : ?>
                        (Tidak ada gambar)
                    <?php endif; ?>
                </td>
                <td>
                    <a href="edit_destinasi.php?id=<?= $d['id_destinasi']; ?>">Edit</a> | 
                    <a href="dashboard.php?hapus=<?= $d['id_destinasi']; ?>" onclick="return confirm('Hapus destinasi ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <hr>

    <!-- === TABEL ULASAN === -->
    <div class="table-section">
        <h3>Daftar Ulasan Pengunjung</h3>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>No</th>
                <th>Nama Pengguna</th>
                <th>Destinasi</th>
                <th>Rating</th>
                <th>Komentar</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
            <?php $no=1; while($u = mysqli_fetch_assoc($ulasan)) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($u['nama_pengguna']); ?></td>
                <td><?= htmlspecialchars($u['judul']); ?></td>
                <td><?= str_repeat("⭐", $u['rating']); ?></td>
                <td><?= nl2br(htmlspecialchars($u['komentar'])); ?></td>
                <td><?= date('d-m-Y H:i', strtotime($u['tanggal'])); ?></td>
                <td>
                    <a href="dashboard.php?hapus_ulasan=<?= $u['id_ulasan']; ?>" 
                       onclick="return confirm('Hapus ulasan ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
