<?php

/**
 * Laravel index.php for Shared Hosting (Hostinger)
 * 
 * Use this file if Laravel is in a subdirectory or parent directory
 * 
 * INSTRUCTIONS:
 * 1. If Laravel is in parent directory (../laravel-crm/):
 *    - Use paths with '../laravel-crm/'
 * 
 * 2. If Laravel is in same directory (laravel-crm/):
 *    - Use paths with 'laravel-crm/'
 * 
 * 3. Copy this file to public_html/index.php
 * 4. Update paths according to your structure
 */

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
*/

// OPTION 1: If Laravel is in parent directory (recommended)
$laravelPath = __DIR__.'/../laravel-crm';

// OPTION 2: If Laravel is in same directory, uncomment below and comment above
// $laravelPath = __DIR__.'/laravel-crm';

if (file_exists($maintenance = $laravelPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/

require $laravelPath.'/vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/

$app = require_once $laravelPath.'/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);

