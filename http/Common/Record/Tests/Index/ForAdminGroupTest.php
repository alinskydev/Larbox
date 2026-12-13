<?php

namespace Http\Common\Record\Tests\Index;

class ForAdminGroupTest extends _TestCase
{
    public int $userId = 1;

    public function test_type___company_subscription(): void
    {
        $this->sendRequest(
            path: 'company_subscription',
            query: [
                'filter' => [
                    'id' => [1, 2],
                    'value' => 'subscription',
                ],
            ],
        );
    }
}
