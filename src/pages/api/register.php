<?php

require_once sprintf('%s//src/utils/generate_code.php', $root);
require_once sprintf('%s/src/utils/hash_token.php', $root);
require_once sprintf('%s/src/utils/send_email.php', $root);
require_once sprintf('%s/src/utils/turnstile.php', $root);
turnstile('register');
$email = $_POST['email'] ?? '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'invalid_email';
    redirect('/register');
    exit(1);
}
$password = $_POST['password'] ?? '';
$repeat_password = $_POST['repeat_password'] ?? '';
if ($password != $repeat_password) {
    $_SESSION['error'] = 'passwords_not_match';
    redirect('/register');
    exit(1);
}
if (strlen($password) > 72) {
    $_SESSION['error'] = 'password_too_long';
    redirect('/register');
    exit(1);
}
$hash = password_hash($password, PASSWORD_BCRYPT);
$username = $_POST['username'] ?? '';
if (strlen($username) > Constants::MAX_NAME_LENGTH) {
    $_SESSION['error'] = 'username_too_long';
    redirect('/register');
    exit(1);
}
$code = generate_code();
$_SESSION['email'] = $email;
if (!$is_valid_email) {
    $_SESSION['code'] = $code;
}
$_SESSION['type'] = 'register';
if ($users->check_email($email)) {
    $_SESSION['token'] = hash_token(bin2hex(random_bytes(32)));
    redirect('/verify', 307);
    exit(0);
}
$users->new($email, $hash, $username);
$token = hash_token($code);
$users->set_verification_token($email, $token);
$_SESSION['token'] = $token;
send_email($email, $code, 'register');
redirect('/verify', 307);
