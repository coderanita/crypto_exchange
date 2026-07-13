<?php

namespace Tests\Feature;

use Tests\TestCase;

class BlockonomicsDepositTest extends TestCase
{
    public function test_guest_cannot_generate_a_deposit_address(): void
    {
        $this->postJson('/blockonomics/address')->assertRedirect('/login');
    }

    public function test_callback_rejects_an_invalid_secret_before_processing_payload(): void
    {
        config(['services.blockonomics.callback_secret' => 'valid-callback-secret']);

        $this->getJson('/blockonomics/callback?secret=wrong-secret')
            ->assertForbidden()
            ->assertExactJson(['message' => 'Invalid callback secret.']);
    }

    public function test_callback_requires_a_configured_secret(): void
    {
        config(['services.blockonomics.callback_secret' => null]);

        $this->getJson('/blockonomics/callback')
            ->assertForbidden()
            ->assertExactJson(['message' => 'Invalid callback secret.']);
    }
}
