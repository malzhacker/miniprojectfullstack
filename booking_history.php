<?php
require_once __DIR__ . '/config.php';
requireCustomer();

$connection = getDatabaseConnection();
$userId = (int) $_SESSION['user_id'];

// Delete is handled here because it belongs to booking history management.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && postString('action') === 'delete') {
    if (!verifyCsrfToken()) {
        setFlash('danger', 'The delete request has expired. Please try again.');
        redirect('booking_history.php');
    }

    $bookingId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$bookingId) {
        setFlash('danger', 'Invalid booking selected.');
        redirect('booking_history.php');
    }

    $delete = $connection->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
    $delete->bind_param('ii', $bookingId, $userId);
    $delete->execute();

    $message = $delete->affected_rows > 0
        ? 'Booking has been deleted successfully.'
        : 'Booking not found or access is not allowed.';
    setFlash($delete->affected_rows > 0 ? 'success' : 'danger', $message);
    redirect('booking_history.php');
}

$statement = $connection->prepare('SELECT id, booking_code, booking_date, ticket_category, unit_price, quantity, total_price, created_at FROM bookings WHERE user_id = ? ORDER BY created_at DESC');
$statement->bind_param('i', $userId);
$statement->execute();
$bookings = $statement->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Booking History';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner compact-banner"><div class="container d-md-flex justify-content-between align-items-end"><div><span class="eyebrow">CUSTOMER AREA</span><h1>Booking History</h1><p class="mb-0">View and manage tickets booked using your account.</p></div><a class="btn btn-warning mt-3 mt-md-0" href="booking.php">+ New Booking</a></div></section>
<section class="container py-5">
    <?php if (!$bookings): ?>
        <div class="empty-state"><div class="empty-icon">🎟</div><h2>No bookings yet</h2><p>When you make a booking, it will appear here.</p><a class="btn btn-danger" href="booking.php">Book Your First Ticket</a></div>
    <?php else: ?>
        <div class="table-responsive history-table-wrap">
            <table class="table align-middle history-table">
                <thead><tr><th>Booking</th><th>Visit Date</th><th>Ticket</th><th>Qty.</th><th>Total</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <?php $editable = canModifyBooking($booking['booking_date']); ?>
                    <tr>
                        <td><strong><?= e($booking['booking_code']) ?></strong><small>Created <?= e(date('d M Y', strtotime($booking['created_at']))) ?></small></td>
                        <td><?= e(date('d M Y', strtotime($booking['booking_date']))) ?></td>
                        <td><?= e($booking['ticket_category']) ?><small><?= e(formatPrice($booking['unit_price'])) ?> each</small></td>
                        <td><?= e($booking['quantity']) ?></td>
                        <td><strong><?= e(formatPrice($booking['total_price'])) ?></strong></td>
                        <td><span class="status-pill <?= $booking['booking_date'] >= date('Y-m-d') ? 'upcoming' : 'past' ?>"><?= $booking['booking_date'] >= date('Y-m-d') ? 'Upcoming' : 'Visited' ?></span></td>
                        <td>
                            <div class="action-buttons justify-content-end">
                                <?php if ($editable): ?>
                                    <a class="btn btn-sm btn-outline-primary" href="edit_booking.php?id=<?= e($booking['id']) ?>">Edit</a>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline-secondary" type="button" disabled title="Editing closes one day before the visit">Edit</button>
                                <?php endif; ?>
                                <a class="btn btn-sm btn-outline-dark" href="print_ticket.php?id=<?= e($booking['id']) ?>" target="_blank">Print</a>
                                <form method="post" action="booking_history.php" class="delete-form">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($booking['id']) ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="small text-secondary mt-3">Edit is available until at least one day before the booking date. Delete requires confirmation.</p>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
