<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Toko Buket Online</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="text-center mb-4">Toko Buket Online</h2>
    <div class="row">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM produk");
        // Mengecek apakah ada produk yang ditemukan
        if (mysqli_num_rows($query) == 0) {
            echo '<div class="col-12"><div class="alert alert-info text-center">Belum ada produk yang tersedia.</div></div>';
        }

        while ($row = mysqli_fetch_assoc($query)) {
            // Menentukan nama gambar yang akan ditampilkan
            // Jika kolom 'gambar' kosong, gunakan 'noimage.png'
            $image_name = empty($row['gambar']) ? 'noimage.png' : htmlspecialchars($row['gambar']);
        ?>
        <div class="col-md-3">
            <div class="card mb-4">
                <img src="uploads/<?php echo $image_name; ?>" class="card-img-top" style="height:200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['nama']); ?></h5>
                    <p class="card-text">Rp <?php echo number_format($row['harga'],0,',','.'); ?></p>
                    <p class="text-muted"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
</body>
</html>