<?php

namespace App\Enums\General;

enum VerificationCodeTypeEnum: int
{
    case PASSWORD_RESET = 1;
    case EMAIL_VERIFICATION = 2;
}
