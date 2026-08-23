<?php
require_once __DIR__ . '/config.php';
requireCustomer();

$prices = ticketPrices();
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$draft = $_SESSION['booking_draft'] ?? [];
$bookingDate = $isPost ? postString('booking_date') : (string) ($draft['booking_date'] ?? '');
$category = $isPost ? postString('ticket_category') : (string) ($draft['ticket_category'] ?? '');
$quantityInput = $isPost ? postString('quantity') : (string) ($draft['quantity'] ?? '1');
$quantity = filter_var($quantityInput, FILTER_VALIDATE_INT);
$errors = [];

if ($isPost) {
    if (!verifyCsrfToken()) {
        $errors[] = 'The form has expired. Please try again.';
    }
    if (!isValidDate($bookingDate) || $bookingDate < date('Y-m-d')) {
        $errors[] = 'Booking date cannot be in the past.';
    }
    if (!array_key_exists($category, $prices)) {
        $errors[] = 'Please select a valid ticket category.';
    }
    if ($quantity === false || $quantity < 1 || $quantity > 20) {
        $errors[] = 'Quantity must be a whole number between 1 and 20 tickets.';
    }

    if (!$errors) {
        $_SESSION['booking_draft'] = [
            'user_id' => $_SESSION['user_id'],
            'booking_date' => $bookingDate,
            'ticket_category' => $category,
            'unit_price' => $prices[$category],
            'quantity' => $quantity,
            'total_price' => calculateTotal($category, $quantity),
            'created_at' => time(),
        ];
        redirect('confirm_booking.php');
    }
}

$pageTitle = 'Book Ticket';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <div class="container"><span class="eyebrow">CUSTOMER AREA</span><h1>Book Your Ticket</h1><p>Complete the details below and review your booking before payment.</p></div>
</section>
<section class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="content-card">
                <div class="card-title-row"><div><span class="mini-label">STEP 1 OF 2</span><h2>Visit details</h2></div><span class="badge text-bg-warning">Booking Form</span></div>
                <?php if ($errors): ?>
                    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
                <?php endif; ?>
                <form method="post" id="bookingForm" novalidate>
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label" for="booking_date">Booking date</label>
                        <input class="form-control" type="date" id="booking_date" name="booking_date" value="<?= e($bookingDate) ?>" min="<?= date('Y-m-d') ?>">
                        <div class="field-error" id="bookingDateError"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="ticket_category">Ticket category</label>
                        <select class="form-select" id="ticket_category" name="ticket_category">
                            <option value="">-- Select category --</option>
                            <?php foreach ($prices as $ticketName => $ticketPrice): ?>
                                <option value="<?= e($ticketName) ?>" data-price="<?= e($ticketPrice) ?>" <?= $category === $ticketName ? 'selected' : '' ?>><?= e($ticketName) ?> - <?= $ticketPrice > 0 ? e(formatPrice($ticketPrice)) : 'FREE' ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="field-error" id="categoryError"></div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="quantity">Quantity</label>
                        <input class="form-control" type="number" id="quantity" name="quantity" value="<?= e($quantityInput) ?>" min="1" max="20" step="1">
                        <div class="field-error" id="quantityError"></div>
                    </div>
                    <div class="booking-total mb-4"><span>Estimated total</span><strong id="liveTotal">RM 0.00</strong></div>
                    <button class="btn btn-danger btn-lg w-100" type="submit">Proceed Booking</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="content-card mb-4">
                <span class="mini-label">ACCOUNT INFORMATION</span>
                <h2 class="h4 mt-2">Booking for</h2>
                <dl class="user-details mb-0">
                    <div><dt>Full name</dt><dd><?= e($_SESSION['fullname']) ?></dd></div>
                    <div><dt>Phone</dt><dd><?= e($_SESSION['phone']) ?></dd></div>
                    <div><dt>Role</dt><dd class="text-capitalize"><?= e($_SESSION['role']) ?></dd></div>
                    <div><dt>Registered</dt><dd><?= e(date('d M Y', strtotime($_SESSION['regdate']))) ?></dd></div>
                </dl>
            </div>
            <div class="notice-box"><strong>Please note</strong><p class="mb-0">Bookings may only be edited at least one day before the visit date.</p></div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
