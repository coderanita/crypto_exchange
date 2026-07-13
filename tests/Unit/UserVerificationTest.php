<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserVerificationTest extends TestCase
{
    public function test_both_identity_and_address_must_be_approved(): void
    {
        $user = new User;

        $user->id_status = 0;
        $user->add_status = 0;
        $this->assertFalse($user->isKycVerified());

        $user->id_status = 2;
        $this->assertFalse($user->isKycVerified());

        $user->add_status = 2;
        $this->assertTrue($user->isKycVerified());

        $user->id_status = 3;
        $this->assertFalse($user->isKycVerified());
    }
}
