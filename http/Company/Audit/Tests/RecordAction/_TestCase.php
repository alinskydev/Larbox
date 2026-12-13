<?php

namespace Http\Company\Audit\Tests\RecordAction;

use App\Testing\Feature\PostmanTestCase;

class _TestCase extends PostmanTestCase
{
    public int $userId = 3;

    public string $requestUrl = 'company/audit/record-action';
}
