
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> - Panel Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #212529;
            --sidebar-link-color: #adb5bd;
            --sidebar-link-hover: #ffffff;
            --sidebar-link-active: #ffffff;
        }
        body {
            display: flex;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--sidebar-bg);
            padding-top: 1rem;
            transition: transform 0.3s ease-in-out;
            z-index: 1030;
        }
        .sidebar-header {
            padding: 0.5rem 1.5rem;
            margin-bottom: 1rem;
            color: white;
            font-size: 1.5rem;
        }
        .sidebar-header i { margin-right: 10px; }
        .sidebar-links { list-style: none; padding: 0; }
        .sidebar-links a {
            display: block;
            padding: 0.75rem 1.5rem;
            color: var(--sidebar-link-color);
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }
        .sidebar-links a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--sidebar-link-hover);
            border-left: 3px solid #0d6efd;
        }
        .sidebar-links a.active {
            background-color: #0d6efd;
            color: var(--sidebar-link-active);
        }
        .sidebar-links a i { margin-right: 0.75rem; width: 20px; }
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 1.5rem;
            transition: all 0.3s ease-in-out;
        }
        
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { width: 100%; margin-left: 0; }
        }
    </style>
    </head>
    <body>
        <div class="sidebar" id="sidebar">
        <h3 class="sidebar-header">
            <i class="fas fa-cogs"></i><strong>Admin</strong>
        </h3>
        <ul class="sidebar-links">
            <li>
                <a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i>Dashboard
                </a>
            </li>
            <li>
                <a href="kelola_produk.php" class="<?= ($current_page == 'kelola_produk.php' || $current_page == 'product_form.php') ? 'active' : '' ?>">
                    <i class="fas fa-box-open"></i>Kelola Produk
                </a>
            </li>
            <li>
                <a href="kelola_kategori.php" class="<?= ($current_page == 'kelola_kategori.php' || $current_page == 'category_form.php') ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i>Kelola Kategori
                </a>
            </li>
            <li>
                <a href="../index.php" class="<?= ($current_page == '../index.php') ? 'active' : '' ?>">
                    <i class="fas fa-store"></i>Lihat Toko
                </a>
            </li>
        </ul>
    </div>
</body>

