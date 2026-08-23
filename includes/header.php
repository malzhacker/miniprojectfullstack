<?php
$pageTitle = $pageTitle ?? 'KidZania e-Ticketing';
$flash = getFlash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Simple KidZania Kuala Lumpur ticket booking system">
    <title><?= e($pageTitle) ?> | KidZania KL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark main-nav no-print">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <span class="brand-mark">KZ</span>
            <span>KidZania <small>e-Ticketing</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item"><a class="nav-link" href="booking.php">Book Ticket</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking_history.php">Booking History</a></li>
                    <li class="nav-item ms-lg-3"><span class="navbar-text me-lg-3">Hi, <?= e($_SESSION['fullname']) ?></span></li>
                    <li class="nav-item"><a class="btn btn-light btn-sm" href="login.php?action=logout">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-warning btn-sm" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main>
    <?php if ($flash): ?>
        <div class="container pt-3 no-print">
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>
