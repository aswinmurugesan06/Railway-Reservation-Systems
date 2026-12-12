<?php
// backend/register.php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed.', [], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$fullName = trim($input['full_name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$password = $input['password'] ?? '';
$confirmPassword = $input['confirm_password'] ?? '';

// Server-side validation
if ($fullName === '' || $email === '' || $phone === '' || $password === '') {
    jsonResponse(false, 'All fields are required.', [], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Please enter a valid email address.', [], 400);
}

if (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
    jsonResponse(false, 'Please enter a valid phone number.', [], 400);
}

if (strlen($password) < 6) {
    jsonResponse(false, 'Password must be at least 6 characters long.', [], 400);
}

if ($confirmPassword !== '' && $password !== $confirmPassword) {
    jsonResponse(false, 'Passwords do not match.', [], 400);
}

try {
    // Check if email already exists
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        jsonResponse(false, 'An account with this email already exists.', [], 409);
    }

    // Hash password securely
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insert = $pdo->prepare('INSERT INTO users (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)');
    $insert->execute([$fullName, $email, $phone, $passwordHash]);

    jsonResponse(true, 'Registration successful! You can now log in.', [
        'user_id' => (int) $pdo->lastInsertId()
    ], 201);
} catch (PDOException $e) {
    jsonResponse(false, 'Registration failed due to a server error.', [], 500);
}
