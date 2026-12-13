<?php

namespace Http\Company\Product\Tests\Product;

use App\Testing\Feature\Helpers\FormHelper;

class UpdateTest extends _TestCase
{
    public function test_product(): void
    {
        $this->sendRequest(
            method: 'PUT',
            path: '1',
            body: [
                'category_id' => 4,
                'brand_id' => 2,
                'name' => 'Product 1',
                'description' => FormHelper::localized('Description 1'),
                'barcode' => '0000000000001',
                ...FormHelper::deletableFiles(
                    field: 'image_list',
                    files: [
                        FormHelper::realImage(),
                        FormHelper::realImage(),
                    ],
                    oldKeys: [1],
                ),

                'options' => [1, 2],

                ...FormHelper::seoMeta(),
            ],
        );
    }

    public function test_error___too_many_images(): void
    {
        $this->sendRequest(
            method: 'PUT',
            path: '1',
            body: [
                'category_id' => 4,
                'brand_id' => 2,
                'name' => 'Product 1',
                'description' => FormHelper::localized('Description 1'),
                'barcode' => '0000000000001',
                ...FormHelper::deletableFiles(
                    field: 'image_list',
                    files: FormHelper::files(count: 4),
                    oldKeys: [0, 1],
                ),

                'options' => [1, 2],

                ...FormHelper::seoMeta(),
            ],
            assertStatus: 422,
        );
    }

    public function test_variation(): void
    {
        $this->sendRequest(
            method: 'PUT',
            path: '2',
            body: [
                'name' => 'Product 1-1',
                'description' => FormHelper::localized('Description 1-1'),
                'barcode' => '0000000000011',
                ...FormHelper::deletableFiles(
                    field: 'image_list',
                    files: [
                        FormHelper::realImage(),
                        FormHelper::realImage(),
                    ],
                    oldKeys: [1],
                ),

                'options' => [1, 2],

                ...FormHelper::seoMeta(),
            ],
        );
    }
}
