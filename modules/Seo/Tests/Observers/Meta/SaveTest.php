<?php

namespace Modules\Seo\Tests\Observers\Meta;

use Modules\Product\Models\Brand;
use Modules\Seo\Models\Meta;

class SaveTest extends _TestCase
{
    public function test_success___unsafe_html_removed(): void
    {
        $value = '<script>alert(1)</script><meta name="description" content="Brand" onload="alert(1)"><a href="javascript:alert(1)">Link</a>';

        $this->assertChanges(
            callback: fn() => $this->saveBrandMeta($value),
            expected: [
                'brand_1.seo_meta.value.en' => [null, '<meta name="description" content="Brand" />Link'],
                'brand_1.seo_meta.parsed_value.en' => [null, [['name' => 'description', 'content' => 'Brand']]],
            ],
        );
    }

    private function saveBrandMeta(string $value): void
    {
        (new Meta())->safelySave([
            'seo_metable_type' => Brand::class,
            'seo_metable_id' => 1,
            'value' => array_map(fn() => $value, singletons()->system->languages->all),
        ]);
    }
}
