<?php
use Core\Application\Application;
use Core\Config\Config;
use Core\Environment\Environment;

Environment::load();

Config::load();

require_once __DIR__ . '/../routes/web.php';

return new Application();