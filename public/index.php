<?php

/**
 * ⚠️ CRITICAL: Force PHP timezone to Asia/Makassar (WITA)
 * This MUST be set BEFORE any Laravel code runs to ensure
 * all date() and time() functions use the correct timezone
 */
date_default_timezone_set('Asia/Makassar');

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
