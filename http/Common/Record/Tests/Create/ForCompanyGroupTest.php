<?php

namespace Http\Common\Record\Tests\Create;

use App\Testing\Feature\Helpers\FormHelper;
use Modules\Product\Models\Option;

class ForCompanyGroupTest extends _TestCase
{
    public int $userId = 2;

    public function test_type___product_brand(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'product_brand',
            body: [
                'name' => 'Brand 3',
            ],
        );
    }

    public function test_type___product_option(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'product_option',
            body: [
                'specification_id' => 2,
                'name' => FormHelper::localized('Option 1'),
            ],
        );
    }

    public function test_error___product_option___limit_exceeded(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            (new Option())->safelySave([
                'specification_id' => 2,
                'name' => FormHelper::localized("Option $i"),
            ]);
        }

        $this->sendRequest(
            method: 'POST',
            path: 'product_option',
            body: [
                'specification_id' => 2,
                'name' => FormHelper::localized('Option 21'),
            ],
            assertStatus: 400,
        );
    }

    public function test_type___product_specification(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'product_specification',
            body: [
                'name' => FormHelper::localized('Specification 3'),
            ],
        );
    }
}
