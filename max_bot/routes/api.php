<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TelegramController;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Telegram Bot Routes
Route::prefix('telegram')->group(function () {
    // Main webhook endpoint (receives updates from Telegram)
    Route::post('/webhook', [TelegramController::class, 'webhook']);
    
    // Helper routes for webhook management
    Route::get('/set-webhook', [TelegramController::class, 'setWebhook']);
    Route::get('/webhook-info', [TelegramController::class, 'getWebhookInfo']);
});

// Test routes
Route::get('/test', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'API is working with ngrok!',
        'timestamp' => now()
    ]);
});

Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        return response()->json([
            'status' => 'success',
            'message' => 'Database connection is working!',
            'database' => config('database.connections.mysql.database'),
            'host' => config('database.connections.mysql.host')
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Database connection failed: ' . $e->getMessage()
        ], 500);
    }
});