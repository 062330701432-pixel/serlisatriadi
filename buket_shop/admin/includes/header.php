<?php
$page_title = isset($page_title) ? $page_title : 'Dashboard Admin';
?>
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

<?php
// Memanggil sidebar untuk ditampilkan
include 'sidenav.php';
?>

<div class="main-content" id="main-content">
    <nav class="navbar navbar-expand-lg navbar-light bg-light rounded shadow-sm mb-4">
        <div class="container-fluid">
            <button class="btn btn-primary d-lg-none" type="button" id="sidebar-toggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <span class="navbar-brand mb-0 h1 d-none d-lg-block"><?= htmlspecialchars($page_title) ?></span>

            <div class="ms-auto">
                <a href="../logout.php" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>