<?php

use App\Models\User;

it('verifies otp successfully', function () {
    $user = User::factory()->create([
        'otp_code' => 123456,
        'otp_expires_at' => now()->addMinutes(10),
        'email_verified_at' => null,
    ]);

    $response = $this->actingAs($user)->post('/verify-otp', [
        'otp' => '123456',
    ]);

    $response->dumpSession();
    $response->assertRedirect('/feed');
});

it('fails with invalid otp', function () {
    $user = User::factory()->create([
        'otp_code' => 123456,
        'otp_expires_at' => now()->addMinutes(10),
        'email_verified_at' => null,
    ]);

    $response = $this->actingAs($user)->post('/verify-otp', [
        'otp' => '654321',
    ]);

    $response->dumpSession();
    $response->assertSessionHasErrors('otp');
});
