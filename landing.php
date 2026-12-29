<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
if (current_user() !== null) {
    redirect('index.php');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="GYMRAT helps you organize your gym routine and track your fitness journey.">
    <title>GYMRAT · Train smarter</title>
    <link rel="stylesheet" href="framework/public/css/bootstrap.min.css">
    <link rel="stylesheet" href="framework/public/css/landing.css">
    <link rel="stylesheet" href="framework/public/css/landing-theme.css">
</head>
<body class="landing-page">
<header class="landing-header">
    <nav class="navbar navbar-expand-lg container py-3" aria-label="Main navigation">
        <a class="navbar-brand landing-brand" href="landing.php" aria-label="GYMRAT home"><img src="assets/gymrat-logo.png" alt="GYMRAT"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav" aria-controls="landingNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="landingNav">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0"><a class="btn landing-login" href="login.php">Log In</a><a class="btn landing-nav-cta" href="register.php">Join GYMRAT</a></div>
        </div>
    </nav>
</header>
<main>
    <section class="landing-hero" id="home"><div class="hero-gradient" aria-hidden="true"></div><div class="container position-relative"><div class="row align-items-center g-4 g-lg-2">
        <div class="col-lg-6 hero-copy"><span class="hero-eyebrow"><span></span> GYMRAT FITNESS SYSTEM</span><h1>Train smarter.<br><span>Get stronger.</span></h1><p class="hero-description">Your membership, workout plans, and fitness progress, organized in one place.</p><div class="d-flex flex-wrap gap-3 hero-actions"><a class="btn hero-button-primary" href="#features">Explore Features</a><a class="btn hero-button-secondary" href="register.php">Create Account <span aria-hidden="true">↗</span></a></div><p class="hero-note">Small steps every day lead to big changes.</p></div>
        <div class="col-lg-6 hero-art-wrap"><img class="hero-art" src="framework/public/gymrat-landing.svg" alt="GYMRAT fitness dashboard illustration"><div class="hero-float-card"><span class="float-check" aria-hidden="true">✓</span><span><strong>Progress, made clear</strong><small>Track one day at a time</small></span></div></div>
    </div></div></section>
    <section class="landing-about section-space" id="about"><div class="container"><div class="row align-items-center g-4"><div class="col-lg-5"><p class="section-kicker">ABOUT GYMRAT</p><h2>One place for your gym journey.</h2></div><div class="col-lg-7"><p class="section-copy">Organize your membership and attendance, track your weight by day, check your BMI, and create workout plans that fit your routine.</p></div></div></div></section>
    <section class="landing-features section-space" id="features"><div class="container"><div class="section-heading text-center"><p class="section-kicker">MADE FOR YOUR ROUTINE</p><h2>Tools to keep you moving.</h2><p>Simple features to help you stay consistent and see your progress.</p></div><div class="row g-3 g-lg-4 mt-2">
        <div class="col-sm-6 col-xl-3"><article class="feature-card h-100"><span class="feature-number">01</span><div class="feature-icon feature-icon-blue" aria-hidden="true">BMI</div><h3>BMI Reader</h3><p>Check your BMI from your height and weight.</p></article></div>
        <div class="col-sm-6 col-xl-3"><article class="feature-card h-100"><span class="feature-number">02</span><div class="feature-icon feature-icon-orange" aria-hidden="true">↗</div><h3>Weight Progress</h3><p>Record your weight by day and follow changes over time.</p></article></div>
        <div class="col-sm-6 col-xl-3"><article class="feature-card h-100"><span class="feature-number">03</span><div class="feature-icon feature-icon-green" aria-hidden="true">✓</div><h3>Workout Plans</h3><p>Keep a personal routine with focus, schedule, and duration.</p></article></div>
        <div class="col-sm-6 col-xl-3"><article class="feature-card h-100"><span class="feature-number">04</span><div class="feature-icon feature-icon-blue" aria-hidden="true">GYM</div><h3>Gym Management</h3><p>Keep memberships, attendance, and gym records together.</p></article></div>
    </div></div></section>
    <section class="landing-cta"><div class="container d-flex flex-wrap align-items-center justify-content-between gap-4"><div><p class="section-kicker">READY WHEN YOU ARE</p><h2>Make your next step count.</h2></div><a class="btn landing-cta-button" href="register.php">Join GYMRAT <span aria-hidden="true">↗</span></a></div></section>
</main>
<footer class="landing-footer"><div class="container d-flex flex-wrap align-items-center justify-content-between gap-3"><a href="landing.php" aria-label="GYMRAT home"><img src="assets/gymrat-logo.png" alt="GYMRAT"></a><span>© <?= date('Y') ?> GYMRAT · Small steps every day.</span><a href="login.php">Member Log In</a></div></footer>
<script src="framework/public/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
