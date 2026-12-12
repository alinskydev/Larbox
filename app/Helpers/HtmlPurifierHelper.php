<?php

namespace App\Helpers;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;

class HtmlPurifierHelper
{
    public static function process(array $data, array $htmlFields): array
    {
        $data = Arr::dot($data);

        foreach ($data as $key => &$value) {
            if (is_string($value) && Str::is($htmlFields, $key)) {
                $value = Purifier::clean($value);
            }
        }

        return Arr::undot($data);
    }
}
