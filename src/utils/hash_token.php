<?php

function hash_token(string $code): string
{
    return hash_hmac('sha256', $code, $_ENV['OTPSECRET']);
}
