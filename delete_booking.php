<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    redirect('booking_history.php');
}

if (!verifyCsrfToken()) {
    setFlash('danger', 'The delete request has expired. Please try again.');
    redirect('booking_history.php');
}

$bookingId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$bookingId) {
    setFlash('danger', 'Invalid booking selected.');
    redirect('booking_history.php');
}

$connection = getDatabaseConnection();
$userId = (int) $_SESSION['user_id'];
$select = $connection->prepare('SELECT booking_code FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
$select->bind_param('ii', $bookingId, $userId);
$select->execute();
$booking = $select->get_result()->fetch_assoc();

if (!$booking) {
    setFlash('danger', 'Booking not found or access is not allowed.');
    redirect('booking_history.php');
}

$delete = $connection->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
$delete->bind_param('ii', $bookingId, $userId);
$delete->execute();
setFlash('success', 'Booking ' . $booking['booking_code'] . ' has been deleted.');
redirect('booking_history.php');
