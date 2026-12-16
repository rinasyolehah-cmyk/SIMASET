<?php
/**
 * includes/header.php
 * Template header HTML5 responsif menggunakan Bootstrap 5.3.2, Bootstrap Icons, dan SweetAlert2.
 * Variabel opsional sebelum include: $pageTitle (string)
 */
$pageTitle = $pageTitle ?? 'SIMASET - Sistem Manajemen Multi-Tabel';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <!-- Bootstrap 5.3.2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons 1.11.1 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- SweetAlert2 11 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .card {
            border: none;
            border-radius: 0.75rem;
        }
        .card-header {
            border-top-left-radius: 0.75rem !important;
            border-top-right-radius: 0.75rem !important;
        }
        .table thead th {
            white-space: nowrap;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigasi Utama Responsif -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-boxes me-2"></i>SIMASET
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSimaset" aria-controls="navbarSimaset" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSimaset">
                <ul class="navbar-nav ms-auto gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-speedometer2 me-1"></i>Rekap Data</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="create_pengguna.php"><i class="bi bi-person-plus me-1"></i>Tambah Pengguna</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="create_produk.php"><i class="bi bi-plus-square me-1"></i>Tambah Produk</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container flex-grow-1 pb-5">
