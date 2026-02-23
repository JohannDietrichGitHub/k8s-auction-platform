<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Users;

class AuthController extends Controller
{


public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);



    $user = Users::where('email', $request->email)->first();


    //     return response()->json([
    //     'user' => 'KIWIIIII',
    //     'token' => 'wiwi'
    // ]);
    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'Invalid credentials'
        ], 401);
    }

    // token simple (à adapter)
    $token = bin2hex(random_bytes(40));

    return response()->json([
        'user' => $user,
        'token' => $token
    ]);
}
}
