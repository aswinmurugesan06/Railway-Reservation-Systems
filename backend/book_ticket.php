<?php
// backend/book_ticket.php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed.', [], 405);
}

$userId = requireAuth();
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$trainId = (int) ($input['train_id'] ?? 0);
$journeyDate = trim($input['journey_date'] ?? '');
$passengers = $input['passengers'] ?? [];

if ($trainId <= 0 || $journeyDate === '' || !is_array($passengers) || count($passengers) === 0) {
    jsonResponse(false, 'Train, journey date, and at least one passenger are required.', [], 400);
}

// Validate journey date format and ensure it is not in the past
$dateObj = DateTime::createFromFormat('Y-m-d', $journeyDate);
if (!$dateObj || $dateObj->format('Y-m-d') !== $journeyDate) {
    jsonResponse(false, 'Invalid journey date format. Use YYYY-MM-DD.', [], 400);
}

$today = new DateTime('today');
if ($dateObj < $today) {
    jsonResponse(false, 'Journey date cannot be in the past.', [], 400);
}

$numPassengers = count($passengers);
if ($numPassengers > 6) {
    jsonResponse(false, 'You can book a maximum of 6 passengers per ticket.', [], 400);
}

// Validate each passenger
$allowedGenders = ['Male', 'Female', 'Other'];
foreach ($passengers as $index => $p) {
    $name = trim($p['name'] ?? '');
    $age = (int) ($p['age'] ?? 0);
    $gender = trim($p['gender'] ?? '');

    if ($name === '' || $age < 1 || $age > 120 || !in_array($gender, $allowedGenders, true)) {
        $num = $index + 1;
        jsonResponse(false, "Invalid details for passenger #$num.", [], 400);
    }
}

try {
    $pdo->beginTransaction();

    // Lock the train row to prevent race conditions on available_seats
    $trainStmt = $pdo->prepare('SELECT * FROM trains WHERE id = ? FOR UPDATE');
    $trainStmt->execute([$trainId]);
    $train = $trainStmt->fetch();

    if (!$train) {
        $pdo->rollBack();
        jsonResponse(false, 'Selected train does not exist.', [], 404);
    }

    if ((int) $train['available_seats'] < $numPassengers) {
        $pdo->rollBack();
        jsonResponse(false, 'Not enough seats available on this train.', [], 409);
    }

    $totalAmount = (float) $train['ticket_price'] * $numPassengers;

    // Generate unique PNR (e.g., PNR + 7 alphanumeric/numeric chars)
    $pnr = 'PNR' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 7));

    // Insert booking
    $bookingStmt = $pdo->prepare(
        'INSERT INTO bookings (pnr, user_id, train_id, journey_date, num_passengers, total_amount, status)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $bookingStmt->execute([$pnr, $userId, $trainId, $journeyDate, $numPassengers, $totalAmount, 'CONFIRMED']);
    $bookingId = (int) $pdo->lastInsertId();

    // Assign seat numbers and insert passengers
    $baseSeat = (int) $train['total_seats'] - (int) $train['available_seats'] + 1;
    $passengerStmt = $pdo->prepare(
        'INSERT INTO passengers (booking_id, passenger_name, age, gender, seat_number)
         VALUES (?, ?, ?, ?, ?)'
    );

    $bookedPassengers = [];
    foreach ($passengers as $i => $p) {
        $seatNumber = 'S1-' . ($baseSeat + $i);
        $pName = trim($p['name']);
        $pAge = (int) $p['age'];
        $pGender = trim($p['gender']);

        $passengerStmt->execute([$bookingId, $pName, $pAge, $pGender, $seatNumber]);
        $bookedPassengers[] = [
            'passenger_name' => $pName,
            'age' => $pAge,
            'gender' => $pGender,
            'seat_number' => $seatNumber,
        ];
    }

    // Deduct available seats
    $updateTrain = $pdo->prepare('UPDATE trains SET available_seats = available_seats - ? WHERE id = ?');
    $updateTrain->execute([$numPassengers, $trainId]);

    $pdo->commit();

    jsonResponse(true, 'Ticket booked successfully!', [
        'booking' => [
            'id' => $bookingId,
            'pnr' => $pnr,
            'train_number' => $train['train_number'],
            'train_name' => $train['train_name'],
            'source' => $train['source'],
            'destination' => $train['destination'],
            'departure_time' => $train['departure_time'],
            'arrival_time' => $train['arrival_time'],
            'journey_date' => $journeyDate,
            'num_passengers' => $numPassengers,
            'total_amount' => number_format($totalAmount, 2, '.', ''),
            'status' => 'CONFIRMED',
            'passengers' => $bookedPassengers,
        ]
    ], 201);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    jsonResponse(false, 'Booking failed due to a server error.', [], 500);
}
