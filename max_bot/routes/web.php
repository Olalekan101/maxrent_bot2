<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\AdminController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


// Agent Authentication Routes
Route::prefix('agent')->name('agent.')->group(function () {
    // Guest routes (not authenticated)
    Route::middleware('guest:agent')->group(function () {
        Route::get('/signup', [AgentController::class, 'showSignup'])->name('signup');
        Route::post('/signup', [AgentController::class, 'signup']);
        Route::get('/login', [AgentController::class, 'showLogin'])->name('login');
        Route::post('/login', [AgentController::class, 'login']);
    });

    // Authenticated routes
    Route::middleware('auth:agent')->group(function () {
        Route::get('/dashboard', [AgentController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AgentController::class, 'logout'])->name('logout');
        
        // House management routes
        Route::resource('houses', HouseController::class);

        Route::post('/houses/{house}/toggle-availability', [HouseController::class, 'toggleAvailability'])->name('houses.toggle-availability');

        
        // AJAX routes for location data
        Route::get('/api/lgas/{state}', [HouseController::class, 'getLgas'])->name('api.lgas');
        Route::get('/api/areas/{state}/{lga}', [HouseController::class, 'getAreas'])->name('api.areas');
    });
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes (not authenticated)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminController::class, 'login']);
    });

    // Authenticated routes
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        
        // House management routes
        Route::get('/houses', [AdminController::class, 'houses'])->name('houses.index');
        Route::get('/houses/{house}', [AdminController::class, 'showHouse'])->name('houses.show');
        Route::post('/houses/{house}/approve', [AdminController::class, 'approveHouse'])->name('houses.approve');
        Route::post('/houses/{house}/reject', [AdminController::class, 'rejectHouse'])->name('houses.reject');
        
        // Agent management routes
        Route::get('/agents', [AdminController::class, 'agents'])->name('agents.index');
        Route::get('/agents/{agent}', [AdminController::class, 'showAgent'])->name('agents.show');
        
        // Location statistics
        Route::get('/locations', [AdminController::class, 'locations'])->name('locations');
    });
});


// Add this to your routes/web.php file
Route::get('/debug-images/{id}', function ($id) {
    $property = \App\Data\Properties::getProperty($id);
    
    if (!$property) {
        return "Property not found";
    }
    
    echo "<h2>Property ID: {$property['id']}</h2>";
    echo "<h3>Raw Images Data:</h3>";
    dump($property['images']);
    
    echo "<h3>Generated URLs:</h3>";
    foreach ($property['images'] as $index => $imagePath) {
        $fullUrl = asset('storage/' . ltrim($imagePath, '/'));
        
        echo "<p><strong>Image {$index}:</strong></p>";
        echo "<p>Path: {$imagePath}</p>";
        echo "<p>URL: <a href='{$fullUrl}' target='_blank'>{$fullUrl}</a></p>";
        
        // Test if file exists
        $storagePath = storage_path('app/public/' . ltrim($imagePath, '/'));
        $fileExists = file_exists($storagePath);
        echo "<p>File exists on disk: " . ($fileExists ? "✅ YES" : "❌ NO") . "</p>";
        echo "<p>Storage path: {$storagePath}</p>";
        
        // Test if URL is accessible
        $headers = @get_headers($fullUrl);
        $urlAccessible = $headers && strpos($headers[0], '200') !== false;
        echo "<p>URL accessible: " . ($urlAccessible ? "✅ YES" : "❌ NO") . "</p>";
        
        if ($urlAccessible) {
            echo "<img src='{$fullUrl}' style='max-width: 200px; margin: 10px 0;'><br>";
        }
        
        echo "<hr>";
    }
});