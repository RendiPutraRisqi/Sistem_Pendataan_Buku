<?php
// tambah.php
require_once 'functions/functions.php';
require_once 'config/koneksi.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul    = trim($_POST['judul']);
    $penulis  = trim($_POST['penulis']);
    $penerbit = trim($_POST['penerbit']);
    $tahun    = (int) $_POST['tahun'];
    $kategori = trim($_POST['kategori']);
    $stok     = (int) $_POST['stok'];

    if (empty($judul) || empty($penulis) || empty($penerbit) || empty($kategori) || $tahun <= 0 || $stok < 0) {
        $message = '<div class="alert alert-danger">Semua field harus diisi dengan benar.</div>';
    } else {
        if (addBook($conn, $judul, $penulis, $penerbit, $tahun, $kategori, $stok)) {
            $message = '<div class="alert alert-success">Buku berhasil ditambahkan!</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal menambahkan buku.</div>';
        }
    }
}

include 'template_header.php';
?>

<div class="card card-form">
    <h5 class="mb-3"><i class="fas fa-plus-circle me-2"></i>Tambah Buku</h5>
    <?= $message ?>
    <form method="POST" action="">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Judul Buku</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Penulis</label>
                <input type="text" name="penulis" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun Terbit</label>
                <input type="number" name="tahun" class="form-control" required min="1900" max="2099">
            </div>
            <div class="col-md-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" required min="0">
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" required>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-submit">
                    <i class="fas fa-save me-1"></i>Simpan
                </button>
                <a href="data_buku.php" class="btn btn-secondary btn-submit">Batal</a>
            </div>
        </div>
    </form>
</div>

<?php include 'template_footer.php'; ?>