<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\UserRequest;
use App\Models\User;
use App\Traits\UploadImages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    use UploadImages;

    public function register(UserRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->all();
            // Handle image upload
            $imageName = null;
            if (isset($data['image'])) {
                $imageName = $this->uploadImage($data['image'], $data['username']);
            }
            ////////////////////////////////////////////////////////////////////////
            $user = User::create([
                'name' => $request->post('name'),
                'username' => $request->post('username'),
                'email' => $request->post('email'),
                'phone' => $request->post('phone'),
                'country' => $request->post('country'),
                'city' => $request->post('city'),
                'street' => $request->post('street'),
                'gender' => $request->post('gender'),
                'image' => $imageName,
                'password' => Hash::make($request->post('password')),
            ]);
            //////////////////////////////////////////////////////////////////////
            $token = $user->createToken('auth_token')->accessToken;;
            DB::commit();
            return api_response('Registration successful', 201, $token);
        } catch (\Throwable $e) {
            DB::rollBack();
            return api_response('Registration failed: ' . $e->getMessage(), 500, null);
        }
    }
}
