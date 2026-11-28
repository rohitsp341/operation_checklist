<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('api')->get('/health', function () {
    return response()->json(['status' => 'ok', 'app' => 'Operations Checklist Multi-Tenant API']);
});
