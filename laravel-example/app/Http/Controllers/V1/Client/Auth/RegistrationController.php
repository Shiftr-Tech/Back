<?php

namespace App\Http\Controllers\V1\Client\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Client\Auth\RegistrationRequest;
use App\Models\User;
use App\Services\General\Notification\NotificationService;
use App\Services\General\PhoneNumberService;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class RegistrationController extends Controller
{
    /**
     *  Register a new user.
     * 
     *  @param RegistrationRequest $request
     *  @return Response
     */
    public function register(RegistrationRequest $request, PhoneNumberService $phoneNumberService): Response
    {
        $data = $request->validated();

        $user = User::create([
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        $user->clientProfile()->create([
            'name' => $data['name'],
            'birthdate' => $data['birthdate'],
        ]);
        $user->assignRole('client');

        if (isset($data['push_token']) && isset($data['device_type'])) {
            $notificationService = new NotificationService();
            $notificationService->addToken($user, $data['push_token'], $data['device_type']);
        }

        return response()->json([
            'message' => 'User registered successfully.',
        ], Response::HTTP_CREATED);
    }
}
