<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

$bookingId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$bookingId) {
    setFlash('danger', 'Invalid ticket selected.');
    redirect('booking_history.php');
}

$connection = getDatabaseConnection();
$userId = (int) $_SESSION['user_id'];
$statement = $connection->prepare('SELECT b.booking_code, b.booking_date, b.ticket_category, b.unit_price, b.quantity, b.total_price, b.created_at, u.fullname, u.phone FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.id = ? AND b.user_id = ? LIMIT 1');
$statement->bind_param('ii', $bookingId, $userId);
$statement->execute();
$ticket = $statement->get_result()->fetch_assoc();

if (!$ticket) {
    setFlash('danger', 'Ticket not found or access is not allowed.');
    redirect('booking_history.php');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($ticket['booking_code']) ?> | Printable Ticket</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="print-page">
    <div class="print-actions no-print"><a href="booking_history.php">← Back to History</a><button type="button" onclick="window.print()">Print Ticket</button></div>
    <article class="print-ticket">
        <header class="ticket-header"><div class="ticket-logo">KZ</div><div><p>WELCOME TO</p><h1>KidZania Kuala Lumpur</h1><span>Official e-Ticket</span></div></header>
        <div class="ticket-code"><span>BOOKING CODE</span><strong><?= e($ticket['booking_code']) ?></strong></div>
        <section class="ticket-body">
            <div class="ticket-highlight"><span>VISIT DATE</span><strong><?= e(date('l, d F Y', strtotime($ticket['booking_date']))) ?></strong></div>
            <div class="ticket-grid">
                <div><span>Customer name</span><strong><?= e($ticket['fullname']) ?></strong></div>
                <div><span>Phone number</span><strong><?= e($ticket['phone']) ?></strong></div>
                <div><span>Ticket category</span><strong><?= e($ticket['ticket_category']) ?></strong></div>
                <div><span>Quantity</span><strong><?= e($ticket['quantity']) ?></strong></div>
                <div><span>Unit price</span><strong><?= e(formatPrice($ticket['unit_price'])) ?></strong></div>
                <div><span>Booked on</span><strong><?= e(date('d M Y, h:i A', strtotime($ticket['created_at']))) ?></strong></div>
            </div>
            <div class="ticket-total"><span>TOTAL PRICE</span><strong><?= e(formatPrice($ticket['total_price'])) ?></strong></div>
        </section>
        <footer class="ticket-footer"><p>Please present this ticket at the entrance. This ticket is valid only for the stated visit date.</p><strong>Learn • Play • Discover</strong></footer>
    </article>
</body>
</html>
