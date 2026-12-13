<?php

namespace App\Testing\Unit\Tests\Resources;

use App\Testing\Unit\TestCase;
use Illuminate\Support\Arr;
use Modules\Company\Models\Credential;
use Modules\Company\Resources\CredentialResource;

class CredentialResourceTest extends TestCase
{
    public function test_passed_admin(): void
    {
        setUser(2);
        $credential = Credential::query()->findOrFail(1);
        $result = CredentialResource::make($credential)->toArray(request());

        $this->assertNotEmpty(Arr::except($result, 'telegram_chats'));
    }

    public function test_passed_director(): void
    {
        setUser(3);
        $credential = Credential::query()->findOrFail(1);
        $result = CredentialResource::make($credential)->toArray(request());

        $this->assertSame(['telegram_chats'], array_keys($result));
    }
}
