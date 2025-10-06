<?php

namespace App\Http\Controllers\V1\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\User\ProfileInfoResource;
use Illuminate\Http\Request;

class ProfileReadController extends Controller
{
    /**
     * Display the authenticated user's profile information.
     *
     * @param Request $request
     * @return ProfileInfoResource
     */
    public function show(Request $request): ProfileInfoResource
    {
        return new ProfileInfoResource($request->user('sanctum'));
    }
}
