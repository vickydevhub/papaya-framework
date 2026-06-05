<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

require __DIR__ . '/../core/helpers.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->run();