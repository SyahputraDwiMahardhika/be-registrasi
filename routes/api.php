<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
  return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {
  return response()->json(['message' => 'API has Run!!', 'version' => '1.0']);
});

Route::post('register', [AuthController::class, 'registration']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

  // Route::get('/user', function (Request $request) {
  //   return $request->user();
  // });

  Route::apiResource('users', UserController::class);

  // Route::post('logout', function (Request $request) {
  //   $request->user()->currentAccessToken()->delete();

  //   return response()->json([
  //     'status' => true,
  //     'message' => 'Logout success'
  //   ]);
  // });

});
