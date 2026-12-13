<?php

namespace Modules\Company\Tests\Exceptions\Subscription;

use Modules\Company\Exceptions\SubscriptionException;
use Modules\Company\Models\Company;
use Modules\Company\Models\Subscription;
use Modules\Company\Observers\Subscription\SubscriptionCheckLimitObserver;
use Modules\Product\Models\Brand;

class CheckLimitTest extends _TestCase
{
    public int $userId = 3;

    protected function getValues(): array
    {
        return [
            ...parent::getValues(),
            'brands_count' => Brand::query()->count(),
        ];
    }

    public function test_success(): void
    {
        $this->assertChanges(
            callback: fn() => $this->createBrand(),
            expected: [
                'brands_count' => [2, 3],
            ],
        );
    }

    public function test_success___exact_limit(): void
    {
        $this->setBrandsLimit(3);

        $this->assertChanges(
            callback: fn() => $this->createBrand(),
            expected: [
                'brands_count' => [2, 3],
            ],
        );
    }

    public function test_error___record_limit_exceeded___restore(): void
    {
        Brand::query()->whereKey(2)->delete();
        $this->setBrandsLimit(1);

        $this->assertChanges(
            callback: fn() => Brand::query()->withTrashed()->findOrFail(2)->safelyRestore(),
            error: SubscriptionException::RECORD_LIMIT_EXCEEDED,
        );
    }

    public function test_error___record_limit_exceeded___admin(): void
    {
        setUser(2);
        $this->setBrandsLimit(2);

        $this->assertChanges(
            callback: fn() => $this->createBrand(),
            error: SubscriptionException::RECORD_LIMIT_EXCEEDED,
        );
    }

    public function test_error___record_limit_exceeded(): void
    {
        Company::query()->whereKey(1)->update(['subscription_id' => 2]);

        $this->assertChanges(
            callback: fn() => $this->createBrand(),
            error: SubscriptionException::RECORD_LIMIT_EXCEEDED,
        );
    }

    public function test_error___record_limit_will_be_exceeded(): void
    {
        $brand = new Brand(['company_id' => 1]);

        $this->assertChanges(
            callback: fn() => (new SubscriptionCheckLimitObserver())->creating($brand, additionalCount: 1000000),
            error: SubscriptionException::RECORD_LIMIT_WILL_BE_EXCEEDED,
        );
    }

    private function createBrand(): void
    {
        (new Brand())->safelySave(['company_id' => 1, 'name' => 'Brand 3']);
    }

    private function setBrandsLimit(int $limit): void
    {
        Subscription::query()->whereKey(1)->update(['record_limits->product_brand' => $limit]);
    }
}
