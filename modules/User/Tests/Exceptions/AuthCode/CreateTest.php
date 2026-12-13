<?php

namespace Modules\User\Tests\Exceptions\AuthCode;

use Modules\User\Exceptions\AuthCodeException;
use Modules\User\Models\AuthCode;

class CreateTest extends _TestCase
{
    public function test_success(): void
    {
        $this->assertChanges(
            callback: fn() => $this->createAuthCode(),
            expected: [
                'auth_codes_count' => [0, 1],
            ],
        );
    }

    public function test_success___unknown_user(): void
    {
        $this->assertChanges(
            callback: fn() => $this->createAuthCode('unknown@local.host'),
            expected: [
                'auth_codes_count' => [0, 1],
            ],
        );
    }

    public function test_error___resend_not_available(): void
    {
        (new AuthCode())->safelySave(['username' => 'director_1@local.host']);

        $this->assertChanges(
            callback: fn() => $this->createAuthCode(),
            error: AuthCodeException::RESEND_NOT_AVAILABLE,
        );
    }

    public function test_error___resend_not_available___unknown_user(): void
    {
        (new AuthCode())->safelySave(['username' => 'unknown@local.host']);

        $this->assertChanges(
            callback: fn() => $this->createAuthCode('unknown@local.host'),
            error: AuthCodeException::RESEND_NOT_AVAILABLE,
        );
    }

    private function createAuthCode(string $username = 'director_1@local.host'): void
    {
        (new AuthCode())->getService()->create($username);
    }
}
