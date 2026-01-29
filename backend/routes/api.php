<?php

use App\Models\User;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->group(function () {
    Route::get('/', function () {
        return response()->json([
            'service' => 'User Service',
            'pod' => gethostname(),
            'data' => User::all()
        ]);
    });
});

// --- SERVICE COLLECTION (Pod backend-collection) ---
Route::prefix('collections')->group(function () {

    // Lire toutes les collections (ancien db-read)
    Route::get('/', function () {
        return response()->json([
            'service' => 'Collection Service',
            'pod' => gethostname(),
            'data' => Collection::all()
        ]);
    });

    // Écrire une donnée de test (ancien db-write version Collection)
    Route::get('/test-write', function () {
        $data = Collection::create([
            'name' => 'Collection Test ' . now()->toDateTimeString(),
            'status' => 'success',
            'random_number' => rand(1, 1000),
            'description' => 'Généré par le pod ' . gethostname()
        ]);
        return response()->json([
            'message' => 'Donnée insérée dans Collections !',
            'data' => $data
        ]);
    });
});
