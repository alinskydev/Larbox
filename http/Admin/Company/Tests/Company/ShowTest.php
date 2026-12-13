<?php

namespace Http\Admin\Company\Tests\Company;

class ShowTest extends _TestCase
{
    public function test_success(): void
    {
        $this->sendRequest(
            path: '1',
        );
    }

    public function test_success___regular_admin___child_company(): void
    {
        $this->authAsUser(2);

        user()->responsible_companies()->sync([1]);

        $this->sendRequest(
            path: '2',
        );
    }

    public function test_error___regular_admin___not_administered_company(): void
    {
        $this->authAsUser(2);

        $this->sendRequest(
            path: '1',
            assertStatus: 404,
        );
    }
}
