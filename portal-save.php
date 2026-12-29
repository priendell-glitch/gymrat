<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
$user = require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'That save request expired. Please try again.');
    redirect('index.php');
}

$role = (string) ($user['role'] ?? 'member');
$module = (string) ($_POST['module'] ?? '');
$membershipAction = (string) ($_POST['membership_action'] ?? '');
$allowed = [
    'members' => ['admin', 'staff'],
    'staff' => ['admin'],
    'membership' => ['admin', 'staff'],
    'payments' => ['admin', 'staff'],
    'attendance' => ['admin', 'staff'],
    'workouts' => ['admin', 'staff'],
    'my-workouts' => ['member'],
    'goals' => ['admin', 'member'],
    'progress' => ['admin', 'member'],
    'food' => ['admin'],
    'shop' => ['admin', 'staff'],
];
if (!isset($allowed[$module]) || !in_array($role, $allowed[$module], true)) {
    set_flash('error', 'You do not have access to save this record.');
    redirect('index.php');
}

$getText = static function (string $key): string {
    return trim((string) ($_POST[$key] ?? ''));
};
$isValidDate = static function (string $value): bool {
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
};
$memberId = static function (PDO $connection, string $value): int {
    $id = filter_var($value, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        throw new InvalidArgumentException('Select a member.');
    }
    $query = $connection->prepare("SELECT id FROM users WHERE id = :id AND role = 'member'");
    $query->execute(['id' => $id]);
    if (!$query->fetch()) {
        throw new InvalidArgumentException('The selected member was not found.');
    }
    return (int) $id;
};

