<?php

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $location): never
{
    header('Location: ' . $location);
    exit;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function requireCustomer(): void
{
    if (!isLoggedIn() || ($_SESSION['role'] ?? '') !== 'customer') {
        setFlash('warning', 'Please log in to access that page.');
        redirect('login.php');
    }
}

function postString(string $key, string $default = ''): string
{
    $value = $_POST[$key] ?? $default;
    return is_string($value) ? $value : $default;
}

function cookieString(string $key, string $default = ''): string
{
    $value = $_COOKIE[$key] ?? $default;
    return is_string($value) ? $value : $default;
}

function textLength(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrfToken(): bool
{
    $submittedToken = $_POST['csrf_token'] ?? '';
    return is_string($submittedToken) && hash_equals(csrfToken(), $submittedToken);
}

function ticketPrices(): array
{
    return [
        'Infant (Under 2 years)' => 0.00,
        'Toddler (2 to 3 years)' => 41.00,
        'Kid (4 to 17 years)' => 85.00,
        'Adult (18 years and above)' => 47.00,
        'Senior Citizen (60 years and above)' => 35.00,
        'Disabled (OKU)' => 35.00,
    ];
}

function calculateTotal(string $category, int $quantity): float
{
    $prices = ticketPrices();
    return isset($prices[$category]) ? $prices[$category] * $quantity : 0.00;
}

function formatPrice(float|string $price): string
{
    return 'RM ' . number_format((float) $price, 2);
}

function isValidPhone(string $phone): bool
{
    $cleanPhone = str_replace([' ', '-'], '', $phone);
    return (bool) preg_match('/^(?:\+?60|0)1\d{8,9}$/', $cleanPhone);
}

function isValidDate(string $date): bool
{
    $dateObject = DateTime::createFromFormat('Y-m-d', $date);
    return $dateObject && $dateObject->format('Y-m-d') === $date;
}

function canModifyBooking(string $bookingDate): bool
{
    // Tomorrow is the last allowed day to modify a booking.
    return $bookingDate > date('Y-m-d');
}

function generateBookingCode(): string
{
    return 'KZ-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(5)));
}
