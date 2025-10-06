<?php

namespace App\Models;

use App\Enums\General\VerificationCodeTypeEnum;
use Illuminate\Database\Eloquent\Model;

class VerificationCode extends Model
{
    protected $fillable = [
        'recipient',
        'user_id',
        'code',
        'expires_at',
        'type',
        'approved_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'approved_at' => 'datetime',
        'used' => 'boolean',
        'type' => VerificationCodeTypeEnum::class
    ];
}
