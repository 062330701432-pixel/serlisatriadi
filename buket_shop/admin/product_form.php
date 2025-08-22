<?php
session_start();
include 'includes/db.php'; // Koneksi ke database

// Inisialisasi variabel produk
$product = [
    'id' => '',
    'nama' => '',
    'harga' => '',
    'deskripsi' => '',
    'category_id' => '',
    'gambar' => ''
];
$is_edit = false;

// --- LOGIKA SIMPAN DATA (TAMBAH/EDIT) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $id = mysqli_real_escape_string($conn, $_POST['id'] ?? '');

    // Logika upload gambar
    $gambar_name = $_POST['gambar_lama'] ?? '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_dir = '../uploads/';
        // Buat nama file unik untuk menghindari tumpang tindih
        $gambar_name = time() . '_' . basename($_FILES['gambar']['name']);
        $target_file = $upload_dir . $gambar_name;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file);
    }

    if (!empty($id)) {
        // Proses UPDATE (Edit)
        $query = "UPDATE produk SET nama='$nama', harga='$harga', deskripsi='$deskripsi', category_id='$category_id', gambar='$gambar_name' WHERE id=$id";
    } else {
        // Proses INSERT (Tambah Baru)
        $query = "INSERT INTO produk (nama, harga, deskripsi, category_id, gambar) VALUES ('$nama', '$harga', '$deskripsi', '$category_id', '$gambar_name')";
    }

    if (mysqli_query($conn, $query)) {
        // ▼▼▼ INI BAGIAN PENTING UNTUK NOTIFIKASI ▼▼▼
        $_SESSION['flash_message'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Produk berhasil disimpan.'
        ];
        // Panggil fungsi JS di halaman induk untuk menutup modal & reload
        echo "<script>parent.closeModalAndReload();</script>";
        exit;
    } else {
        // Handle error jika gagal
        echo "Error: " . mysqli_error($conn);
    }
}

// --- LOGIKA MENGAMBIL DATA UNTUK FORM EDIT ---
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $is_edit = true;
    $result = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id");
    $product = mysqli_fetch_assoc($result);
}

// Ambil daftar kategori untuk dropdown
$categories_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Menghilangkan scrollbar di body karena ini di dalam iframe */
        body { background-color: #fff; padding: 1.5rem; } 
    </style>
</head>
<body>
    <form action="product_form.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">
        <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($product['gambar']) ?>">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($product['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" class="form-control" id="harga" name="harga" value="<?= htmlspecialchars($product['harga']) ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="">- Pilih Kategori -</option>
                <?php while ($cat = mysqli_fetch_assoc($categories_query)): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?= htmlspecialchars($product['deskripsi']) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Produk</label>
            <input class="form-control" type="file" id="gambar" name="gambar" onchange="previewImage()">
            <img id="imagePreview" src="<?= (!empty($product['gambar'])) ? '../uploads/' . $product['gambar'] : '' ?>" alt="Preview Gambar" class="img-thumbnail mt-2" style="max-width: 150px; <?= empty($product['gambar']) ? 'display:none;' : '' ?>">
        </div>

        <hr>

        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary" onclick="parent.closeModalOnly()">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>

    <script>
        // Fungsi sederhana untuk preview gambar sebelum diupload
        function previewImage() {
            const image = document.querySelector('#gambar');
            const imgPreview = document.querySelector('#imagePreview');
            
            imgPreview.style.display = 'block';
            
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>
</body>
</html>