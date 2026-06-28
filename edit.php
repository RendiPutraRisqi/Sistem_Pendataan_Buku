<?php
// edit.php
require_once 'functions/functions.php';
require_once 'config/koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$book = getBookById($conn, $id);

if (!$book) {
    header('Location: data_buku.php?error=notfound');
    exit;
}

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
        if (updateBook($conn, $id, $judul, $penulis, $penerbit, $tahun, $kategori, $stok)) {
            $message = '<div class="alert alert-success">Data buku berhasil diperbarui!</div>';
            // refresh data
            $book = getBookById($conn, $id);
        } else {
            $message = '<div class="alert alert-danger">Gagal memperbarui data.</div>';
        }
    }
}

include 'template_header.php';
?>

<div class="card card-form">
    <h5 class="mb-3"><i class="fas fa-edit me-2"></i>Edit Buku</h5>
    <?= $message ?>
    <form method="POST" action="">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Judul Buku</label>
                <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($book['judul']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Penulis</label>
                <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($book['penulis']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($book['penerbit']) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun Terbit</label>
                <input type="number" name="tahun" class="form-control" value="<?= $book['tahun'] ?>" required min="1900" max="2099">
            </div>
            <div class="col-md-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="<?= $book['stok'] ?>" required min="0">
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($book['kategori']) ?>" required>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-submit">
                    <i class="fas fa-save me-1"></i>Perbarui
                </button>
                <a href="data_buku.php" class="btn btn-secondary btn-submit">Batal</a>
            </div>
        </div>
    </form>
</div>

<?php include 'template_footer.php'; ?>