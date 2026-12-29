<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'That sign-up request expired. Please try again.');
    redirect('register.php');
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = strtolower(trim((string) ($_POST['email'] ?? '')));
$password = (string) ($_POST['password'] ?? '');
if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || strlen($password) < 8) {
    set_flash('error', 'Add your name, a valid email, and a password with at least 8 characters.');
    redirect('register.php');
}

try {
    $connection = db();
    $existing = $connection->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $existing->execute(['email' => $email]);
    if ($existing->fetch()) {
        set_flash('error', 'An account already uses that email. Try signing in instead.');
        redirect('register.php');
    }

    $insert = $connection->prepare('INSERT INTO users (name, email, password_hash, auth_provider) VALUES (:name, :email, :password_hash, \'password\')');
    $insert->execute([
        'name' => $name,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
} catch (Throwable $exception) {
    set_flash('error', 'Could not create your account. Check the database setup and try again.');
    redirect('register.php');
}

$_SESSION['registered_email'] = $email;
set_flash('success', 'Account created successfully. Log in with your new account.');
redirect('login.php');
