<?php

namespace Modules\Company\Resources;

use App\Base\Resource;
use Illuminate\Support\Arr;
use Modules\User\Enums\UserTypeEnum;

class CredentialResource extends Resource
{
    public function toArray($request): array
    {
        $data = parent::toArray($request);

        if (user()->type !== UserTypeEnum::ADMIN->value) {
            return Arr::only($data, ['telegram_chats']);
        }

        return array_replace_recursive($data, [
            'store' => [
                'password' => !empty($this->store['password']),
            ],
        ]);
    }
}
