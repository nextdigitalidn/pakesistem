<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends ApiController
{
    /**
     * Login API
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $credentials = $request->only('email', 'password');

        // Try to find user by email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return $this->errorResponse('Email tidak ditemukan');
        }

        // Check password
        if (!Hash::check($request->password, $user->password)) {
            return $this->errorResponse('Password salah');
        }

        // Check if user is active
        if (!$user->is_active) {
            return $this->errorResponse('Akun tidak aktif');
        }

        // Create token
        $token = $user->createToken('PakeSistem Android')->plainTextToken;

        // Get user business info
        $business = \App\Business::find($user->business_id);

        return $this->successResponse([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'business_id' => $user->business_id,
                'business_name' => $business->name ?? null,
            ],
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Login berhasil');
    }

    /**
     * Logout API
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse(null, 'Logout berhasil');
    }

    /**
     * Get current user
     */
    public function me(Request $request)
    {
        $user = $request->user();
        $business = \App\Business::find($user->business_id);

        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'username' => $user->username,
            'business_id' => $user->business_id,
            'business_name' => $business->name ?? null,
            'business_logo' => $business->logo ?? null,
            'role' => $user->roles->first()->name ?? 'User',
        ];

        return $this->successResponse([
            'user' => $userData,
        ], 'User info');
    }

    /**
     * Refresh token
     */
    public function refresh(Request $request)
    {
        $user = $request->user();
        $token = $user->createToken('PakeSistem Android')->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Token diperbarui');
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return $this->errorResponse('Password lama salah');
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return $this->successResponse(null, 'Password berhasil diubah');
    }
}

