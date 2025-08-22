<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['name'])) {
  $name = trim($_POST['name']);
  $stmt = mysqli_prepare($conn, "INSERT INTO categories (name) VALUES (?)");
  mysqli_stmt_bind_param($stmt,'s',$name);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
  header("Location: kelola_kategori.php"); exit;
}

if (isset($_GET['del'])) {
  $id=(int)$_GET['del'];
  mysqli_query($conn,"DELETE FROM categories WHERE id=$id");
  header("Location: kelola_kategori.php"); exit;
}

$cats = mysqli_query($conn,"SELECT * FROM categories ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Kelola Kategori</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between mb-3">
    <h3>Kelola Kategori</h3>
    <a href="../admin/index.php" class="btn btn-outline-secondary">Dashboard</a>
  </div>

  <form method="post" class="row g-2 mb-4">
    <div class="col-md-6">
      <input type="text" name="name" class="form-control" placeholder="Nama kategori" required>
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Tambah</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>#</th><th>Nama</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php $no=1; while($c=mysqli_fetch_assoc($cats)){ ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($c['name']) ?></td>
          <td>
            <a class="btn btn-sm btn-danger" href="?del=<?= $c['id'] ?>" onclick="return confirm('Hapus kategori ini? Produk terkait akan jadi tanpa kategori.')">Hapus</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
