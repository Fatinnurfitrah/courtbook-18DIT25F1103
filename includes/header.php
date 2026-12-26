<?php
/*
 * Full Name:           FATIN NURFITRAH BINTI ROSLAN
 * Student Reg. Number: 18DIT25F1103
 * Class:               DIT 4C
 * Track & Group:       Software
 * Course:              DFP40443 - Full Stack Web Development
 * Assessment:          Practical Work 1
 * Academic Session:    Session II : 2026/2027
 */

declare(strict_types=1);

$cartCount = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$isLoggedIn = !empty($_SESSION['user']);
$currentPage = basename((string)($_SERVER['PHP_SELF'] ?? ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourtBook &mdash; PTSS Sports Unit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --cb-bg: #fff6f9;
            --cb-surface: #ffffff;
            --cb-pink: #f48fb1;
            --cb-pink-dark: #d85a8a;
            --cb-pink-soft: #fce4ec;
            --cb-pink-border: #f8bbd0;
            --cb-plum: #4a2538;
            --cb-muted: #8a6477;
        }

        body {
            font-family: 'Quicksand', 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(180deg, #fff6f9 0%, #fdf0f5 55%, #f9eef6 100%);
            color: var(--cb-plum);
        }

        .navbar-pastel {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--cb-pink-border);
        }

        .navbar-brand {
            color: var(--cb-pink-dark) !important;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .nav-link {
            color: var(--cb-plum) !important;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.45rem 0.95rem !important;
            transition: all 0.2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: var(--cb-pink-soft);
            color: var(--cb-pink-dark) !important;
        }

        .hero-banner {
            background: linear-gradient(135deg, #ffe4ee 0%, #f8d7e8 50%, #f3e5f5 100%);
            border: 1px solid var(--cb-pink-border);
            border-radius: 1.25rem;
            padding: 1.75rem 2rem;
            box-shadow: 0 10px 26px rgba(216, 90, 138, 0.08);
        }

        .card-pastel {
            background: var(--cb-surface);
            border: 1px solid var(--cb-pink-border);
            border-radius: 1.15rem;
            box-shadow: 0 8px 24px rgba(216, 90, 138, 0.07);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-pastel:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(216, 90, 138, 0.14);
        }

        .btn-pink {
            background: linear-gradient(135deg, #f06292 0%, #e57399 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            border-radius: 999px;
            padding: 0.55rem 1.35rem;
            box-shadow: 0 6px 14px rgba(216, 90, 138, 0.22);
            transition: all 0.2s ease;
        }

        .btn-pink:hover,
        .btn-pink:focus {
            background: linear-gradient(135deg, #d85a8a 0%, #c94c7a 100%);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-pink:disabled {
            background: #e5b7c8;
            box-shadow: none;
        }

        .btn-outline-pink {
            border: 1.5px solid var(--cb-pink);
            color: var(--cb-pink-dark);
            font-weight: 700;
            border-radius: 999px;
            padding: 0.45rem 1.1rem;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .btn-outline-pink:hover {
            background: var(--cb-pink-soft);
            color: var(--cb-pink-dark);
            border-color: var(--cb-pink-dark);
        }

        .badge-indoor {
            background-color: #fce4ec;
            color: #c2185b;
            font-weight: 700;
            border-radius: 999px;
            padding: 0.4rem 0.75rem;
        }

        .badge-outdoor {
            background-color: #f3e5f5;
            color: #7b1fa2;
            font-weight: 700;
            border-radius: 999px;
            padding: 0.4rem 0.75rem;
        }

        .rate-pill {
            background: #fff5f8;
            border: 1px solid #f8d2df;
            border-radius: 0.85rem;
            padding: 0.65rem 0.85rem;
        }

        .form-control,
        .form-select {
            border-radius: 0.8rem;
            border: 1.5px solid #f3c4d6;
            padding: 0.65rem 0.9rem;
            color: var(--cb-plum);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #ec407a;
            box-shadow: 0 0 0 0.2rem rgba(240, 98, 146, 0.18);
        }

        .table-pastel thead th {
            background-color: #fce4ec;
            color: #6d2c4c;
            border-bottom: 2px solid #f8bbd0;
            font-weight: 700;
        }

        .table-pastel tfoot th {
            background-color: #fff0f5;
            color: var(--cb-plum);
        }

        .footer-pastel {
            background: rgba(255, 255, 255, 0.92);
            border-top: 1px solid var(--cb-pink-border);
            color: var(--cb-muted);
        }

        .text-plum-muted {
            color: var(--cb-muted);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-pastel sticky-top shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fs-4" href="index.php">&#127992; CourtBook</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto gap-1 mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Courts</a>
                </li>
                <?php if ($isLoggedIn): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'booking_form.php' ? 'active' : '' ?>" href="booking_form.php">Book Court</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'cart.php' ? 'active' : '' ?>" href="cart.php">
                            Cart <span class="badge rounded-pill ms-1" style="background:#f06292;"><?= $cartCount ?></span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <?php if ($isLoggedIn): ?>
                    <span class="small fw-semibold text-plum-muted me-1">
                        Hi, <?= htmlspecialchars((string)$_SESSION['user']['name'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-pink btn-sm">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-pink btn-sm">Student Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container flex-grow-1 pb-5">
