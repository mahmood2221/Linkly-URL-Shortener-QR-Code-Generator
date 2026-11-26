<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LinkApiController;
use App\Http\Controllers\Api\LinkController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/shorten', [LinkApiController::class, 'store'])
    ->middleware('throttle:shorten-links')
    ->name('api.links.store');

Route::get('/links/{code}/qr', [LinkApiController::class, 'qr'])
    ->name('api.links.qr');
