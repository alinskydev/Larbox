<?php

use Modules\User\Enums\NotificationTypeEnum;

return [
    NotificationTypeEnum::ANNOUNCEMENT->value => [
        'label' => 'Announcement',
        'text' => ':text',
    ],
    NotificationTypeEnum::MESSAGE->value => [
        'label' => 'Message',
        'text' => ':text',
    ],

    NotificationTypeEnum::EXCEL_EXPORT_COMPLETED->value => [
        'label' => 'Excel file is ready',
        'text' => 'Your Excel file has been successfully generated',
    ],
    NotificationTypeEnum::EXCEL_EXPORT_FAILED->value => [
        'label' => 'Excel file generation error',
        'text' => 'An error occurred while generating your Excel file. Error: :message.',
    ],

    NotificationTypeEnum::EXCEL_IMPORT_COMPLETED->value => [
        'label' => 'Excel file imported',
        'text' => 'The Excel file import has been completed',
    ],
    NotificationTypeEnum::EXCEL_IMPORT_FAILED->value => [
        'label' => 'Excel file import error',
        'text' => 'An error occurred while importing your Excel file. Error: :message.',
    ],
];
