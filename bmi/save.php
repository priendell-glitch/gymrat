<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
$user = require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'That BMI check-in expired. Please try again.');
    redirect('index.php#bmi-reader');
}

$height = filter_var($_POST['height_cm'] ?? null, FILTER_VALIDATE_FLOAT);
$weight = filter_var($_POST['weight_kg'] ?? null, FILTER_VALIDATE_FLOAT);
if ($height === false || $weight === false || $height < 80 || $height > 250 || $weight < 25 || $weight > 400) {
    set_flash('error', 'Enter a height from 80–250 cm and a weight from 25–400 kg.');
    redirect('index.php#bmi-reader');
}

$heightMetres = $height / 100;
$bmiValue = round($weight / ($heightMetres * $heightMetres), 2);
try {
    $query = db()->prepare('INSERT INTO bmi_records (user_id, height_cm, weight_kg, bmi_value) VALUES (:user_id, :height_cm, :weight_kg, :bmi_value)');
    $query->execute([
        'user_id' => $user['id'],
        'height_cm' => $height,
        'weight_kg' => $weight,
        'bmi_value' => $bmiValue,
    ]);
    set_flash('success', 'BMI reading saved. Keep checking in at your own pace.');
} catch (Throwable $exception) {
    set_flash('error', 'Could not save that reading. Check the database setup and try again.');
}
redirect('index.php#bmi-reader');
