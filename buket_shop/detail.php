<?php
include 'includes/db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$prod = mysqli_query($conn, "SELECT p.*, c.name AS category_name 
                             FROM produk p LEFT JOIN categories c ON c.id=p.category_id 
                             WHERE p.id=$id");
if (mysqli_num_rows($prod)==0) { header("Location: index.php"); exit; }
$p = mysqli_fetch_assoc($prod);
?>
<!DOCTYPE html>
<html>
<head>
  <title><?= htmlspecialchars($p['nama']) ?> - Toko Buket</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php include 'includes/navbar.php'; ?>
<div class="container py-4">
  <div class="row">
    <div class="col-md-5">
      <img src="uploads/<?= htmlspecialchars($p['gambar'] ?: 'noimage.png') ?>" class="img-fluid rounded">
    </div>
    <div class="col-md-7">
      <h2 class="mb-1"><?= htmlspecialchars($p['nama']) ?></h2>
      <span class="badge bg-secondary mb-3"><?= htmlspecialchars($p['category_name'] ?? 'Tanpa Kategori') ?></span>
      <div class="h4">Rp <?= number_format((int)$p['harga'],0,',','.') ?></div>
      <p class="mt-3"><?= nl2br(htmlspecialchars($p['deskripsi'])) ?></p>
      <a href="../buket_shop/order.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-lg mt-2">Pesan Sekarang</a>
    </div>
  </div>
</div>
</body>
</html>
