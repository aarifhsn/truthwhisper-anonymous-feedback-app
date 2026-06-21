<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

(new User())->logout();
redirect('index.php');
