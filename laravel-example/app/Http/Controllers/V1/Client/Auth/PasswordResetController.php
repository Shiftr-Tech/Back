<?php

namespace App\Http\Controllers\V1\Client\Auth;

use App\Enums\General\VerificationCodeTypeEnum;
use App\Http\Controllers\Controller;
use App\Mail\Client\Auth\PasswordResetMail;
use App\Models\User;
use App\Models\VerificationCode;
use App\Services\Integrations\TwilioIntegrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;

class PasswordResetController extends Controller
{
    /**
     * Create password reset token and send email.
     * 
     * @param Request $request
     * @return Response
     */
    public function create(Request $request, TwilioIntegrationService $twilio): Response
    {
        $request->validate([
            'reset_type' => ['required', 'in:phone,email'],
            'reset_value' => ['required']
        ]);

        $user = User::where($request->reset_type, $request->reset_value)->first();

        if (!$user || !$user->hasRole('client')) {
            return response()->json(['message' => 'We can\'t find a user with your provided credentials.'], Response::HTTP_NOT_FOUND);
        }

        $oldCode = VerificationCode::where('recipient', $request->reset_value)
            ->where('type', VerificationCodeTypeEnum::PASSWORD_RESET)
            ->where('expires_at', '>', now())
            ->first();

        if ($oldCode && $oldCode->created_at->diffInMinutes(now()) < 1) {
            return response()->json([
                'message' => 'Please wait before requesting a new verification code'
            ], Response::HTTP_TOO_EARLY);
        }

        do {
            $randomCode = rand(100000, 999999);
            $exists = VerificationCode::where('code', $randomCode)
                ->where('expires_at', '>', now())
                ->where('type', VerificationCodeTypeEnum::PASSWORD_RESET)
                ->exists();
        } while ($exists);

        VerificationCode::create([
            'user_id' => $user->id,
            'recipient' => $request->reset_value,
            'code' => $randomCode,
            'expires_at' => now()->addMinutes(10),
            'type' => VerificationCodeTypeEnum::PASSWORD_RESET
        ]);

        if ($request->reset_type === 'phone') {
            $success = $twilio->sendSms($request->reset_value, "Your verification code is: $randomCode");

            if (!$success) {
                return response()->json([
                    'message' => 'Something went wrong while sending the SMS. Please try again later.',
                    'code' => $randomCode
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
            return response()->json([
                'message' => 'We have sent your password reset code via SMS!',
                'code' => $randomCode
            ], Response::HTTP_OK);
        } elseif ($request->reset_type === 'email') {
            try {
                Mail::to($request->reset_value)->send(new PasswordResetMail($randomCode, $user->clientProfile->name));
                return response()->json([
                    'message' => 'We have sent your password reset code via email!',
                    'code' => $randomCode
                ], Response::HTTP_OK);
            } catch (\Exception $e) {
                Log::error('Password reset email error: ' . $e->getMessage());
            }
        }

        return response()->json([
            'message' => 'Something went wrong while sending the email. Please try again later.',
            'code' => $randomCode
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * Approve the verification code for password reset.
     * 
     * @param Request $request
     * @return Response
     */
    public function approveCode(Request $request): Response
    {
        $request->validate([
            'reset_type' => ['required', 'in:phone,email'],
            'reset_value' => ['required'],
            'code' => ['required', 'digits:6'],
        ]);

        $verificationCode = VerificationCode::where('code', $request->code)
            ->where('recipient', $request->reset_value)
            ->where('type', VerificationCodeTypeEnum::PASSWORD_RESET)
            ->where('expires_at', '>', now())
            ->whereNull('approved_at')
            ->first();

        if (!$verificationCode) {
            return response()->json([
                'message' => 'Invalid or expired verification code'
            ], Response::HTTP_BAD_REQUEST);
        }

        $verificationCode->update([
            'approved_at' => now()
        ]);

        return response()->json(['message' => 'Verification code approved'], Response::HTTP_OK);
    }

    /**
     * Show the form for resetting the password.
     * 
     * @param Request $request
     * @return Response
     */
    public function reset(Request $request): Response
    {
        $request->validate([
            'reset_type' => ['required', 'in:phone,email'],
            'reset_value' => ['required'],
            'code' => ['required', 'digits:6'],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:64',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&^()\-_=+{};:,<.>]).+$/'
            ],
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
        ]);

        $verificationCode = VerificationCode::where('code', $request->code)
            ->where('recipient', $request->reset_value)
            ->where('type', VerificationCodeTypeEnum::PASSWORD_RESET)
            ->where('expires_at', '>', now())
            ->whereNotNull('approved_at')
            ->where('approved_at', '>', now()->subMinutes(10))
            ->first();

        if (!$verificationCode) {
            return response()->json([
            'message' => 'Invalid or expired verification code'
            ], Response::HTTP_BAD_REQUEST);
        }

        $user = User::where($request->reset_type, $request->reset_value)->first();
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
            $verificationCode->delete();

            return response()->json([
                'message' => 'Password reset successfully'
            ], Response::HTTP_OK);
        }

        return response()->json([
            'message' => 'User not found'
        ], Response::HTTP_NOT_FOUND);
    }
}
