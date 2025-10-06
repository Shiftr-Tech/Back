<?php

namespace App\Http\Controllers\V1\Client\Auth;

use App\Http\Controllers\Controller;
use App\Models\NotificationToken;
use App\Models\RefreshToken;
use App\Models\User;
use App\Models\UserDevice;
use App\Services\General\Notification\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Str;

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
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string'],
            'push_token' => ['nullable', 'string'],
            'device_type' => ['nullable', 'string', 'max:255', 'in:ios,android,unknown'],
        ]);
        $credentials = $request->only('email', 'password');

        $user = User::where('email', $request->email)
            ->whereNull('deleted_at')
            ->first();
        if (!$user || !$token = JWTAuth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'login' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user = JWTAuth::user();

        if ($user->hasRole('client') && !is_null($user->email_verified_at)) {
            $refreshToken = Str::uuid()->toString();

            if (isset($data['push_token']) && isset($data['device_type'])) {
                $notificationService = new NotificationService();
                $notificationService->addToken($user, $data['push_token'], $data['device_type']);
            }

            RefreshToken::create([
                'user_id' => $user->id,
                'token' => $refreshToken,
                'expires_at' => now()->addMonths(6),
            ]);

            return response()->json([
                'access_token' => $token,
                'refresh_token' => $refreshToken,
                'expires_in' => JWTAuth::factory()->getTTL() * 60,
            ], Response::HTTP_OK);
        }

        return response()->json([
            'message' => 'Please verify your account.',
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
        $request->validate([
            'push_token' => 'nullable|string',
        ]);
        $userId = $request->user('jwt')->id;
        try {
            RefreshToken::where('user_id', $userId)
                ->delete();
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (JWTException $e) {
            return response()->json(['error' => 'Failed to logout, token invalid'], Response::HTTP_UNAUTHORIZED);
        }

        if (isset($request->push_token)) {
            UserDevice::where('push_token', $request->push_token)
                ->where('user_id', $userId)
                ->delete();
        }

        return response()->json([
            'message' => 'Logout successful'
        ], Response::HTTP_OK);
    }

    /**
     *  Refresh the JWT token.
     * 
     *  @return Response
     *  @throws JWTException
     */
    public function refresh(Request $request): Response
    {
        $request->validate([
            'refresh_token' => 'required|string',
        ]);

        $refreshToken = RefreshToken::where('token', $request->refresh_token)
            ->where('expires_at', '>', now())
            ->first();

        if (!$refreshToken) {
            return response()->json(['error' => 'Invalid or expired refresh token'], Response::HTTP_UNAUTHORIZED);
        }

        $user = $refreshToken->user;
        $newAccessToken = JWTAuth::fromUser($user);

        return response()->json([
            'access_token' => $newAccessToken,
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
        ], Response::HTTP_OK);
    }
}
