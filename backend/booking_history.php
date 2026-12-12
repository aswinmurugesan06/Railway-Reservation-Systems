<?php
// backend/booking_history.php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed.', [], 405);
}

$userId = requireAuth();
$pnrSearch = trim($_GET['pnr'] ?? '');

try {
    // Fetch user profile
    $userStmt = $pdo->prepare('SELECT id, full_name, email, phone, created_at FROM users WHERE id = ? LIMIT 1');
    $userStmt->execute([$userId]);
    $user = $userStmt->fetch();

    // Fetch booking statistics
    $statsStmt = $pdo->prepare(
        "SELECT
            COUNT(*) AS total_bookings,
            SUM(CASE WHEN status = 'CONFIRMED' THEN 1 ELSE 0 END) AS confirmed_bookings,
            SUM(CASE WHEN status = 'CANCELLED' THEN 1 ELSE 0 END) AS cancelled_bookings
         FROM bookings
         WHERE user_id = ?"
    );
    $statsStmt->execute([$userId]);
    $stats = $statsStmt->fetch();

    // Fetch bookings with train details (optionally filtered by PNR)
    $sql = 'SELECT b.*, t.train_number, t.train_name, t.source, t.destination, t.departure_time, t.arrival_time, t.duration
            FROM bookings b
            INNER JOIN trains t ON b.train_id = t.id
            WHERE b.user_id = ?';
    $params = [$userId];

    if ($pnrSearch !== '') {
        $sql .= ' AND UPPER(b.pnr) LIKE UPPER(?)';
        $params[] = '%' . $pnrSearch . '%';
    }

    $sql .= ' ORDER BY b.booked_at DESC';

    $bookingsStmt = $pdo->prepare($sql);
    $bookingsStmt->execute($params);
    $bookings = $bookingsStmt->fetchAll();

    // Attach passenger list to each booking
    $passengerStmt = $pdo->prepare('SELECT passenger_name, age, gender, seat_number FROM passengers WHERE booking_id = ?');
    foreach ($bookings as &$booking) {
        $passengerStmt->execute([$booking['id']]);
        $booking['passengers'] = $passengerStmt->fetchAll();
    }

    jsonResponse(true, 'Booking history fetched.', [
        'user' => $user,
        'stats' => [
            'total_bookings' => (int) ($stats['total_bookings'] ?? 0),
            'confirmed_bookings' => (int) ($stats['confirmed_bookings'] ?? 0),
            'cancelled_bookings' => (int) ($stats['cancelled_bookings'] ?? 0),
        ],
        'bookings' => $bookings,
    ]);
} catch (PDOException $e) {
    jsonResponse(false, 'Failed to fetch booking history.', [], 500);
}
