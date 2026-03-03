<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json(['message' => 'pong']);
});

// 1. Route /status -> return JSON status
Route::get('/status', function () {
    return response()->json([
        "app" => "Todo API",
        "status" => "running"
    ]);
});

// 2. Route /greet/{name} -> return JSON dengan parameter dinamis
Route::get('/greet/{name}', function ($name) {
    return response()->json([
        "message" => "Hello, " . $name . "!"
    ]);
}); 