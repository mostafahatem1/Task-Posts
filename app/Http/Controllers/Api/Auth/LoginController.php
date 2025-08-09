<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Login user
    public function login(Request $request)
    {
       $request->validate([
            'phone' => 'required',
            'password' => 'required|min:6',
        ]);
        $user = User::where('phone', $request->phone)->first();
        if ($user && Hash::check($request->password, $user->password)) {
           $token = $user->createToken('user_token')->accessToken;
            return api_response('Login successful', 200, $token);
        }
        return api_response('Invalid credentials', 401, null);
    }

    public function logout()
    {
        $user = Auth::guard('api')->user();
        $user->token()->revoke(); // Revoke only the current access token
        return api_response('Logout successful', 200);
    }
}
