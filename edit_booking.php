<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

$bookingId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$bookingId) {
    setFlash('danger', 'Invalid booking selected.');
    redirect('booking_history.php');
}

$connection = getDatabaseConnection();
$userId = (int) $_SESSION['user_id'];
$select = $connection->prepare('SELECT id, booking_code, booking_date, ticket_category, quantity FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
$select->bind_param('ii', $bookingId, $userId);
$select->execute();
$booking = $select->get_result()->fetch_assoc();

if (!$booking) {
    setFlash('danger', 'Booking not found or access is not allowed.');
    redirect('booking_history.php');
}
if (!canModifyBooking($booking['booking_date'])) {
    setFlash('warning', 'This booking can no longer be edited. Changes must be made at least one day before the visit.');
    redirect('booking_history.php');
}

$prices = ticketPrices();
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$bookingDate = $isPost ? postString('booking_date') : $booking['booking_date'];
$category = $isPost ? postString('ticket_category') : $booking['ticket_category'];
$quantityInput = $isPost ? postString('quantity') : (string) $booking['quantity'];
$quantity = filter_var($quantityInput, FILTER_VALIDATE_INT);
$errors = [];

if ($isPost) {
    if (!verifyCsrfToken()) {
        $errors[] = 'The form has expired. Please try again.';
    }
    if (!isValidDate($bookingDate) || $bookingDate <= date('Y-m-d')) {
        $errors[] = 'The updated visit date must be at least one day from today.';
    }
    if (!array_key_exists($category, $prices)) {
        $errors[] = 'Please select a valid ticket category.';
    }
    if ($quantity === false || $quantity < 1 || $quantity > 20) {
        $errors[] = 'Quantity must be a whole number between 1 and 20 tickets.';
    }

    if (!$errors) {
        $unitPrice = (float) $prices[$category];
        $totalPrice = calculateTotal($category, $quantity);
        $update = $connection->prepare('UPDATE bookings SET booking_date = ?, ticket_category = ?, unit_price = ?, quantity = ?, total_price = ? WHERE id = ? AND user_id = ?');
        $update->bind_param('ssdidii', $bookingDate, $category, $unitPrice, $quantity, $totalPrice, $bookingId, $userId);
        $update->execute();
        setFlash('success', 'Booking ' . $booking['booking_code'] . ' has been updated.');
        redirect('booking_history.php');
    }
}

$pageTitle = 'Edit Booking';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner compact-banner"><div class="container"><span class="eyebrow">MODIFY BOOKING</span><h1><?= e($booking['booking_code']) ?></h1><p>Update your visit details below.</p></div></section>
<section class="container py-5">
    <div class="form-card mx-auto">
        <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="post" id="bookingForm" novalidate>
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= e($bookingId) ?>">
            <div class="mb-3"><label class="form-label" for="booking_date">Booking date</label><input class="form-control" type="date" id="booking_date" name="booking_date" value="<?= e($bookingDate) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>"><div class="field-error" id="bookingDateError"></div></div>
            <div class="mb-3"><label class="form-label" for="ticket_category">Ticket category</label><select class="form-select" id="ticket_category" name="ticket_category"><option value="">-- Select category --</option><?php foreach ($prices as $ticketName => $ticketPrice): ?><option value="<?= e($ticketName) ?>" data-price="<?= e($ticketPrice) ?>" <?= $category === $ticketName ? 'selected' : '' ?>><?= e($ticketName) ?> - <?= $ticketPrice > 0 ? e(formatPrice($ticketPrice)) : 'FREE' ?></option><?php endforeach; ?></select><div class="field-error" id="categoryError"></div></div>
            <div class="mb-3"><label class="form-label" for="quantity">Quantity</label><input class="form-control" type="number" id="quantity" name="quantity" value="<?= e($quantityInput) ?>" min="1" max="20" step="1"><div class="field-error" id="quantityError"></div></div>
            <div class="booking-total mb-4"><span>Updated total</span><strong id="liveTotal">RM 0.00</strong></div>
            <div class="d-flex gap-3"><a class="btn btn-outline-secondary flex-fill" href="booking_history.php">Cancel</a><button class="btn btn-danger flex-fill" type="submit">Save Changes</button></div>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
