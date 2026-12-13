<?php

namespace Modules\Trade\Tests\Exceptions\Purchase;

use Modules\Trade\Exceptions\PurchaseException;
use Modules\Trade\Models\Purchase;
use Modules\Trade\Models\PurchaseProduct;

class AddProductsTest extends _TestCase
{
    public function test_success(): void
    {
        $this->assertChanges(
            callback: fn() => $this->addProducts(1),
            expected: [
                'purchase.product_1.quantity' => [5, 2],
                'purchase.product_3.quantity' => [null, 2],
            ],
        );
    }

    public function test_error___not_pending(): void
    {
        $this->assertChanges(
            callback: fn() => $this->addProducts(2),
            error: PurchaseException::NOT_PENDING,
        );
    }

    public function test_error___limit_exceeded(): void
    {
        $purchase = $this->getPurchase(1);
        $count = $purchase->products()->where('company_id', $purchase->company_id)->count();
        $rows = [];

        for ($i = $count; $i < Purchase::PRODUCTS_LIMIT; $i++) {
            $rows[] = [
                'company_id' => $purchase->company_id,
                'purchase_id' => $purchase->id,
                'product_id' => 100000 + $i,
                'purchase_price' => 1000,
                'sale_price' => 1500,
                'quantity' => 1,
            ];
        }

        PurchaseProduct::query()->insert($rows);

        $this->assertChanges(
            callback: fn() => $this->addProducts(1),
            error: PurchaseException::LIMIT_EXCEEDED,
        );
    }

    private function addProducts(int $purchaseId): void
    {
        $products = [
            ['product_id' => 1, 'purchase_price' => 1000, 'sale_price' => 1500, 'quantity' => 2],
            ['product_id' => 3, 'purchase_price' => 1000, 'sale_price' => 1500, 'quantity' => 2],
        ];

        $this->getPurchase($purchaseId)->getService()->addProducts($products);
    }
}
