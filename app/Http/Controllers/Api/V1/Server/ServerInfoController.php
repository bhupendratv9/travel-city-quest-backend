<?php

namespace App\Http\Controllers\Api\V1\Server;

use App\Http\Controllers\Controller;

class ServerInfoController extends Controller
{
    // public function index()
    // {
    //     ob_start();
    //     phpinfo();
    //     $phpinfo = ob_get_clean();

    //     return response($phpinfo)
    //         ->header('Content-Type', 'text/html');
    // }

     public function index()
    {
        return response()->json([
            'php_version'      => PHP_VERSION,
            'laravel_version'  => app()->version(),
            'server_software'  => $_SERVER['SERVER_SOFTWARE'] ?? null,
            'server_ip'        => request()->server('SERVER_ADDR'),
            'hostname'         => gethostname(),
            'os'               => php_uname(),
            'memory_limit'     => ini_get('memory_limit'),
            'max_execution'    => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size'    => ini_get('post_max_size'),
            'timezone'         => config('app.timezone'),
            'disk_free_space'  => round(disk_free_space('/') / 1024 / 1024 / 1024, 2) . ' GB',
            'disk_total_space' => round(disk_total_space('/') / 1024 / 1024 / 1024, 2) . ' GB',
        ]);
    }
}
