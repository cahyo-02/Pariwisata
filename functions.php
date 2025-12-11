<?php
require_once 'koneksi.php';

// Jalankan session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================
// FUNGSI KATEGORI
// =====================================

function getKategori() {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// =====================================
// FUNGSI DESTINASI
// =====================================

function getDestinasi() {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT * FROM destinasi ORDER BY dibuat_pada DESC");
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getDestinasiByKategori($tautan) {
    global $koneksi;
    $tautan = mysqli_real_escape_string($koneksi, $tautan);
    $sql = "SELECT d.* FROM destinasi d 
            JOIN kategori k ON d.id_kategori = k.id_kategori 
            WHERE k.tautan='$tautan'";
    $result = mysqli_query($koneksi, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getDetailDestinasi($tautan) {
    global $koneksi;
    $tautan = mysqli_real_escape_string($koneksi, $tautan);
    $sql = "SELECT * FROM destinasi WHERE tautan='$tautan'";
    $result = mysqli_query($koneksi, $sql);
    return mysqli_fetch_assoc($result);
}

function cariDestinasi($kataKunci) {
    global $koneksi;
    $kataKunci = mysqli_real_escape_string($koneksi, $kataKunci);
    $sql = "SELECT * FROM destinasi 
            WHERE judul LIKE '%$kataKunci%' 
               OR lokasi LIKE '%$kataKunci%'";
    $result = mysqli_query($koneksi, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// =====================================
// FUNGSI FAVORIT (PAKAI DATABASE)
// =====================================

function getUserId() {
    // Jika login sebagai pengguna
    if (isset($_SESSION['pengguna'])) {
        if (is_array($_SESSION['pengguna']) && isset($_SESSION['pengguna']['id_pengguna'])) {
            return $_SESSION['pengguna']['id_pengguna'];
        }
        if (is_numeric($_SESSION['pengguna'])) {
            return intval($_SESSION['pengguna']);
        }
    }

    // Jika login sebagai admin
    elseif (isset($_SESSION['admin'])) {
        if (is_array($_SESSION['admin']) && isset($_SESSION['admin']['id_pengguna'])) {
            return $_SESSION['admin']['id_pengguna'];
        }
        if (is_numeric($_SESSION['admin'])) {
            return intval($_SESSION['admin']);
        }
    }

    // Tidak login
    return null;
}

// Tambah ke favorit
function tambahFavorit($id_destinasi) {
    global $koneksi;
    $id_pengguna = getUserId();
    if (!$id_pengguna) {
        echo "<p style='color:red;'>[DEBUG] ID pengguna tidak ditemukan dalam session.</p>";
        return false;
    }

    $id_destinasi = (int)$id_destinasi;
    $cek = mysqli_query($koneksi, "SELECT * FROM favorit WHERE id_pengguna='$id_pengguna' AND id_destinasi='$id_destinasi'");
    
    if (!$cek) {
        echo "<p style='color:red;'>[DEBUG] Error saat cek data favorit: " . mysqli_error($koneksi) . "</p>";
        return false;
    }

    if (mysqli_num_rows($cek) == 0) {
        $query = "INSERT INTO favorit (id_pengguna, id_destinasi, tanggal_ditambahkan) VALUES ('$id_pengguna', '$id_destinasi', NOW())";
        $insert = mysqli_query($koneksi, $query);

        if (!$insert) {
            echo "<p style='color:red;'>[DEBUG] Gagal insert favorit: " . mysqli_error($koneksi) . "</p>";
        } else {
            echo "<p style='color:green;'>[DEBUG] Berhasil menambahkan ke favorit (id_pengguna=$id_pengguna, id_destinasi=$id_destinasi)</p>";
        }
    } else {
        echo "<p style='color:orange;'>[DEBUG] Sudah ada di favorit.</p>";
    }

    return true;
}

// Ambil daftar favorit user
function getFavorit() {
    global $koneksi;
    $id_pengguna = getUserId();
    if (!$id_pengguna) return [];

    $sql = "SELECT d.* 
            FROM destinasi d 
            JOIN favorit f ON f.id_destinasi = d.id_destinasi 
            WHERE f.id_pengguna = '$id_pengguna'
            ORDER BY f.tanggal_ditambahkan DESC";
    $result = mysqli_query($koneksi, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Hapus dari favorit
function hapusFavorit($id_destinasi) {
    global $koneksi;
    $id_pengguna = getUserId();
    if (!$id_pengguna) return false;

    $id_destinasi = (int)$id_destinasi;
    mysqli_query($koneksi, "DELETE FROM favorit WHERE id_pengguna='$id_pengguna' AND id_destinasi='$id_destinasi'");
    return true;
}

// Cek apakah destinasi sudah difavoritkan
function isFavorit($id_destinasi) {
    global $koneksi;
    $id_pengguna = getUserId();
    if (!$id_pengguna) return false;

    $id_destinasi = (int)$id_destinasi;
    $cek = mysqli_query($koneksi, "SELECT * FROM favorit WHERE id_pengguna='$id_pengguna' AND id_destinasi='$id_destinasi'");
    return mysqli_num_rows($cek) > 0;
}
?>
