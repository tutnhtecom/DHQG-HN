<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class MigrationController extends Controller
{
    public function __construct(Request $request)
    {
        $token = $request->get('token', '');
        $appMigrationToken = env('MIGRATION_TOKEN', env('APP_KEY', ''));

        if ($token !== $appMigrationToken) {
            abort($this->error('403 Forbidden', 403));
        }
    }

    public function runMigrate(): JsonResponse
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
        } catch (\Exception $e) {
            echo '<pre>';
            print_r($e->getMessage());
        }
        return $this->success();
    }

    public function dumpAutoload(): JsonResponse
    {
        try {
            exec('composer dump-autoload');
        } catch (\Exception $e) {
            echo '<pre>';
            print_r($e->getMessage());
        }
        return $this->success();
    }
}
