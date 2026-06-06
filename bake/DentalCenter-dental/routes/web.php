<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', [\App\Http\Controllers\Admin\AuthControllers::class, 'getLogin'])->name('admin.login');
Route::get('website', [\App\Http\Controllers\WebsiteController::class, 'website']);
Route::post('deployment/Ahmed123', function () {
//    Artisan::call('migrate:fresh --seed --force');
    $output = [];
    Artisan::call('app:refresh', $output);
    Artisan::call('migrate --force');

    Log::info('Git pull:' . json_encode($output));
    $data = ['messages' => 'done'];
    return response()->json($data);
});

Route::get('fix', function () {
    $path = public_path("storage");

    if (\File::exists($path)) {
        \File::deleteDirectory($path);
    }
    \Illuminate\Support\Facades\Artisan::call('storage:link');

    return redirect()->to(\route('admin.login'));
});

Route::get('pullAllDemo', function () {
    $res = pullAllDemo();
    return $res;
});

Route::post('deploy/Ahmed123', function () {
    /**
     * GIT DEPLOYMENT SCRIPT
     *
     * Used for automatically deploying websites via GitHub
     *
     */

    // array of commands
    $commands = array(
//        'echo $PWD',
//        'whoami',
        'git reset --hard',
        'git pull origin main',
//        'git pull --no-ff',
        'git pull  origin main --no-ff',
//        'git status',
//        'git submodule sync',
//        'git submodule update',
//        'git submodule status',
    );

    // exec commands
    $output = [];
    foreach ($commands AS $command) {
        $tmp = shell_exec($command);

        $output[$command] = htmlentities(trim($tmp));
    }

    $data = ['output' => $output, 'messages' => 'done'];
    return response()->json($data);
});




