<?php

namespace Http\Company\Company\Requests;

use App\Helpers\Validation\ValidationFileRulesHelper;
use App\Requests\ResourceFormRequest;

class CompanyRequest extends ResourceFormRequest
{
    protected array $defaults = [
        'credential.telegram_chats' => [],
    ];

    protected array $fileUploads = [
        'logo' => [
            'source' => 'local',
            'folder' => 'images',
        ],
    ];

    public function nonLocalizedRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            ...$this->deletableFileFieldsSingleValidation(
                field: 'logo',
                rules: ValidationFileRulesHelper::image(),
            ),
            'address' => 'required|string|max:255',

            'credential.telegram_chats' => 'array|max:5',
            'credential.telegram_chats.*.name' => 'required|string|max:255',
            'credential.telegram_chats.*.chat_id' => 'required|integer',
        ];
    }

    protected function passedValidation(): void
    {
        parent::passedValidation();

        $this->model->fillRelations(
            oneToOne: [
                'credential' => $this->validatedData['credential'] ?? [],
            ],
        );
    }
}
