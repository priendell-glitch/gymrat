<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'That sign-in request expired. Please try again.');
    redirect('login.php');
}

$email = strtolower(trim((string) ($_POST['email'] ?? '')));
$password = (string) ($_POST['password'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    set_flash('error', 'Enter a valid email address and password.');
    redirect('login.php');
}

try {
    $query = db()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = :email AND password_hash IS NOT NULL ORDER BY id LIMIT 1');
    $query->execute(['email' => $email]);
    $user = $query->fetch();
} catch (Throwable $exception) {
    set_flash('error', 'Could not connect to GYMRAT. Check the database setup and try again.');
    redirect('login.php');
}

if (!$user || !password_verify($password, (string) $user['password_hash'])) {
    set_flash('error', 'The email or password does not match.');
    redirect('login.php');
}

sign_in_user($user);
redirect('index.php');
