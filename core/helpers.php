<?php

use Core\View\View;

function view(
    string $name
): string {
    return View::render($name);
}

function config(
    string $key,
    mixed $default = null
): mixed {

    return \Core\Config\Config::get(
        $key,
        $default
    );
}

function env(
    string $key,
    mixed $default = null
): mixed {

    return \Core\Environment\Environment::get(
        $key,
        $default
    );
}