<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});


Route::get('/chat', function () {
    return view('chat');
});

Route::post('/chat', function (Request $request) {
    // temporary response
    return response()->json([
        'reply' => 'Hello! AI integration coming soon'
    ]);
});

Route::post('/chat', [ChatController::class, 'chat']);

