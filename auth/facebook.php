<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';

$facebook = config_value('facebook');
if (empty($facebook['app_id']) || empty($facebook['app_secret'])) {
    set_flash('error', 'Facebook login needs a Meta App ID and App Secret in the local configuration.');
    redirect('login.php');
}

$state = bin2hex(random_bytes(32));
$_SESSION['facebook_oauth_state'] = $state;
$callbackUrl = app_url('auth/facebook-callback.php');
$version = preg_replace('/[^a-zA-Z0-9.]/', '', (string) $facebook['graph_version']);
$loginUrl = 'https://www.facebook.com/' . $version . '/dialog/oauth?' . http_build_query([
    'client_id' => $facebook['app_id'],
    'redirect_uri' => $callbackUrl,
    'state' => $state,
    'response_type' => 'code',
    'scope' => 'public_profile,email',
]);

header('Location: ' . $loginUrl);
exit;
