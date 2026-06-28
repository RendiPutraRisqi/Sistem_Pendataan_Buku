<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendataan Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-book-open me-2"></i>
            <span>Pendataan Buku</span>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <i class="fas fa-chart-pie"></i><span>Dashboard</span>
            </a>
            <a href="data_buku.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'data_buku.php' ? 'active' : '' ?>">
                <i class="fas fa-table"></i><span>Data Buku</span>
            </a>
            <a href="tambah.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'tambah.php' ? 'active' : '' ?>">
                <i class="fas fa-plus-circle"></i><span>Tambah Buku</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <small>&copy; 2026</small>
        </div>
    </aside>

    <!-- Main -->
    <div class="main-content">
        <!-- Header -->
        <header class="top-header">
            <div class="header-left">
                <button class="btn-toggle-sidebar" id="toggleSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="page-title">
                    <?php
                    $page = basename($_SERVER['PHP_SELF'], '.php');
                    $titles = [
                        'index'     => 'Dashboard',
                        'data_buku' => 'Data Buku',
                        'tambah'    => 'Tambah Buku',
                        'edit'      => 'Edit Buku'
                    ];
                    echo $titles[$page] ?? 'Dashboard';
                    ?>
                </h5>
            </div>
            <div class="header-right">
                <span class="badge bg-primary-light text-primary">
                    <i class="fas fa-user me-1"></i> Admin
                </span>
            </div>
        </header>

        <!-- Content -->
        <main class="content-wrapper">