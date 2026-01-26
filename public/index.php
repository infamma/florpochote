<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Asegúrate que apunte correctamente al autoload fuera de public_html
require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

// ELIMINADO EL bind('path.public') AQUÍ, YA ESTÁ EN APPSERVICEPROVIDER

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
);

$response->send();

$kernel->terminate($request, $response);