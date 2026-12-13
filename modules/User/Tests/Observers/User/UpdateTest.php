<?php

namespace Modules\User\Tests\Observers\User;

use Illuminate\Support\Facades\Hash;
use Modules\User\Models\AuthCode;

class UpdateTest extends _TestCase
{
    protected function getValues(): array
    {
        $user = $this->getUser(5);

        return [
            ...parent::getValues(),
            'user_5.password_is_old' => Hash::check('User_1234', $user->password),
            'user_5.password_is_new' => Hash::check('User_5678', $user->password),
            'user_5.tokens_count' => $user->tokens()->count(),
            'user_5.auth_codes_count' => AuthCode::query()->where('username', $user->username)->count(),
        ];
    }

    public function test_success___password_changed(): void
    {
        $this->createTokenAndAuthCode();

        $this->assertChanges(
            callback: fn() => $this->getUser(5)->safelySave(['password' => 'User_5678']),
            expected: [
                'user_5.password_is_old' => [true, false],
                'user_5.password_is_new' => [false, true],
                'user_5.tokens_count' => [1, 0],
                'user_5.auth_codes_count' => [1, 0],
            ],
        );
    }

    public function test_success___password_not_sent(): void
    {
        $this->createTokenAndAuthCode();

        $this->assertChanges(
            callback: fn() => $this->getUser(5)->safelySave(['password' => null, 'phone' => '998030000009']),
        );
    }

    private function createTokenAndAuthCode(): void
    {
        $user = $this->getUser(5);

        $user->getService()->createNewAccessToken();
        (new AuthCode())->safelySave(['username' => $user->username]);
    }
}
