<?php
// backend/db.php
// Central database connection, session initialization, and JSON response helpers.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

$DB_HOST = 'localhost';
$DB_NAME = 'railway_reservation';
$DB_USER = 'root';
$DB_PASS = ''; // Default XAMPP MySQL password is empty

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed. Please ensure MySQL is running in XAMPP and railway_reservation database exists.'
    ]);
    exit;
}

/**
 * Send a JSON response and terminate execution.
 */
function jsonResponse(bool $success, string $message, array $data = [], int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message,
    ], $data));
    exit;
}

/**
 * Require an authenticated user session; returns user_id or sends 401.
 */
function requireAuth(): int
{
    if (empty($_SESSION['user_id'])) {
        jsonResponse(false, 'Authentication required. Please log in.', ['authenticated' => false], 401);
    }
    return (int) $_SESSION['user_id'];
}