$uploadedImagePath = null;
try {
    $connection = db();
    if ($module === 'members' || $module === 'staff') {
        $name = $getText('name');
        $email = strtolower($getText('email'));
        $password = (string) ($_POST['password'] ?? '');
        $phone = $getText('phone');
        if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || strlen($password) < 8 || strlen($phone) > 30) {
            throw new InvalidArgumentException('Enter a name, valid email, and temporary password with at least 8 characters.');
        }
        $existing = $connection->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $existing->execute(['email' => $email]);
        if ($existing->fetch()) {
            throw new InvalidArgumentException('An account already uses that email address.');
        }
        $membershipPlan = null;
        if ($module === 'members' && $role === 'admin') {
            $planId = filter_var($_POST['plan_id'] ?? null, FILTER_VALIDATE_INT);
            if ($planId === false || $planId < 1) {
                throw new InvalidArgumentException('Select a membership plan for this member.');
            }
            $planQuery = $connection->prepare("SELECT id, duration, price FROM membership_plans WHERE id = :id AND status = 'Active'");
            $planQuery->execute(['id' => $planId]);
            $membershipPlan = $planQuery->fetch();
            if (!$membershipPlan || !in_array($membershipPlan['duration'], ['Monthly', 'Quarterly', 'Annual'], true)) {
                throw new InvalidArgumentException('Select an active monthly, quarterly, or annual membership plan.');
            }
            $connection->beginTransaction();
        }
        $accountRole = $module === 'staff' ? 'staff' : 'member';
        $insert = $connection->prepare('INSERT INTO users (name, email, phone, password_hash, auth_provider, role) VALUES (:name, :email, :phone, :password_hash, \'password\', :role)');
        $insert->execute([
            'name' => $name,
            'email' => $email,
            'phone' => $phone !== '' ? $phone : null,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $accountRole,
        ]);
        if ($membershipPlan !== null) {
            $start = new DateTimeImmutable('today');
            $end = match ($membershipPlan['duration']) {
                'Quarterly' => $start->modify('+3 months'),
                'Annual' => $start->modify('+1 year'),
                default => $start->modify('+1 month'),
            };
            $membershipInsert = $connection->prepare('INSERT INTO member_memberships (member_id, plan_id, start_date, end_date, price, created_by) VALUES (:member_id, :plan_id, :start_date, :end_date, :price, :created_by)');
            $membershipInsert->execute([
                'member_id' => $connection->lastInsertId(),
                'plan_id' => $membershipPlan['id'],
                'start_date' => $start->format('Y-m-d'),
                'end_date' => $end->format('Y-m-d'),
                'price' => $membershipPlan['price'],
                'created_by' => $user['id'],
            ]);
            $connection->commit();
        }
    } elseif ($module === 'membership' && $role === 'admin' && $membershipAction !== 'assign') {
        $name = $getText('plan_name');
        $duration = $getText('duration');
        $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($name === '' || strlen($name) > 100 || !in_array($duration, ['Monthly', 'Quarterly', 'Annual'], true) || $price === false || $price <= 0) {
            throw new InvalidArgumentException('Enter a plan name, duration, and price greater than zero.');
        }
        $insert = $connection->prepare('INSERT INTO membership_plans (plan_name, duration, price, created_by) VALUES (:plan_name, :duration, :price, :created_by)');
        $insert->execute(['plan_name' => $name, 'duration' => $duration, 'price' => $price, 'created_by' => $user['id']]);
    } elseif ($module === 'membership') {
        $member = $memberId($connection, $getText('member_id'));
        $planId = filter_var($_POST['plan_id'] ?? null, FILTER_VALIDATE_INT);
        $startDate = $getText('start_date');
        if ($planId === false || $planId < 1 || !$isValidDate($startDate)) {
            throw new InvalidArgumentException('Select a plan and valid start date.');
        }
        $planQuery = $connection->prepare("SELECT id, duration, price FROM membership_plans WHERE id = :id AND status = 'Active'");
        $planQuery->execute(['id' => $planId]);
        $plan = $planQuery->fetch();
        if (!$plan) {
            throw new InvalidArgumentException('The selected plan is not available.');
        }
        $start = new DateTimeImmutable($startDate);
        $end = match ($plan['duration']) {
            'Quarterly' => $start->modify('+3 months'),
            'Annual' => $start->modify('+1 year'),
            default => $start->modify('+1 month'),
        };
        $connection->beginTransaction();
        $expireOld = $connection->prepare("UPDATE member_memberships SET status = 'Expired' WHERE member_id = :member_id AND status = 'Active' AND end_date < :start_date");
        $expireOld->execute(['member_id' => $member, 'start_date' => $start->format('Y-m-d')]);
        $stillActive = $connection->prepare("SELECT end_date FROM member_memberships WHERE member_id = :member_id AND status = 'Active' AND end_date >= :start_date ORDER BY end_date DESC LIMIT 1");
        $stillActive->execute(['member_id' => $member, 'start_date' => $start->format('Y-m-d')]);
        $activeMembership = $stillActive->fetch();
        if ($activeMembership) {
            throw new InvalidArgumentException('This member already has an active membership through ' . (string) $activeMembership['end_date'] . '. Choose a start date after it expires.');
        }
        $insert = $connection->prepare('INSERT INTO member_memberships (member_id, plan_id, start_date, end_date, price, created_by) VALUES (:member_id, :plan_id, :start_date, :end_date, :price, :created_by)');
        $insert->execute(['member_id' => $member, 'plan_id' => $planId, 'start_date' => $start->format('Y-m-d'), 'end_date' => $end->format('Y-m-d'), 'price' => $plan['price'], 'created_by' => $user['id']]);
        $connection->commit();
    } elseif ($module === 'payments') {
        $member = $memberId($connection, $getText('member_id'));
        $date = $getText('payment_date');
        $method = $getText('method');
        $amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_FLOAT);
        $status = $getText('status');
        if (!$isValidDate($date) || !in_array($method, ['Cash', 'GCash', 'Card', 'Bank Transfer'], true) || $amount === false || $amount <= 0 || !in_array($status, ['Paid', 'Pending'], true)) {
            throw new InvalidArgumentException('Enter a valid payment date, method, amount, and status.');
        }
        $insert = $connection->prepare('INSERT INTO payments (member_id, payment_date, method, amount, status, created_by) VALUES (:member_id, :payment_date, :method, :amount, :status, :created_by)');
        $insert->execute(['member_id' => $member, 'payment_date' => $date, 'method' => $method, 'amount' => $amount, 'status' => $status, 'created_by' => $user['id']]);
    } elseif ($module === 'attendance') {
        $member = $memberId($connection, $getText('member_id'));
        $date = $getText('attendance_date');
        $checkIn = $getText('check_in');
        $checkOut = $getText('check_out');
        $status = $getText('status');
        if (!$isValidDate($date) || !preg_match('/^\d{2}:\d{2}$/', $checkIn) || ($checkOut !== '' && !preg_match('/^\d{2}:\d{2}$/', $checkOut)) || !in_array($status, ['Present', 'Absent'], true)) {
            throw new InvalidArgumentException('Enter a valid attendance date, check-in time, and status.');
        }
        $insert = $connection->prepare('INSERT INTO attendance (member_id, attendance_date, check_in, check_out, status, created_by) VALUES (:member_id, :attendance_date, :check_in, :check_out, :status, :created_by)');
        $insert->execute(['member_id' => $member, 'attendance_date' => $date, 'check_in' => $checkIn, 'check_out' => $checkOut !== '' ? $checkOut : null, 'status' => $status, 'created_by' => $user['id']]);
    } elseif ($module === 'workouts') {
        $name = $getText('plan_name');
        $target = $getText('target');
        $duration = $getText('duration');
        if ($name === '' || $target === '' || $duration === '' || strlen($name) > 120 || strlen($target) > 80 || strlen($duration) > 60) {
            throw new InvalidArgumentException('Enter a plan name, target, and duration.');
        }
        $connection->beginTransaction();
        $insert = $connection->prepare('INSERT INTO workout_plans (plan_name, target, duration, created_by) VALUES (:plan_name, :target, :duration, :created_by)');
        $insert->execute(['plan_name' => $name, 'target' => $target, 'duration' => $duration, 'created_by' => $user['id']]);
        $selectedMember = $getText('member_id');
        if ($selectedMember !== '') {
            $member = $memberId($connection, $selectedMember);
            $assign = $connection->prepare('INSERT INTO member_workout_plans (member_id, workout_plan_id) VALUES (:member_id, :workout_plan_id)');
            $assign->execute(['member_id' => $member, 'workout_plan_id' => $connection->lastInsertId()]);
        }
        $connection->commit();
    } elseif ($module === 'my-workouts' && $role === 'member') {
        $name = $getText('plan_name');
        $focus = $getText('target');
        $schedule = $getText('schedule');
        $duration = $getText('duration');
        if ($name === '' || $focus === '' || $schedule === '' || $duration === '' || strlen($name) > 120 || strlen($focus) > 80 || strlen($schedule) > 100 || strlen($duration) > 60) {
            throw new InvalidArgumentException('Enter a plan name, focus, schedule, and duration.');
        }
        $connection->beginTransaction();
        $insert = $connection->prepare('INSERT INTO workout_plans (plan_name, target, schedule, duration, created_by) VALUES (:plan_name, :target, :schedule, :duration, :created_by)');
        $insert->execute([
            'plan_name' => $name,
            'target' => $focus,
            'schedule' => $schedule,
            'duration' => $duration,
            'created_by' => $user['id'],
        ]);
        $assign = $connection->prepare('INSERT INTO member_workout_plans (member_id, workout_plan_id) VALUES (:member_id, :workout_plan_id)');
        $assign->execute(['member_id' => $user['id'], 'workout_plan_id' => $connection->lastInsertId()]);
        $connection->commit();
    } elseif ($module === 'goals') {
        $member = $role === 'member' ? (int) $user['id'] : $memberId($connection, $getText('member_id'));
        $goal = $getText('goal_name');
        $target = $getText('target');
        $targetDate = $getText('target_date');
        if ($goal === '' || $target === '' || strlen($goal) > 160 || strlen($target) > 120 || !$isValidDate($targetDate)) {
            throw new InvalidArgumentException('Enter a goal, target, and valid target date.');
        }
        $insert = $connection->prepare('INSERT INTO fitness_goals (member_id, goal_name, target, target_date) VALUES (:member_id, :goal_name, :target, :target_date)');
        $insert->execute(['member_id' => $member, 'goal_name' => $goal, 'target' => $target, 'target_date' => $targetDate]);
    } elseif ($module === 'progress') {
        $member = $role === 'member' ? (int) $user['id'] : $memberId($connection, $getText('member_id'));
        $date = $getText('recorded_on');
        $weight = filter_var($_POST['weight_kg'] ?? null, FILTER_VALIDATE_FLOAT);
        if (!$isValidDate($date) || $weight === false || $weight < 25 || $weight > 400) {
            throw new InvalidArgumentException('Enter a valid day and weight between 25 and 400 kg.');
        }
        $insert = $connection->prepare('INSERT INTO fitness_progress (member_id, recorded_on, weight_kg) VALUES (:member_id, :recorded_on, :weight_kg)');
        $insert->execute(['member_id' => $member, 'recorded_on' => $date, 'weight_kg' => $weight]);
    } elseif ($module === 'food') {
        $title = $getText('title');
        $category = $getText('category');
        $goal = $getText('goal');
        $description = $getText('description');
        if ($title === '' || $category === '' || $goal === '' || $description === '') {
            throw new InvalidArgumentException('Fill in the recommendation, category, goal, and description.');
        }
        $insert = $connection->prepare('INSERT INTO food_recommendations (title, category, goal, description, created_by) VALUES (:title, :category, :goal, :description, :created_by)');
        $insert->execute(['title' => $title, 'category' => $category, 'goal' => $goal, 'description' => $description, 'created_by' => $user['id']]);
    } elseif ($module === 'shop' && $role === 'staff') {
        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $soldAt = $getText('sold_at');
        $selectedMember = $getText('member_id');
        if ($productId === false || $productId < 1 || $quantity === false || $quantity < 1 || !$isValidDate($soldAt)) {
            throw new InvalidArgumentException('Select a product and enter a valid quantity and sale date.');
        }
        $member = $selectedMember !== '' ? $memberId($connection, $selectedMember) : null;
        $connection->beginTransaction();
        $productQuery = $connection->prepare("SELECT id, price, stock_quantity FROM shop_products WHERE id = :id AND status = 'Active' FOR UPDATE");
        $productQuery->execute(['id' => $productId]);
        $product = $productQuery->fetch();
        if (!$product) {
            throw new InvalidArgumentException('The selected product is not available.');
        }
        if ((int) $product['stock_quantity'] < $quantity) {
            throw new InvalidArgumentException('There is not enough stock for that sale.');
        }
        $sale = $connection->prepare('INSERT INTO shop_sales (product_id, member_id, quantity, unit_price, sold_at, created_by) VALUES (:product_id, :member_id, :quantity, :unit_price, :sold_at, :created_by)');
        $sale->execute([
            'product_id' => $productId,
            'member_id' => $member,
            'quantity' => $quantity,
            'unit_price' => $product['price'],
            'sold_at' => $soldAt,
            'created_by' => $user['id'],
        ]);
        $updateStock = $connection->prepare('UPDATE shop_products SET stock_quantity = stock_quantity - :quantity WHERE id = :id');
        $updateStock->execute(['quantity' => $quantity, 'id' => $productId]);
        $connection->commit();
    } elseif ($module === 'shop' && $role === 'admin') {
        $name = $getText('product_name');
        $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
        $stock = filter_var($_POST['stock_quantity'] ?? null, FILTER_VALIDATE_INT);
        if ($name === '' || strlen($name) > 140 || $price === false || $price <= 0 || $stock === false || $stock < 0) {
            throw new InvalidArgumentException('Enter a product name, price, and stock quantity.');
        }

        $image = $_FILES['product_image'] ?? null;
        if (is_array($image) && (int) ($image['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if ((int) ($image['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                throw new InvalidArgumentException('The product photo could not be uploaded. Choose an image under 5 MB.');
            }
            $temporaryPath = (string) ($image['tmp_name'] ?? '');
            $imageSize = (int) ($image['size'] ?? 0);
            if (!is_uploaded_file($temporaryPath) || $imageSize < 1 || $imageSize > 5 * 1024 * 1024) {
                throw new InvalidArgumentException('Choose a product photo under 5 MB.');
            }

            $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
            $extensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
            ];
            if (!is_string($mimeType) || !isset($extensions[$mimeType])) {
                throw new InvalidArgumentException('Use a JPG, PNG, WEBP, or GIF product photo.');
            }

            $uploadDirectory = __DIR__ . '/assets/uploads/products';
            if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
                throw new RuntimeException('Could not create the product photo folder.');
            }
            $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
            if (!move_uploaded_file($temporaryPath, $uploadDirectory . '/' . $filename)) {
                throw new RuntimeException('Could not store the product photo.');
            }
            $uploadedImagePath = 'assets/uploads/products/' . $filename;
        }

        $insert = $connection->prepare('INSERT INTO shop_products (product_name, price, stock_quantity, image_path) VALUES (:product_name, :price, :stock_quantity, :image_path)');
        $insert->execute(['product_name' => $name, 'price' => $price, 'stock_quantity' => $stock, 'image_path' => $uploadedImagePath]);
    }
    set_flash('success', 'Saved successfully.');
} catch (InvalidArgumentException $exception) {
    if ($uploadedImagePath !== null) {
        $storedImage = __DIR__ . '/' . str_replace('/', DIRECTORY_SEPARATOR, $uploadedImagePath);
        if (is_file($storedImage)) {
            unlink($storedImage);
        }
    }
    if (isset($connection) && $connection instanceof PDO && $connection->inTransaction()) {
        $connection->rollBack();
    }
    set_flash('error', $exception->getMessage());
} catch (Throwable $exception) {
    if ($uploadedImagePath !== null) {
        $storedImage = __DIR__ . '/' . str_replace('/', DIRECTORY_SEPARATOR, $uploadedImagePath);
        if (is_file($storedImage)) {
            unlink($storedImage);
        }
    }
    if (isset($connection) && $connection instanceof PDO && $connection->inTransaction()) {
        $connection->rollBack();
    }
    set_flash('error', 'Could not save this record. Import the latest schema.sql and try again.');
}

redirect('portal.php?view=' . rawurlencode($module));
