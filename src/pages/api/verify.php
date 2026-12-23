<?php

require_once sprintf('%s/src/utils/hash_token.php', $root);
$type = $_SESSION['type'] ?? 'register';
$email = $type == 'change_confirm' ? $_SESSION['old_email'] ?? '' : $_SESSION['email'] ?? '';
$is_email = filter_var($email, FILTER_VALIDATE_EMAIL);
if (!$is_email) {
    $_SESSION['error'] = 'invalid_email';
    redirect('/verify', 307);
    exit(1);
} elseif (!$users->check_email($email)) {
    $_SESSION['error'] = 'not_found';
    redirect('/verify', 307);
    exit(1);
}
$code = $_POST['digit'] ?? [];
$user_code_hash = hash_token(implode('', $code));
$server_code_hash = $_SESSION['token'] ?? '';
if (!hash_equals($server_code_hash, $user_code_hash)) {
    $_SESSION['error'] = 'wrong_code';
    redirect('/verify', 307);
    exit(1);
}
$_SESSION['verified'] = [$type, $_SESSION['email']];
match ($type) {
    'register' => (function () use ($users, $email): void {
        $now = new DateTimeImmutable();
        $created_at = $users->get_created_at($email);
        if (($now->getTimestamp() - $created_at->getTimestamp()) < (15 * 60)) {
            $users->verify($email);
        } else {
            $_SESSION['error'] = 'expired';
            $users->delete($email);
            redirect('/register');
            exit(1);
        }
        session_destroy();
        redirect('/login');
    })(),
    'reset' => redirect('/new/password', 307),
    'change' => redirect('/new/email', 307),
    'change_confirm' => redirect('/api/new/email?confirm', 307),
    'delete_confirm' => redirect('/api/delete?confirm', 307),
};
