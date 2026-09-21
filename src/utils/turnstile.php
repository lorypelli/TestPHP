<?php
function turnstile(string $action): void
{
    $c = new GuzzleHttp\Client();
    try {
        $key = $_ENV['PRIVATEKEY'];
        $cf_res = $_POST['cf-turnstile-response'] ?? '';
        if (!$key || !$cf_res) {
            throw new Exception('cf_error');
        }
        $res = $c->post(
            'https://challenges.cloudflare.com/turnstile/v0/siteverify',
            [
                'form_params' => [
                    'secret' => $key,
                    'response' => $cf_res,
                ],
            ],
        );
        $body = json_decode($res->getBody()->getContents());
        if ($body && !$body->success) {
            throw new Exception('cf_error');
        }
    } catch (Exception) {
        $_SESSION['error'] = 'cf_error';
        redirect(sprintf('/%s', $action));
        exit(1);
    }
}
