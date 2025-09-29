<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {
            $validation = $request->validate([
                'email' => 'required|string|email|exists:users,email',
                'password' => 'required|string|min:8',
            ]);

            if (!$validation){
                return response()->json([
                    'success' => false,
                    'message' => 'Please fill all the required fields correctly.',
                ], 422);
            }

            $user = User::where('email', $request['email'])->first();

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Email not found.'
                ], 401);
            }

            if (!Hash::check($request['password'], $user->password)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Incorrect password, please insert the correct password.'
                ], 401);
            }

            $token = $user->createToken($user->name . '-AuthToken')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'User logged in successfully.',
                'access_token' => $token
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during login.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
