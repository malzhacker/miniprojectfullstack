<?php

require_once __DIR__ . '/init.php';

if (!isLoggedIn() || ($_SESSION['role'] ?? '') !== 'customer') {
    setFlash('warning', 'Please log in to access that page.');
    redirect('login.php');
}
