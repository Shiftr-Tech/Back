<?php

namespace App\Http\Controllers\V1\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    /**
     * Login for the user.
     * 
     * @param Request $request
     * @return Response
     */
    public function login(Request $request): Response
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user = Auth::user('sanctum');

        if ($user->hasRole('super_admin')) {
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'token' => $token
            ], Response::HTTP_OK);
        }

        return response()->json([
            'message' => 'You do not have permission to access this resource.',
        ], Response::HTTP_BAD_REQUEST);
    }

    /**
     * Logout the user.
     * 
     * @param Request $request
     * @return Response
     */
    public function logout(Request $request): Response
    {
        $user = $request->user('sanctum');

        $user->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout successful'
        ], Response::HTTP_OK);
    }
}
