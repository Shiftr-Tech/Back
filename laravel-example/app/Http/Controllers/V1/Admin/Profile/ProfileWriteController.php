<?php

namespace App\Http\Controllers\V1\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Services\General\PhoneNumberService;
use App\Services\Google\GoogleCloudStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;

class ProfileWriteController extends Controller
{
    /**
     * Update user profile.
     *
     * @param Request $request
     * @param PhoneNumberService $phoneNumberService
     * @return Response
     */
    public function update(Request $request, PhoneNumberService $phoneNumberService, GoogleCloudStorageService $gcs): Response
    {
        $user = $request->user('sanctum');
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => [
                'required',
                function ($attr, $value, $fail) use ($request, $phoneNumberService) {
                    $formatted = $phoneNumberService->formatToE164($value, $request->input('country_code'));
                    if (!$formatted) {
                        return $fail('Only valid US/CA phone numbers are allowed.');
                    }
                    $request->merge(['phone' => $formatted]);
                },
            ],
            'country_code' => ['required', 'string', 'max:5'],
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|max:5120'
        ]);

        $adminProfile = $user->adminProfile;
        if ($request->hasFile('avatar')) {
            if (!empty($adminProfile->avatar)) {
                $gcs->delete($adminProfile->avatar);
            }

            $file = $request->file('avatar');
            $extension = $file->getClientOriginalExtension();
            $datePath = now()->format('Y.m.d');
            $filename = 'admin/profile/avatar/' . $datePath . '-' . Str::uuid() . '.' . $extension;

            $gcs->upload($file, $filename);

            $data['avatar'] = $filename;
        }

        $data['phone'] = $request->input('phone');
        $user->update($data);
        $adminProfile->update([
            'name' => $data['name'],
            'avatar' => $data['avatar'] ?? $adminProfile->avatar,
        ]);

        return response()->json(['message' => 'Profile updated successfully.'], Response::HTTP_OK);
    }

    /**
     * Change user password.
     *
     * @param Request $request
     * @return Response
     */
    public function changePassword(Request $request): Response
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => [
                'required',
                'string',
                'min:8',
                'max:64',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&^()\-_=+{};:,<.>]).+$/'
            ],
        ],[
            'new_password.regex' => 'New password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
        ]);

        $user = $request->user('sanctum');

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return response()->json([
                'message' => 'Current password is incorrect',
            ], Response::HTTP_BAD_REQUEST);
        }

        $user->update([
            'password' => Hash::make($request->input('new_password')),
        ]);

        return response()->json([
            'message' => 'Password changed successfully',
        ]);
    }
}
