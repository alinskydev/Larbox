<?php

namespace Modules\Seo\Tests\Observers\Meta;

use App\Testing\Domain\DomainTestCase;
use Modules\Product\Models\Brand;
use Modules\Seo\Models\Meta;

class _TestCase extends DomainTestCase
{
    public int $userId = 3;

    protected function getValues(): array
    {
        $meta = $this->getBrandMeta();

        return [
            'brand_1.seo_meta.value.en' => $meta?->value['en'],
            'brand_1.seo_meta.parsed_value.en' => $meta?->parsed_value['en'],
        ];
    }

    protected function getBrandMeta(): ?Meta
    {
        return Meta::query()
            ->where('seo_metable_type', Brand::class)
            ->where('seo_metable_id', 1)
            ->first();
    }
}
