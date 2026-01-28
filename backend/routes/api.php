<?php

use App\Models\TestData;
use Illuminate\Http\Request;

// Route pour CRÉER une donnée
Route::get('/db-write', function () {
    $data = TestData::create([
        'name' => 'Test ' . now()->toDateTimeString(),
        'status' => 'success',
        'random_number' => rand(1, 100)
    ]);
    return response()->json(['message' => 'Donnée insérée !', 'data' => $data]);
});

// Route pour LIRE les données
Route::get('/db-read', function () {
    return response()->json(TestData::all());
});

$data = TestData::create([
    'name' => 'Test ' . now()->toDateTimeString(),
    'status' => 'success',
    'random_number' => rand(1, 100)
]);

return response()->json(['message' => 'Donnée insérée !', 'data' => $data]);
