<?php

use App\Http\Controllers\API\ApiRigController;
use App\Http\Controllers\RigController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('/rig-position', [RigController::class, 'savePosition']);
Route::get('/rig-position', [ApiRigController::class, 'getLastPosition']);
Route::get('/rig-detail/{id}', [ApiRigController::class, 'getDetail']);


Route::prefix('well')->group(function () {
    Route::get('/', [ApiRigController::class, 'getListSumur']);
    Route::get('list-field', [ApiRigController::class, 'getListField']);
    Route::get('list-struktur', [ApiRigController::class, 'getListStruktur']);
});