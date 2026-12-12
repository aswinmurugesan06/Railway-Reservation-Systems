<?php
// backend/login.php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Allow frontend to check current session status
    if (!empty($_SESSION['user_id'])) {
        jsonResponse(true, 'Authenticated', [
            'authenticated' => true,
            'user' => [
                'id' => (int) $_SESSION['user_id'],
                'full_name' => $_SESSION['full_name'] ?? '',
                'email' => $_SESSION['email'] ?? '',
            ]
        ]);
    }
    jsonResponse(false, 'Not authenticated', ['authenticated' => false]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed.', [], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if ($email === '' || $password === '') {
    jsonResponse(false, 'Email and password are required.', [], 400);
}

try {
    $stmt = $pdo->prepare('SELECT id, full_name, email, phone, password_hash FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        jsonResponse(false, 'Invalid email or password.', [], 401);
    }

    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email'] = $user['email'];

    jsonResponse(true, 'Login successful.', [
        'user' => [
            'id' => (int) $user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
        ]
    ]);
} catch (PDOException $e) {
    jsonResponse(false, 'Login failed due to a server error.', [], 500);
}
