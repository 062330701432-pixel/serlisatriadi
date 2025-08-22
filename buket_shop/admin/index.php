<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Set judul halaman yang akan muncul di header konten
$page_title = 'Dashboard';

// Memanggil header (yang berisi sidebar dan top-bar)
include 'includes/header.php';

include 'includes/db.php';
$total_produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) AS total FROM produk"))['total'];
$total_kategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) AS total FROM categories"))['total'];
$pesanan_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) AS total FROM orders WHERE status = 'Pending'"))['total'];

$total_produk = $total_produk ?? 'XX';
$total_kategori = $total_kategori ?? 'XX';
$pesanan_pending = $pesanan_pending ?? 'XX';

?>

    <div class="row g-4 mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="card bg-light border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-box-open fa-3x text-primary"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-1">Total Produk</h5>
                        <p class="card-text fs-2 fw-bold"><?= $total_produk ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="card bg-light border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-tags fa-3x text-success"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-1">Total Kategori</h5>
                        <p class="card-text fs-2 fw-bold"><?= $total_kategori ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="card bg-light border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    
                </div>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <div class="row g-4">
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 text-center shadow-sm border-0">
                <div class="card-body p-4">
                    <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Kelola Produk</h5>
                    <p class="card-text text-muted">Atur semua produk, mulai dari tambah, edit, hingga hapus data.</p>
                    <a href="kelola_produk.php" class="btn btn-primary mt-3">Buka Halaman</a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 text-center shadow-sm border-0">
                <div class="card-body p-4">
                    <i class="fas fa-stream fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Kelola Kategori</h5>
                    <p class="card-text text-muted">Kelola kategori untuk pengelompokan produk yang lebih baik.</p>
                    <a href="kelola_kategori.php" class="btn btn-success mt-3">Buka Halaman</a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 text-center shadow-sm border-0">
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Memanggil footer
include 'includes/footer.php';
?>