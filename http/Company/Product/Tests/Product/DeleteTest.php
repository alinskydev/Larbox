<?php

namespace Http\Company\Product\Tests\Product;

use Modules\Product\Models\Product;

class DeleteTest extends _TestCase
{
    public function test_delete(): void
    {
        $this->sendRequest(
            method: 'DELETE',
            path: '2',
        );
    }

    public function test_restore(): void
    {
        Product::query()->where('id', 2)->delete();

        $this->sendRequest(
            method: 'DELETE',
            path: '2/restore',
        );
    }

    public function test_error___employee_has_no_access(): void
    {
        $this->authAsUser(5);

        $this->sendRequest(
            method: 'DELETE',
            path: '2',
            assertStatus: 403,
        );
    }
}
