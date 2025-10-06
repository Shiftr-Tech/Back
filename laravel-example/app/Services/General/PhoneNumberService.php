<?php

namespace App\Services\General;

use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;

class PhoneNumberService
{
    /**
     * Format phone number to E164 format.
     *
     * @param string $phone
     * @param string|null $countryCode
     * @return string|null
     */
    public function formatToE164(string $phone, ?string $countryCode = null): ?string
    {
        $phone = trim($phone);
        $countryCode = $countryCode !== null ? trim($countryCode) : null;

        $defaultRegion = null;

        if ($countryCode) {
            $upper = strtoupper($countryCode);
            if (in_array($upper, ['US', 'CA'], true)) {
                $defaultRegion = $upper;
            } else {
                $cc = ltrim($countryCode, '+');
                if ($cc === '1' && strpos($phone, '+') !== 0) {
                    $phone = '+1'.$phone;
                }
            }
        }

        try {
            $util = PhoneNumberUtil::getInstance();
            $proto = $util->parse($phone, $defaultRegion);

            if (!$util->isValidNumber($proto)) {
                return null;
            }

            $region = $util->getRegionCodeForNumber($proto);
            if (!in_array($region, ['US', 'CA'], true)) {
                return null;
            }

            return $util->format($proto, PhoneNumberFormat::E164);
        } catch (\Throwable $e) {
            return null;
        }
    }
}