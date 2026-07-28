<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Library Management API is running.',
        'docs' => 'See README.md for API documentation.',
    ]);
});
