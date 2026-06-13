<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| OrthoFlow public API (patient portal UI)
| Include from routes/api.php inside the v1 group:
|   require __DIR__ . '/orthoflow_routes.php';
|--------------------------------------------------------------------------
*/

Route::get('orthoflow/bootstrap', [\App\Http\Controllers\API\OrthoFlowController::class, 'bootstrap']);
Route::get('orthoflow/clinical', [\App\Http\Controllers\API\OrthoFlowClinicalController::class, 'overview']);
