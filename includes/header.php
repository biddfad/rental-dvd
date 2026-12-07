<?php
/**
 * Global Header Template - Modern Cinematic Dark Theme
 * Sistem Informasi Rental DVD
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = $pageTitle ?? 'Sistem Informasi Rental DVD';
$currentRole = $_SESSION['role'] ?? null;
$currentUserName = $_SESSION['nama_lengkap'] ?? 'Pengguna';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle); ?> - Rental DVD</title>
    <!-- Google Fonts: Plus Jakarta Sans & Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-base: #08090d;
            --bg-surface: #0f121a;
            --bg-card: #141824;
            --bg-card-hover: #1b2132;
            --border-color: rgba(255, 255, 255, 0.08);
            --border-focus: rgba(229, 9, 20, 0.5);
            --accent-red: #e50914;
            --accent-red-hover: #b80710;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            background-color: var(--bg-base);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .font-heading {
            font-family: 'Montserrat', sans-serif;
            letter-spacing: -0.5px;
        }

        .main-content {
            flex: 1;
            padding-bottom: 3rem;
        }

        /* Glassmorphism Navigation */
        .navbar-cinematic {
            background: rgba(8, 9, 13, 0.88);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .navbar-cinematic .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            letter-spacing: 1.5px;
            font-size: 1.25rem;
            color: #fff;
        }

        .navbar-cinematic .nav-link {
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: color 0.2s ease;
        }

        .navbar-cinematic .nav-link:hover,
        .navbar-cinematic .nav-link.active {
            color: #fff;
        }

        /* Dark Modern Cards */
        .card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            color: var(--text-main);
        }

        .card-header {
            background-color: rgba(255, 255, 255, 0.03) !important;
            border-bottom: 1px solid var(--border-color) !important;
            color: #fff !important;
            padding: 1.1rem 1.4rem;
        }

        .card-header.bg-white {
            background-color: rgba(255, 255, 255, 0.03) !important;
            color: #fff !important;
        }

        .card.bg-light, .bg-light {
            background-color: rgba(255, 255, 255, 0.04) !important;
            color: var(--text-main) !important;
        }

        .text-dark {
            color: #f1f5f9 !important;
        }

        /* Modern Inputs & Forms */
        .form-label {
            color: #e2e8f0;
            font-size: 0.88rem;
            margin-bottom: 0.4rem;
        }

        .form-control, .form-select {
            background-color: #121622 !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            color: #f8fafc !important;
            border-radius: 8px;
            padding: 0.65rem 1rem;
            color-scheme: dark;
        }

        .form-control:focus, .form-select:focus {
            background-color: #192033 !important;
            border-color: var(--accent-red) !important;
            box-shadow: 0 0 0 3px rgba(229, 9, 20, 0.25) !important;
            color: #fff !important;
        }

        .form-control:read-only,
        .form-control[readonly],
        .form-control:disabled,
        .form-control.bg-light {
            background-color: #0b0e16 !important;
            color: #cbd5e1 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            cursor: default;
        }

        .form-select option {
            background-color: #141824;
            color: #f8fafc;
        }

        .form-control::placeholder {
            color: #64748b;
        }

        /* Modern Tables */
        .table {
            color: var(--text-main);
            border-color: var(--border-color);
            margin-bottom: 0;
        }

        .table thead th,
        .table thead.table-light th {
            background-color: rgba(255, 255, 255, 0.04) !important;
            color: #cbd5e1 !important;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-color) !important;
            padding: 0.9rem 1rem;
        }

        .table tbody td {
            background-color: transparent;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            padding: 0.9rem 1rem;
            color: #cbd5e1;
        }

        .table-hover tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.03);
            color: #fff;
        }

        /* Red Accent Buttons */
        .btn-cinematic-red {
            background-color: var(--accent-red);
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            padding: 0.6rem 1.3rem;
            transition: all 0.2s ease;
        }

        .btn-cinematic-red:hover {
            background-color: var(--accent-red-hover);
            color: #fff;
            box-shadow: 0 4px 15px rgba(229, 9, 20, 0.4);
            transform: translateY(-1px);
        }

        .btn-cinematic-outline {
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.25);
            font-weight: 500;
            border-radius: 8px;
            padding: 0.6rem 1.3rem;
            transition: all 0.2s ease;
        }

        .btn-cinematic-outline:hover {
            border-color: #fff;
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
        }

        /* Modern Poster Cards */
        .poster-card {
            border-radius: 12px;
            overflow: hidden;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            transition: all 0.3s cubic-bezier(0.2, 0, 0, 1);
            position: relative;
        }

        .poster-card:hover {
            transform: translateY(-8px);
            border-color: rgba(229, 9, 20, 0.5);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6), 0 0 20px rgba(229, 9, 20, 0.2);
        }

        .poster-img-wrapper {
            position: relative;
            padding-top: 145%;
            overflow: hidden;
            background: #000;
        }

        .poster-img-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .poster-card:hover .poster-img-wrapper img {
            transform: scale(1.06);
        }

        .poster-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(8, 9, 13, 0.95) 100%);
            padding: 1.5rem 1rem 0.8rem 1rem;
        }

        /* Red Dot Indicator */
        .red-dot {
            width: 8px;
            height: 8px;
            background-color: var(--accent-red);
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 8px var(--accent-red);
        }

        footer {
            background-color: #050608;
            border-top: 1px solid var(--border-color);
            color: var(--text-muted);
        }
    </style>
</head>
<body>
<?php include_once __DIR__ . '/navbar.php'; ?>
<main class="main-content">
    <div class="container-fluid px-lg-5 px-3 pt-3">
        <?php if (!empty($_SESSION['flash_sukses'])): ?>
            <div class="alert alert-success alert-dismissible fade show bg-success bg-opacity-25 border-success text-white" role="alert">
                <strong>Sukses:</strong> <?= htmlspecialchars($_SESSION['flash_sukses']); ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_sukses']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show bg-danger bg-opacity-25 border-danger text-white" role="alert">
                <strong>Perhatian:</strong> <?= htmlspecialchars($_SESSION['flash_error']); ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>
