<?php

require_once sprintf('%s/src/utils/send_email.php', $root);
$messages = require_once sprintf('%s/src/enums/AppError.php', $root);
$is_post = isset($_POST['id']);
$error = $_SESSION['error'] ?? '';
$type = $_SESSION['type'] ?? 'register';
$email = $_POST['email'] ?? $_SESSION['email'] ?? '';
$is_email = filter_var($email, FILTER_VALIDATE_EMAIL);
if (!$is_email || !$users->check_email($email)) {
    redirect('/');
    exit(1);
} elseif ($type == 'register' && $users->get_verified_at($email)) {
    redirect('/login');
    exit(0);
}
if (!$is_post) {
    $code = $_SESSION['code'] ?? '';
    if ($type == 'register') {
        send_email($email, $code, 'register');
    }
} else {
    $id = $_POST['id'];
    if (!hash_equals($users->get_id($email), $id)) {
        redirect('/');
        exit(1);
    }
    $code = $_POST['code'] ?? '';
    $_SESSION['email'] = $email;
    $_SESSION['code'] = $code;
}
?>
<?php if ($is_post): ?>
    <script>history.pushState(null, '', '/verify');</script>
<?php endif; ?>
<form method="POST" class="flex h-screen flex-col items-center justify-center gap-y-1" action="/api/verify">
    <?php if (isset($messages[$error])): ?>
        <?php include_once sprintf('%s/src/components/Error.php', $root); ?>
    <?php endif; ?>
    <span data-sent class="text-xl font-bold">A verification code has been sent to <?= htmlspecialchars(
        $email,
    ) ?>!</span>
    <?php if (!$is_valid_email): ?>
        <style>
            [data-sent] {
                text-decoration: line-through;
            }
        </style>
        <span class="font-bold">The verification code is: <?= htmlspecialchars($code) ?></span>
    <?php endif; ?>
    <div class="flex gap-x-1">
        <?php foreach (range(0, 5) as $i): ?>
            <input name="digit[]" autocomplete="off" type="number" min="0" max="9" <?= $i == 0
                ? 'autofocus'
                : '' ?> required
                <?= $is_post ? sprintf('value="%s"', $code[$i]) : '' ?>
                class="w-12 rounded-md border-2 p-1 text-center disabled:cursor-not-allowed disabled:bg-gray-200" />
        <?php endforeach; ?>
    </div>
    <button type="submit" class="cursor-pointer rounded-md border-2 p-1">Verify!</button>
    <script src="/input.min.js" defer></script>
</form>
