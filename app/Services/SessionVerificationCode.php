<?php

namespace App\Services;

use App\Models\CourseSession;
use Illuminate\Support\Facades\Hash;

class SessionVerificationCode
{
    public function issue(CourseSession $session): string
    {
        $code = str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);

        $session->forceFill(['verification_code_hash' => Hash::make($code)])->save();

        return $code;
    }

    public function matches(CourseSession $session, string $code): bool
    {
        return filled($session->verification_code_hash)
            && Hash::check($code, $session->verification_code_hash);
    }
}
