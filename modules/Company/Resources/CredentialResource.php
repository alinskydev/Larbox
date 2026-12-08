<?php

namespace Modules\Company\Resources;

use App\Base\Resource;
use Illuminate\Support\Arr;

class CredentialResource extends Resource
{
    public function toArray($request): array
    {
        $data = parent::toArray($request);

        if (!user()->getService()->isSuperadmin()) {
            return Arr::only($data, ['telegram_chats']);
        }

        return array_replace_recursive($data, [
            'store' => [
                'password' => !empty($this->store['password']),
            ],
        ]);
    }
}
