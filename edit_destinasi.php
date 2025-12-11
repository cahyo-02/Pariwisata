<?php
session_start();
require 'koneksi.php';

// Cek login dan role admin
if (!isset($_SESSION['peran']) || $_SESSION['peran'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID destinasi tidak ditemukan!";
    exit;
}

$id = $_GET['id'];

// Ambil data destinasi berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM destinasi WHERE id_destinasi = $id");
$destinasi = mysqli_fetch_assoc($query);

if (!$destinasi) {
    echo "Data tidak ditemukan!";
    exit;
}

// Ambil kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

// === Proses Update Data ===
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $tautan = $_POST['tautan'];
    $id_kategori = $_POST['id_kategori'];
    $lokasi = $_POST['lokasi'];
    $deskripsi_singkat = $_POST['deskripsi_singkat'];
    $deskripsi_lengkap = $_POST['deskripsi_lengkap'];

    // Cek apakah upload gambar baru
    $gambarBaru = $destinasi['gambar'];
    if ($_FILES['gambar']['name'] != '') {
        $namaFile = time() . '_' . basename($_FILES['gambar']['name']);
        $target = "uploads/" . $namaFile;

        // Upload file baru
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
            // Hapus gambar lama jika ada
            if ($destinasi['gambar'] && file_exists("uploads/" . $destinasi['gambar'])) {
                unlink("uploads/" . $destinasi['gambar']);
            }
            $gambarBaru = $namaFile;
        }
    }

    // Update ke database
    $update = "UPDATE destinasi 
               SET judul='$judul' , id_kategori='$id_kategori',
                   lokasi='$lokasi', deskripsi_singkat='$deskripsi_singkat', 
                   deskripsi_lengkap='$deskripsi_lengkap', gambar='$gambarBaru'
               WHERE id_destinasi=$id";

    mysqli_query($conn, $update);
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Destinasi</title>
</head>
<body>
    <h2>Edit Destinasi</h2>
    <a href="dashboard.php">&laquo; Kembali ke Dashboard</a>
    <hr>

    <form action="" method="post" enctype="multipart/form-data">
        <label>Judul:</label><br>
        <input type="text" name="judul" value="<?= $destinasi['judul']; ?>" required><br>

        <label>Kategori:</label><br>
        <select name="id_kategori" required>
            <?php while($k = mysqli_fetch_assoc($kategori)) : ?>
                <option value="<?= $k['id_kategori']; ?>" <?= ($k['id_kategori'] == $destinasi['id_kategori']) ? 'selected' : ''; ?>>
                    <?= $k['nama_kategori']; ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Lokasi:</label><br>
        <input type="text" name="lokasi" value="<?= $destinasi['lokasi']; ?>"><br>

        <label>Deskripsi Singkat:</label><br>
        <textarea name="deskripsi_singkat"><?= $destinasi['deskripsi_singkat']; ?></textarea><br>

        <label>Deskripsi Lengkap:</label><br>
        <textarea name="deskripsi_lengkap"><?= $destinasi['deskripsi_lengkap']; ?></textarea><br>

        <label>Gambar Saat Ini:</label><br>
        <?php if ($destinasi['gambar']) : ?>
            <img src="uploads/<?= $destinasi['gambar']; ?>" width="150"><br>
        <?php else : ?>
            (Belum ada gambar)<br>
        <?php endif; ?>
        <label>Ganti Gambar:</label><br>
        <input type="file" name="gambar"><br><br>

        <button type="submit" name="simpan">Simpan Perubahan</button>
    </form>
</body>
</html>
