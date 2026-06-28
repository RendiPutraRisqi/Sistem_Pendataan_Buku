<?php
// functions/functions.php
require_once __DIR__ . '/../config/koneksi.php';

// Ambil semua buku
function getAllBooks($conn) {
    $query = "SELECT * FROM buku ORDER BY id_buku DESC";
    return mysqli_query($conn, $query);
}

// Ambil satu buku berdasarkan id
function getBookById($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    $query = "SELECT * FROM buku WHERE id_buku = '$id'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Tambah buku
function addBook($conn, $judul, $penulis, $penerbit, $tahun, $kategori, $stok) {
    $judul    = mysqli_real_escape_string($conn, $judul);
    $penulis  = mysqli_real_escape_string($conn, $penulis);
    $penerbit = mysqli_real_escape_string($conn, $penerbit);
    $tahun    = (int) $tahun;
    $kategori = mysqli_real_escape_string($conn, $kategori);
    $stok     = (int) $stok;

    $query = "INSERT INTO buku (judul, penulis, penerbit, tahun, kategori, stok) 
              VALUES ('$judul', '$penulis', '$penerbit', $tahun, '$kategori', $stok)";
    return mysqli_query($conn, $query);
}

// Update buku
function updateBook($conn, $id, $judul, $penulis, $penerbit, $tahun, $kategori, $stok) {
    $id       = mysqli_real_escape_string($conn, $id);
    $judul    = mysqli_real_escape_string($conn, $judul);
    $penulis  = mysqli_real_escape_string($conn, $penulis);
    $penerbit = mysqli_real_escape_string($conn, $penerbit);
    $tahun    = (int) $tahun;
    $kategori = mysqli_real_escape_string($conn, $kategori);
    $stok     = (int) $stok;

    $query = "UPDATE buku SET 
                judul='$judul', 
                penulis='$penulis', 
                penerbit='$penerbit', 
                tahun=$tahun, 
                kategori='$kategori', 
                stok=$stok 
              WHERE id_buku='$id'";
    return mysqli_query($conn, $query);
}

// Hapus buku
function deleteBook($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    $query = "DELETE FROM buku WHERE id_buku='$id'";
    return mysqli_query($conn, $query);
}

// Fungsi tambahan: hitung total buku
function countTotalBooks($conn) {
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM buku");
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// Hitung jumlah kategori unik
function countCategories($conn) {
    $result = mysqli_query($conn, "SELECT COUNT(DISTINCT kategori) AS total FROM buku");
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// Hitung total stok
function sumStock($conn) {
    $result = mysqli_query($conn, "SELECT SUM(stok) AS total FROM buku");
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}
?>