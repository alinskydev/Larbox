<?php

namespace Modules\User\Tests\Exceptions\User;

use Modules\User\Exceptions\UserException;

class DeleteTest extends _TestCase
{
    public function test_success(): void
    {
        $this->assertChanges(
            callback: fn() => $this->getUser(5)->safelyDelete(),
            expected: [
                'users_count' => [5, 4],
            ],
        );
    }

    public function test_error___self_deletion(): void
    {
        $this->assertChanges(
            callback: fn() => $this->getUser(3)->safelyDelete(),
            error: UserException::SELF_DELETION,
        );
    }

    public function test_error___undeletable(): void
    {
        $this->assertChanges(
            callback: fn() => $this->getUser(1)->safelyDelete(),
            error: UserException::UNDELETABLE,
        );
    }
}
