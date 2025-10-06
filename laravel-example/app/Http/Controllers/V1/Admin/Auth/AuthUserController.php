<?php

namespace App\Http\Controllers\V1\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\User\UserAuthResource;
use Illuminate\Http\Request;

class AuthUserController extends Controller
{
    /**
     * Get the authenticated user.
     *
     * @param Request $request
     * @return UserAuthResource
     */
    public function user(Request $request): UserAuthResource
    {
        return new UserAuthResource(
            $request->user('sanctum')
        );
    }
}
