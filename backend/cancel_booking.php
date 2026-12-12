<?php
// backend/cancel_booking.php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed.', [], 405);
}

$userId = requireAuth();
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$bookingId = (int) ($input['booking_id'] ?? 0);

if ($bookingId <= 0) {
    jsonResponse(false, 'Valid booking ID is required.', [], 400);
}

try {
    $pdo->beginTransaction();

    // Ensure booking belongs to the authenticated user
    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = ? AND user_id = ? FOR UPDATE');
    $stmt->execute([$bookingId, $userId]);
    $booking = $stmt->fetch();

    if (!$booking) {
        $pdo->rollBack();
        jsonResponse(false, 'Booking not found or unauthorized access.', [], 404);
    }

    if ($booking['status'] === 'CANCELLED') {
        $pdo->rollBack();
        jsonResponse(false, 'This booking is already cancelled.', [], 400);
    }

    // Update booking status
    $updateBooking = $pdo->prepare("UPDATE bookings SET status = 'CANCELLED' WHERE id = ?");
    $updateBooking->execute([$bookingId]);

    // Restore available seats on the train
    $updateTrain = $pdo->prepare('UPDATE trains SET available_seats = available_seats + ? WHERE id = ?');
    $updateTrain->execute([(int) $booking['num_passengers'], (int) $booking['train_id']]);

    $pdo->commit();

    jsonResponse(true, 'Booking cancelled successfully. Seats have been released.');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    jsonResponse(false, 'Failed to cancel booking.', [], 500);
}
