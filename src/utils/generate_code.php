<?php

function generate_code(): string
{
    $code = random_int(100000, 999999);
    return strval($code);
}
