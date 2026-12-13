<?php

namespace Modules\System\Tests\Exceptions\DailyLimit;

use Modules\Product\Models\Brand;
use Modules\System\Enums\DailyLimitActionTypeEnum;
use Modules\System\Enums\DailyLimitEntityTypeEnum;
use Modules\System\Exceptions\DailyLimitException;
use Modules\System\Models\DailyLimit;

class CreateRecordTest extends _TestCase
{
    protected function getValues(): array
    {
        return [
            ...parent::getValues(),
            'daily_limit.brand.remaining' => DailyLimit::query()->where($this->brandKeys())->value('remaining'),
            'brands_count' => Brand::query()->count(),
        ];
    }

    public function test_success(): void
    {
        $this->assertChanges(
            callback: fn() => $this->createBrand(),
            expected: [
                'daily_limit.brand.remaining' => [null, 499],
                'brands_count' => [2, 3],
            ],
        );
    }

    public function test_success___superadmin(): void
    {
        setUser(1);
        $this->exhaustBrandsLimit();

        $this->assertChanges(
            callback: fn() => $this->createBrand(),
            expected: [
                'brands_count' => [2, 3],
            ],
        );
    }

    public function test_error___will_be_exceeded(): void
    {
        $this->exhaustBrandsLimit();

        $this->assertChanges(
            callback: fn() => $this->createBrand(),
            error: DailyLimitException::WILL_BE_EXCEEDED,
        );
    }

    public function test_error___will_be_exceeded___employee(): void
    {
        setUser(5);
        $this->exhaustBrandsLimit();

        $this->assertChanges(
            callback: fn() => $this->createBrand(),
            error: DailyLimitException::WILL_BE_EXCEEDED,
        );
    }

    private function brandKeys(): array
    {
        return [
            'entity_type' => DailyLimitEntityTypeEnum::COMPANY->value,
            'entity_id' => 1,
            'action_type' => DailyLimitActionTypeEnum::RECORD->value,
            'action_name' => Brand::class,
        ];
    }

    private function exhaustBrandsLimit(): void
    {
        DailyLimit::query()->insert([...$this->brandKeys(), 'remaining' => 0]);
    }

    private function createBrand(): void
    {
        (new Brand())->safelySave(['company_id' => 1, 'name' => 'Brand 3']);
    }
}
