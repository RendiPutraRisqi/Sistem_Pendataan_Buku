<?php
// index.php
require_once 'functions/functions.php';
require_once 'config/koneksi.php';

$totalBooks = countTotalBooks($conn);
$totalCategories = countCategories($conn);
$totalStock = sumStock($conn);

// Ambil 5 buku terbaru untuk ditampilkan
$queryRecent = "SELECT * FROM buku ORDER BY id_buku DESC LIMIT 5";
$recentBooks = mysqli_query($conn, $queryRecent);

// Include template header
include 'template_header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card card-stat">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <div>
                    <div class="stat-number"><?= $totalBooks ?></div>
                    <div class="stat-label">Total Buku</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="fas fa-tags"></i></div>
                <div>
                    <div class="stat-number"><?= $totalCategories ?></div>
                    <div class="stat-label">Kategori</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="fas fa-boxes"></i></div>
                <div>
                    <div class="stat-number"><?= $totalStock ?></div>
                    <div class="stat-label">Total Stok</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-form">
    <div class="card-header bg-white border-0 px-0 pt-0 pb-3">
        <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Buku Terbaru</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($recentBooks) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($recentBooks)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['judul']) ?></td>
                            <td><?= htmlspecialchars($row['penulis']) ?></td>
                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                            <td><?= $row['stok'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data buku.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'template_footer.php'; ?>