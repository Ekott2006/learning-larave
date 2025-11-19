<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\IntegrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get("/", function () {
    return response()->json(["message" => "Hello World!"]);
});

Route::prefix("auth")->group(function () {
    Route::post("/register", [AuthController::class, "register"]);
    Route::post("/login", [AuthController::class, "login"]);
    Route::middleware('auth:sanctum')->delete("/logout", [AuthController::class, "logout"]);
});

Route::middleware("auth:sanctum")->group(function () {
    Route::prefix("integrations")->group(function () {
        Route::get("/", [IntegrationController::class, "get"]);
    });
});
