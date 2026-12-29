<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';

$expectedState = $_SESSION['facebook_oauth_state'] ?? '';
unset($_SESSION['facebook_oauth_state']);
$returnedState = $_GET['state'] ?? '';
if (!is_string($expectedState) || $expectedState === '' || !is_string($returnedState) || !hash_equals($expectedState, $returnedState)) {
    set_flash('error', 'Facebook sign-in could not be verified. Please try again.');
    redirect('login.php');
}
if (!empty($_GET['error'])) {
    set_flash('error', 'Facebook sign-in was cancelled.');
    redirect('login.php');
}
$code = $_GET['code'] ?? '';
if (!is_string($code) || $code === '') {
    set_flash('error', 'Facebook did not return a sign-in code. Please try again.');
    redirect('login.php');
}

$facebook = config_value('facebook');
$version = preg_replace('/[^a-zA-Z0-9.]/', '', (string) $facebook['graph_version']);
$callbackUrl = app_url('auth/facebook-callback.php');

function facebook_get(string $url): array
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP cURL extension is required for Facebook sign-in.');
    }
    $handle = curl_init($url);
    curl_setopt_array($handle, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
    ]);
    $responseBody = curl_exec($handle);
    $statusCode = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
    $curlError = curl_error($handle);
    curl_close($handle);
    if (!is_string($responseBody) || $statusCode < 200 || $statusCode >= 300) {
        throw new RuntimeException($curlError !== '' ? $curlError : 'Facebook returned an unsuccessful response.');
    }
    $response = json_decode($responseBody, true);
    if (!is_array($response)) {
        throw new RuntimeException('Facebook returned an unreadable response.');
    }
    return $response;
}

try {
    $tokenResponse = facebook_get('https://graph.facebook.com/' . $version . '/oauth/access_token?' . http_build_query([
        'client_id' => $facebook['app_id'],
        'client_secret' => $facebook['app_secret'],
        'redirect_uri' => $callbackUrl,
        'code' => $code,
    ]));
    $accessToken = $tokenResponse['access_token'] ?? '';
    if (!is_string($accessToken) || $accessToken === '') {
        throw new RuntimeException('Facebook did not return an access token.');
    }
    $profile = facebook_get('https://graph.facebook.com/' . $version . '/me?' . http_build_query([
        'fields' => 'id,name,email',
        'access_token' => $accessToken,
    ]));
    if (empty($profile['id']) || empty($profile['name'])) {
        throw new RuntimeException('Facebook did not return the profile details required to sign in.');
    }

    $connection = db();
    $profileEmail = isset($profile['email']) && filter_var($profile['email'], FILTER_VALIDATE_EMAIL) ? strtolower((string) $profile['email']) : null;
    $existing = $connection->prepare('SELECT id, name, email, role FROM users WHERE facebook_id = :facebook_id LIMIT 1');
    $existing->execute(['facebook_id' => (string) $profile['id']]);
    $user = $existing->fetch();

    if (!$user && $profileEmail !== null) {
        $byEmail = $connection->prepare('SELECT id, name, email, role, facebook_id FROM users WHERE email = :email ORDER BY id LIMIT 1');
        $byEmail->execute(['email' => $profileEmail]);
        $user = $byEmail->fetch();
        if ($user) {
            if (!empty($user['facebook_id'])) {
                throw new RuntimeException('This email is already linked to a different Facebook account.');
            }
            $link = $connection->prepare('UPDATE users SET facebook_id = :facebook_id WHERE id = :id');
            $link->execute(['facebook_id' => (string) $profile['id'], 'id' => $user['id']]);
        }
    }

    if ($user) {
        $update = $connection->prepare('UPDATE users SET name = :name, email = :email WHERE id = :id');
        $update->execute(['name' => (string) $profile['name'], 'email' => $profileEmail, 'id' => $user['id']]);
        $user['name'] = (string) $profile['name'];
        $user['email'] = $profileEmail;
    } else {
        $insert = $connection->prepare('INSERT INTO users (facebook_id, name, email, auth_provider, role) VALUES (:facebook_id, :name, :email, \'facebook\', \'member\')');
        $insert->execute([
            'facebook_id' => (string) $profile['id'],
            'name' => (string) $profile['name'],
            'email' => $profileEmail,
        ]);
        $user = ['id' => (int) $connection->lastInsertId(), 'name' => (string) $profile['name'], 'email' => $profileEmail, 'role' => 'member'];
    }
    sign_in_user($user);
} catch (Throwable $exception) {
    set_flash('error', 'Facebook sign-in could not finish. Check the Meta app setup, callback URL, and database connection.');
    redirect('login.php');
}

redirect('index.php');
