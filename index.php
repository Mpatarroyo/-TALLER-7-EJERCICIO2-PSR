<?php

use Controllers\BusController;
use Views\VistaBus;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\", "/", $class) . '.php';
    $path = __DIR__ . '/src/' . $path;
    require $path;
});

$vista = new VistaBus();
$controller = new BusController($vista);
$controller->demostrar();
