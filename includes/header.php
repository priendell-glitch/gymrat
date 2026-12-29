<?php
$user = current_user();
$pageTitle = $pageTitle ?? 'Dashboard';
$activePage = $activePage ?? 'dashboard';
$flashMessage = take_flash();
$userName = $user['name'] ?? 'Member';
$role = in_array($user['role'] ?? 'member', ['admin', 'staff', 'member'], true) ? $user['role'] : 'member';
$roleMenus = [
    'admin' => [
        ['dashboard', 'Dashboard', 'index.php'],
        ['members', 'Members', 'portal.php?view=members'],
        ['membership', 'Membership', 'portal.php?view=membership'],
        ['payments', 'Payments', 'portal.php?view=payments'],
        ['attendance', 'Attendance', 'portal.php?view=attendance'],
        ['workouts', 'Workout Plans', 'portal.php?view=workouts'],
        ['goals', 'Fitness Goals', 'portal.php?view=goals'],
        ['progress', 'Fitness Progress', 'portal.php?view=progress'],
        ['food', 'Food Recommendations', 'portal.php?view=food'],
        ['shop', 'Shop', 'portal.php?view=shop'],
        ['reports', 'Reports', 'portal.php?view=reports'],
        ['staff', 'Staff Management', 'portal.php?view=staff'],
    ],
    'staff' => [
        ['dashboard', 'Dashboard', 'index.php'],
        ['members', 'Members', 'portal.php?view=members'],
        ['membership', 'Membership', 'portal.php?view=membership'],
        ['payments', 'Payments', 'portal.php?view=payments'],
        ['attendance', 'Attendance', 'portal.php?view=attendance'],
        ['workouts', 'Workout Plans', 'portal.php?view=workouts'],
        ['shop', 'Shop', 'portal.php?view=shop'],
    ],
    'member' => [
        ['dashboard', 'Dashboard', 'index.php'],
        ['profile', 'My Profile', 'portal.php?view=profile'],
        ['my-membership', 'My Membership', 'portal.php?view=my-membership'],
        ['my-payments', 'My Payments', 'portal.php?view=my-payments'],
        ['my-attendance', 'My Attendance', 'portal.php?view=my-attendance'],
        ['my-workouts', 'My Workout Plans', 'portal.php?view=my-workouts'],
        ['goals', 'Fitness Goals', 'portal.php?view=goals'],
        ['progress', 'Fitness Progress', 'portal.php?view=progress'],
        ['food', 'Food Recommendations', 'portal.php?view=food'],
        ['shop', 'Shop', 'portal.php?view=shop'],
    ],
];
$navItems = $roleMenus[$role];
$roleLabel = ucfirst($role) . ' User';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111512">
    <title><?= escape($pageTitle) ?> · GYMRAT</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="app-body">
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="index.php" aria-label="GYMRAT home">
            <img class="brand-logo-img" src="assets/gymrat-logo.png" alt="GYMRAT">
        </a>
        <div class="sidebar-label"><?= escape(strtoupper($role)) ?> MENU</div>
        <nav class="main-nav" aria-label="Main navigation">
            <?php foreach ($navItems as [$key, $label, $href]): ?>
                <a class="nav-link <?= $activePage === $key ? 'is-active' : '' ?>" href="<?= escape($href) ?>" <?= $activePage === $key ? 'aria-current="page"' : '' ?>><?= escape($label) ?></a>
            <?php endforeach; ?>
            <a class="nav-link <?= $activePage === 'bmi' ? 'is-active' : '' ?>" href="index.php#bmi-reader">BMI Reader</a>
        </nav>
        <div class="sidebar-spacer"></div>
        <div class="sidebar-footer">
            <form action="logout.php" method="post" class="logout-form">
                <input type="hidden" name="csrf_token" value="<?= escape(csrf_token()) ?>">
                <button class="sidebar-logout" type="submit">Log Out</button>
            </form>
            <span>GYMRAT SYSTEM</span>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-controls="sidebar" aria-expanded="false">☰</button>
            <div class="topbar-right"><span class="account-role"><?= escape($roleLabel) ?></span><span class="account-status-dot" aria-label="Signed in"></span></div>
        </header>
        <?php if ($flashMessage !== null): ?>
            <div class="flash flash-<?= escape($flashMessage['type']) ?>" role="status"><?= escape($flashMessage['message']) ?></div>
        <?php endif; ?>
