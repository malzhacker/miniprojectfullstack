<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

$draft = $_SESSION['booking_draft'] ?? null;
if (!$draft || (int) $draft['user_id'] !== (int) $_SESSION['user_id'] || time() - (int) $draft['created_at'] > 900) {
    unset($_SESSION['booking_draft']);
    setFlash('warning', 'Your booking preview has expired. Please complete the form again.');
    redirect('booking.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $error = 'The form has expired. Please try again.';
    } elseif (!isValidDate($draft['booking_date']) || $draft['booking_date'] < date('Y-m-d')) {
        $error = 'This booking date is no longer available.';
    } elseif (!array_key_exists($draft['ticket_category'], ticketPrices()) || $draft['quantity'] < 1 || $draft['quantity'] > 20) {
        $error = 'The booking details are invalid. Please start again.';
    } else {
        $connection = getDatabaseConnection();
        $bookingCode = generateBookingCode();
        $userId = (int) $_SESSION['user_id'];
        $bookingDate = $draft['booking_date'];
        $category = $draft['ticket_category'];
        $unitPrice = (float) ticketPrices()[$category];
        $quantity = (int) $draft['quantity'];
        $totalPrice = calculateTotal($category, $quantity);

        $statement = $connection->prepare('INSERT INTO bookings (user_id, booking_code, booking_date, ticket_category, unit_price, quantity, total_price) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $statement->bind_param('isssdid', $userId, $bookingCode, $bookingDate, $category, $unitPrice, $quantity, $totalPrice);

        try {
            $statement->execute();
            unset($_SESSION['booking_draft']);
            setFlash('success', 'Booking ' . $bookingCode . ' has been created successfully.');
            redirect('booking_history.php');
        } catch (mysqli_sql_exception $exception) {
            error_log($exception->getMessage());
            $error = 'We could not save your booking. Please try again.';
        }
    }
}

$pageTitle = 'Confirm Booking';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner compact-banner"><div class="container"><span class="eyebrow">STEP 2 OF 2</span><h1>Confirm Your Booking</h1><p>Check every detail before saving it.</p></div></section>
<section class="container py-5">
    <div class="confirmation-card mx-auto">
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <div class="confirmation-heading"><div><span class="mini-label">BOOKING PREVIEW</span><h2>KidZania Kuala Lumpur</h2></div><span class="preview-stamp">PREVIEW</span></div>
        <div class="ticket-summary">
            <div><span>Customer</span><strong><?= e($_SESSION['fullname']) ?></strong></div>
            <div><span>Phone</span><strong><?= e($_SESSION['phone']) ?></strong></div>
            <div><span>Visit date</span><strong><?= e(date('d F Y', strtotime($draft['booking_date']))) ?></strong></div>
            <div><span>Category</span><strong><?= e($draft['ticket_category']) ?></strong></div>
            <div><span>Unit price</span><strong><?= e(formatPrice($draft['unit_price'])) ?></strong></div>
            <div><span>Quantity</span><strong><?= e($draft['quantity']) ?></strong></div>
        </div>
        <div class="grand-total"><span>Total price</span><strong><?= e(formatPrice($draft['total_price'])) ?></strong></div>
        <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
            <a class="btn btn-outline-secondary flex-fill" href="booking.php">Back to Edit</a>
            <form method="post" class="flex-fill"><?= csrfField() ?><button class="btn btn-danger w-100" type="submit">Confirm &amp; Save Booking</button></form>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
