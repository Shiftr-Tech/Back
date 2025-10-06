<?php

namespace App\Services\General\Notification;

use App\Models\UserDevice;

class NotificationService
{
    /**
     * Add a notification token for the user.
     *
     * @param $user
     * @param $token
     */
    public function addToken($user, $token, $deviceType): void
    {
        $user->userDevices()->updateOrCreate(['push_token' => $token], ['device_type' => $deviceType]);
        UserDevice::where('push_token', $token)->where('user_id', '!=', $user->id)->delete();
    }
}
