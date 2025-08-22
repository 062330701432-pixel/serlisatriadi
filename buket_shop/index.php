<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Toko Buket dan Seserahan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php include 'includes/navbar.php'; ?>
<div class="container py-4">

    <h2 class="mb-3">Koleksi Buket dan Seserahan</h2>

    <form class="row g-2 mb-4" method="get">
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                <?php
                $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
                $selected = isset($_GET['category']) ? $_GET['category'] : '';
                while ($c = mysqli_fetch_assoc($cats)) {
                    $sel = ($selected == $c['id']) ? 'selected' : '';
                    echo "<option value='{$c['id']}' $sel>{$c['name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-5">
            <input type="text" name="q" class="form-control" placeholder="Cari nama/deskripsi..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
        <div class="col-md-2">
            <a class="btn btn-outline-secondary w-100" href="index.php">Reset</a>
        </div>
    </form>

    <div class="row">
        <?php
        $where = [];
        if (!empty($_GET['category'])) {
            $cat = (int)$_GET['category'];
            $where[] = "p.category_id = {$cat}";
        }
        if (!empty($_GET['q'])) {
            $q = mysqli_real_escape_string($conn, $_GET['q']);
            $where[] = "(p.nama LIKE '%$q%' OR p.deskripsi LIKE '%$q%')";
        }
        $sqlWhere = $where ? ('WHERE '.implode(' AND ', $where)) : '';
        $sql = "SELECT p.*, c.name as category_name 
                FROM produk p 
                LEFT JOIN categories c ON c.id = p.category_id
                $sqlWhere ORDER BY p.id DESC";
        $query = mysqli_query($conn, $sql);
        if (mysqli_num_rows($query) == 0) {
            echo '<div class="col-12"><div class="alert alert-info">Belum ada produk yang cocok.</div></div>';
        }
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <div class="col-md-3">
            <div class="card mb-4 h-100">
                <img src="uploads/<?= htmlspecialchars(!empty($row['gambar']) ? $row['gambar'] : 'noimage.png') ?>" class="card-img-top" style="height:200px;object-fit:cover">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary mb-2"><?= htmlspecialchars($row['category_name'] ?? 'Tanpa Kategori') ?></span>
                    <h5 class="card-title mb-1"><?= htmlspecialchars($row['nama']) ?></h5>
                    <p class="text-muted small mb-2" style="min-height:40px"><?= htmlspecialchars($row['deskripsi']) ?></p>
                    <div class="mt-auto">
                        <div class="fw-bold mb-2">Rp <?= number_format((int)$row['harga'],0,',','.') ?></div>
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary w-100">Detail & Pesan</a>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>