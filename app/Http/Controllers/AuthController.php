<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ApiResponse;
use App\Models\Cart;

class AuthController extends Controller
{

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return ApiResponse::success([
            'user'         => $user,
            'access_token' => $token,
            'token_type'   => 'Bearer',
        ], 'User registered successfully');
    }
    public function login(LoginRequest $request)
    {
        try {
            if (!Auth::attempt($request->only('email', 'password'))) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }

            $user = User::where('email', $request->email)->firstOrFail();
            $token = $user->createToken('auth_token')->plainTextToken;
            $cart = Cart::firstOrCreate(
                ['id_user' => $user->id_user, 'status' => 'pending'],
                ['total' => 0]
            );

            return ApiResponse::success([
                'user'         => $user,
                'access_token' => $token,
                'token_type'   => 'Bearer',
                'cart_id' => $cart->id_cart
            ], 'Hi ' . $user->name . ', welcome back');
        } catch (\Throwable $th) {
            return response()->json(['message' => 'An error occurred during login', 'error' => $th->getMessage()], 500);
        }
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return ApiResponse::success(null, 'You have successfully logged out and the token was deleted');
    }
    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();
        return ApiResponse::success(null, 'Logged out from all devices');
    }
}
