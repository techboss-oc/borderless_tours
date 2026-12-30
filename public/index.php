<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Normalize SCRIPT_NAME and PHP_SELF when root .htaccess rewrites into public/index.php
// so main domain, subdomain, and domain-directory (/subfolder) deployments all resolve paths accurately.
if (isset($_SERVER['SCRIPT_NAME'], $_SERVER['REQUEST_URI'])) {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    if (str_ends_with($scriptName, '/public/index.php')) {
        $scriptDir = rtrim(dirname($scriptName), '/'); // e.g. /public or /subdir/public
        $parentDir = rtrim(str_replace('\\', '/', dirname($scriptDir)), '/');
        if ($parentDir === '/' || $parentDir === '.') {
            $parentDir = '';
        }
        $reqUri = $_SERVER['REQUEST_URI'];
        if (! str_starts_with($reqUri, $scriptDir.'/') && $reqUri !== $scriptDir) {
            $_SERVER['SCRIPT_NAME'] = $parentDir.'/index.php';
            $_SERVER['PHP_SELF'] = $parentDir.'/index.php';
        }
    }
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
