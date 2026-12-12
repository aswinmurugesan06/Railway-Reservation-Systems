<?php
// backend/search_trains.php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed.', [], 405);
}

$trainId = isset($_GET['train_id']) ? (int) $_GET['train_id'] : 0;
$source = trim($_GET['source'] ?? '');
$destination = trim($_GET['destination'] ?? '');
$journeyDate = trim($_GET['journey_date'] ?? '');

try {
    // If a specific train_id is requested (e.g. on booking.html)
    if ($trainId > 0) {
        $stmt = $pdo->prepare('SELECT * FROM trains WHERE id = ? LIMIT 1');
        $stmt->execute([$trainId]);
        $train = $stmt->fetch();

        if (!$train) {
            jsonResponse(false, 'Train not found.', [], 404);
        }
        jsonResponse(true, 'Train details fetched.', ['train' => $train]);
    }

    // Search trains by source and/or destination
    $sql = 'SELECT * FROM trains WHERE 1=1';
    $params = [];

    if ($source !== '') {
        $sql .= ' AND LOWER(source) LIKE LOWER(?)';
        $params[] = '%' . $source . '%';
    }

    if ($destination !== '') {
        $sql .= ' AND LOWER(destination) LIKE LOWER(?)';
        $params[] = '%' . $destination . '%';
    }

    $sql .= ' ORDER BY departure_time ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $trains = $stmt->fetchAll();

    jsonResponse(true, 'Trains fetched successfully.', [
        'trains' => $trains,
        'journey_date' => $journeyDate
    ]);
} catch (PDOException $e) {
    jsonResponse(false, 'Failed to search trains.', [], 500);
}
