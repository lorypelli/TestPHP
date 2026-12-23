<?php

require_once sprintf('%s/src/enums/Type.php', $root);
$type = Type::Login;
include_once sprintf('%s/src/components/AuthForm.php', $root);
