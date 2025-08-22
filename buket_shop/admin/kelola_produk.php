<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$page_title = 'Kelola Produk';
include 'includes/header.php'; // Pastikan header.php sudah ada SweetAlert2 CDN
include 'includes/db.php';

// ▼▼▼ BLOK UNTUK MENAMPILKAN NOTIFIKASI SETELAH RELOAD ▼▼▼
if (isset($_SESSION['flash_message'])) {
    $flash = $_SESSION['flash_message'];
    $flash_json = json_encode($flash); 
    
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            const flashMessage = $flash_json;
            Swal.fire({
                icon: flashMessage.type,
                title: flashMessage.title,
                text: flashMessage.text,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
        });
    </script>";
    
    unset($_SESSION['flash_message']); // Hapus pesan agar tidak muncul lagi
}
// ▲▲▲ AKHIR BLOK NOTIFIKASI ▲▲▲

$query = "SELECT p.*, c.name AS category_name FROM produk p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC";
$products = mysqli_query($conn, $query);
$upload_dir = '../uploads/';
?>
<style>
    /* CSS Anda bisa ditambahkan di sini jika perlu */
</style>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h2">Daftar Produk</h1>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal" data-url="product_form.php?modal=1">
                <i class="fas fa-plus"></i> Tambah Produk Baru
            </button>
        </div>
    </div>
    
    <div class="card p-3 shadow-sm border-0">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" id="searchInput" class="form-control" placeholder="Cari produk berdasarkan nama...">
                    </div>
                </div>
            </div>

            <div class="row g-4" id="productGrid">
                <?php if (mysqli_num_rows($products) > 0): ?>
                    <?php while ($p = mysqli_fetch_assoc($products)): ?>
                        <?php
                            $image_path = (!empty($p['gambar']) && file_exists($upload_dir . $p['gambar']))
                                ? $upload_dir . $p['gambar']
                                : $upload_dir . 'noimage.png';
                        ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 product-card">
                            <div class="card h-100 shadow-sm border-0">
                                <img src="<?= $image_path ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nama']) ?>" style="height: 200px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title product-name"><?= htmlspecialchars($p['nama']) ?></h5>
                                    <p class="card-text text-muted mb-2"><span class="badge bg-secondary"><?= htmlspecialchars($p['category_name'] ?? 'Tanpa Kategori') ?></span></p>
                                    <p class="card-text fw-bold fs-5 text-primary mt-auto">Rp <?= number_format((int)$p['harga'], 0, ',', '.') ?></p>
                                </div>
                                <div class="card-footer bg-white border-0 p-3">
                                    <div class="d-grid gap-2 d-flex justify-content-end">
                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#productModal" data-url="product_form.php?id=<?= $p['id'] ?>&modal=1">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="product_delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <div class="alert alert-info">Belum ada produk.</div>
                    </div>
                <?php endif; ?>
                <div class="col-12 text-center d-none" id="noResultsMessage">
                    <div class="alert alert-warning">Produk tidak ditemukan.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="productModalLabel">Memuat...</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <iframe src="about:blank" frameborder="0" style="width: 100%; height: 65vh;"></iframe>
      </div>
    </div>
  </div>
</div>

<script>
    function closeModalAndReload() {
        const modalEl = document.getElementById("productModal");
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) {
            modal.hide();
        }
        modalEl.addEventListener("hidden.bs.modal", () => {
            location.reload();
        }, { once: true }); // 'once: true' agar event listener ini hanya berjalan sekali
    }
    
    // Fungsi ini untuk tombol "Batal" di dalam form iframe
    function closeModalOnly() {
        const modalEl = document.getElementById("productModal");
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) {
            modal.hide();
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        // --- Script untuk Pencarian Real-time ---
        const searchInput = document.getElementById("searchInput");
        const productGrid = document.getElementById("productGrid");
        const productCards = productGrid.getElementsByClassName("product-card");
        const noResultsMessage = document.getElementById("noResultsMessage");

        searchInput.addEventListener("keyup", function() {
            const filter = searchInput.value.toLowerCase();
            let visibleCount = 0;
            
            for (let card of productCards) {
                const productName = card.querySelector(".product-name").textContent.toLowerCase();
                if (productName.includes(filter)) {
                    card.style.display = "";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            }

            // Tampilkan atau sembunyikan pesan "tidak ditemukan"
            noResultsMessage.classList.toggle("d-none", visibleCount > 0);
        });

        // --- Script untuk mengontrol Modal Tambah/Edit Produk ---
        const productModal = document.getElementById("productModal");
        productModal.addEventListener("show.bs.modal", function (event) {
            const button = event.relatedTarget; // Tombol yang memicu modal
            const url = button.getAttribute("data-url");
            const iframe = productModal.querySelector("iframe");
            const modalTitle = productModal.querySelector(".modal-title");

            // Tentukan judul modal berdasarkan URL
            modalTitle.textContent = url.includes("id=") ? "Edit Produk" : "Tambah Produk Baru";
            
            // Setel sumber iframe
            iframe.src = url;
        });
        
        // Bersihkan iframe saat modal ditutup untuk menghentikan proses di dalamnya
        productModal.addEventListener("hidden.bs.modal", function () {
            const iframe = productModal.querySelector("iframe");
            iframe.src = "about:blank"; 
        });
    });
</script>

<?php
include 'includes/footer.php';
?>