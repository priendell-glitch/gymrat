<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
if (current_user() !== null) {
    redirect('index.php');
}
$flashMessage = take_flash();
$registeredEmail = (string) ($_SESSION['registered_email'] ?? '');
unset($_SESSION['registered_email']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111827">
    <title>Log in · GYMRAT</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="auth-body login-page">
<main class="auth-layout login-layout">
    <section class="auth-brand-side login-brand-side" aria-label="About GYMRAT">
        <a class="brand brand-light login-wordmark" href="landing.php" aria-label="GYMRAT home"><img class="brand-logo-img" src="assets/gymrat-logo.png" alt="GYMRAT"></a>
        <p class="login-brand-copy">A smarter way to organize<br>gym operations.</p>
        <p class="login-brand-foot">Small steps everyday lead to big changes</p>
    </section>
    <section class="auth-form-side login-form-side">
        <div class="auth-form-wrap login-form-wrap">
            <header class="login-heading">
                <a class="login-home-link" href="landing.php">← Back to Home</a>
                <h1>Welcome back</h1>
                <p>Sign in to continue to your account.</p>
            </header>
            <?php if ($flashMessage !== null): ?>
                <div class="flash flash-<?= escape($flashMessage['type']) ?>" role="alert"><?= escape($flashMessage['message']) ?></div>
            <?php endif; ?>
            <form class="auth-form login-form" action="auth/password-login.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= escape(csrf_token()) ?>">
                <label class="field-label" for="email">Email Address
                    <div class="input-wrap"><input class="form-control" id="email" name="email" type="email" autocomplete="email" value="<?= escape($registeredEmail) ?>" placeholder="Enter email address" required></div>
                </label>
                <div class="field-label"><label for="password">Password</label>
                    <div class="input-wrap"><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required><button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Show password" title="Show password" aria-pressed="false"><svg class="eye-on" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path d="m3 3 18 18"/></svg></button></div>
                </div>
                <div class="forgot-row"><button class="forgot-trigger" type="button" id="forgot-trigger" aria-expanded="false" aria-controls="forgot-note">Forgot password?</button></div>
                <p class="forgot-note" id="forgot-note" hidden>Contact your gym administrator to reset your password.</p>
                <p class="account-type-note">Your account type is detected from your registered email.</p>
                <button class="button button-primary button-full login-submit" type="submit">Log In</button>
            </form>
            <a class="button button-facebook button-full login-facebook" href="auth/facebook.php"><span class="facebook-mark" aria-hidden="true">f</span> Continue with Facebook</a>
            <p class="auth-switch login-switch">Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </section>
</main>
<script src="assets/js/auth.js" defer></script>
</body>
</html>
