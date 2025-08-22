<?php
session_start();
include 'includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$prod = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
if (mysqli_num_rows($prod)==0) { 
    header("Location: index.php"); 
    exit; 
}
$p = mysqli_fetch_assoc($prod);

// Nomor WhatsApp admin/toko (format internasional, tanpa 0 di depan)
$wa_number = "6282214412598"; 

// Format pesan yang akan dikirim ke WhatsApp
$pesan = "Halo, saya ingin memesan produk berikut:%0A".
         "Nama Produk: ".$p['nama']."%0A".
         "Harga: Rp ".number_format((int)$p['harga'],0,',','.')."%0A".
         "Jumlah: 1";

$wa_url = "https://wa.me/$wa_number?text=$pesan";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Pesan: <?= htmlspecialchars($p['nama']) ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php include 'includes/navbar.php'; ?>
<div class="container py-4">
  <h3 class="mb-3">Detail Produk</h3>
  <div class="row">
    <div class="col-md-5">
      <div class="card">
        <img src="uploads/<?= htmlspecialchars($p['gambar'] ?: 'noimage.png') ?>" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($p['nama']) ?></h5>
          <div class="fw-bold">Rp <?= number_format((int)$p['harga'],0,',','.') ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <a href="<?= $wa_url ?>" target="_blank" class="btn btn-success btn-lg">
        <i class="bi bi-whatsapp"></i> Pesan via WhatsApp
      </a>
    </div>
  </div>
</div>
</body>
</html>
