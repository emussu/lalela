<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| ? Force custom temp directory (fix tempnam error)
|--------------------------------------------------------------------------
*/
$customTmp = __DIR__ . '/../storage/tmp';

if (!file_exists($customTmp)) {
    mkdir($customTmp, 0775, true);
}

// Force PHP to use this temp directory
putenv('TMPDIR=' . $customTmp);
ini_set('upload_tmp_dir', $customTmp);
ini_set('sys_temp_dir', $customTmp);

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);