<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
if (current_user() !== null) {
    redirect('index.php');
}
$flashMessage = take_flash();
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#111512"><title>Create account · GYMRAT</title><link rel="stylesheet" href="assets/vendor/bootstrap.min.css"><link rel="stylesheet" href="assets/css/app.css"></head>
<body class="auth-body">
<main class="auth-layout">
    <section class="auth-brand-side"><a class="brand brand-light" href="login.php" aria-label="GYMRAT home"><img class="brand-logo-img" src="assets/gymrat-logo.png" alt="GYMRAT"></a><div class="auth-hero"><span class="eyebrow"><span class="eyebrow-dot"></span> YOUR FITNESS COMMUNITY</span><h1>A smarter way<br>to manage <em>your gym.</em></h1><p>Join your gym community and keep your fitness journey organized in one place.</p></div><div class="auth-orbit" aria-hidden="true"><span class="orbit-word">MOVE · GROW · REPEAT · </span><span class="orbit-core">G<span>.</span></span><span class="orbit-dot orbit-dot-one"></span><span class="orbit-dot orbit-dot-two"></span></div><span class="auth-side-foot">GYMRAT · FITNESS MANAGEMENT</span></section>
    <section class="auth-form-side"><div class="auth-form-wrap"><div class="auth-mobile-brand"><a class="brand" href="login.php" aria-label="GYMRAT home"><img class="brand-logo-img" src="assets/gymrat-logo.png" alt="GYMRAT"></a></div><div class="auth-heading"><span class="eyebrow">LET'S GET STARTED</span><h2>Create your account.</h2><p>Your progress, all in one place.</p></div>
        <?php if ($flashMessage !== null): ?><div class="flash flash-<?= escape($flashMessage['type']) ?>" role="alert"><?= escape($flashMessage['message']) ?></div><?php endif; ?>
        <form class="auth-form" action="auth/password-register.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= escape(csrf_token()) ?>">
            <label class="field-label" for="name">FULL NAME<div class="input-wrap"><input class="form-control" id="name" name="name" type="text" autocomplete="name" maxlength="100" placeholder="Your name" required></div></label>
            <label class="field-label" for="email">EMAIL ADDRESS<div class="input-wrap"><input class="form-control" id="email" name="email" type="email" autocomplete="email" maxlength="190" placeholder="you@example.com" required></div></label>
            <div class="field-label"><label for="password">PASSWORD</label><div class="input-wrap"><input class="form-control" id="password" name="password" type="password" autocomplete="new-password" minlength="8" placeholder="At least 8 characters" required><button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Show password" title="Show password" aria-pressed="false"><svg class="eye-on" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path d="m3 3 18 18"/></svg></button></div></div>
            <button class="button button-primary button-full" type="submit">Create account <span aria-hidden="true">→</span></button>
        </form>
        <div class="auth-divider"><span></span><small>OR CONTINUE WITH</small><span></span></div><a class="button button-facebook button-full" href="auth/facebook.php"><span class="facebook-mark" aria-hidden="true">f</span> Continue with Facebook</a><p class="auth-switch">Already have an account? <a href="login.php">Sign in</a></p><p class="auth-legal">Your account is stored in your local GYMRAT database.</p>
    </div></section>
</main>
<script src="assets/js/auth.js" defer></script></body></html>
