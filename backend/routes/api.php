<?php

use App\Models\User;
use App\Models\Collection;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BidController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Tymon\JWTAuth\Facades\JWTAuth;

// --- SERVICE USER (Pod backend-user) ---
Route::prefix('users')->group(function () {
    Route::get('/', function () {
        return response()->json([
            'service' => 'Users Service',
            'pod' => gethostname(),
            'data' => User::all()
        ]);
    });

});

Route::prefix('auth')->group(function (){
    Route::post('/login', [AuthController::class, 'login']);
});

//création du JWT
Route::middleware('jwt.auth')->group(function () {
    Route::get('/refresh', [UserController::class, 'profile']);
});

//refresh du JWT si refresh token valide
Route::middleware('auth:api')->get('/refresh', function(){
    $user = JWTAuth::parseToken()->authenticate();

    $token = JWTAuth::parseToken()->refresh();
    return response()->json([
        'user' => $user,
        'access_token' => $token
    ]);
});

// --- SERVICE COLLECTION (Pod backend-collection) ---
Route::prefix('collections')->group(function () {
    Route::get('/', function () {
        return response()->json([
            'service' => 'Collection Service',
            'pod' => gethostname(),
            'data' => Collection::all()
        ]);
    });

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

// --- SERVICE ENCHÈRES ---
Route::prefix('articles')->group(function () {
    Route::get('/', [ArticleController::class, 'index']);
    Route::get('/{id}', [ArticleController::class, 'show']);
    Route::post('/', [ArticleController::class, 'store']);
    Route::get('/{articleId}/bids', [BidController::class, 'index']);
    Route::post('/{articleId}/bids', [BidController::class, 'store']);
});
