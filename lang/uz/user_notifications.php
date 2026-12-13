<?php

use Modules\User\Enums\NotificationTypeEnum;

return [
    NotificationTypeEnum::ANNOUNCEMENT->value => [
        'label' => 'E’lon',
        'text' => ':text',
    ],
    NotificationTypeEnum::MESSAGE->value => [
        'label' => 'Xabar',
        'text' => ':text',
    ],

    NotificationTypeEnum::EXCEL_EXPORT_COMPLETED->value => [
        'label' => 'Excel fayl tayyor',
        'text' => 'Excel faylingiz muvaffaqiyatli tayyorlandi',
    ],
    NotificationTypeEnum::EXCEL_EXPORT_FAILED->value => [
        'label' => 'Excel faylni tayyorlashda xatolik',
        'text' => 'Excel faylingizni tayyorlashda xatolik yuz berdi. Xatolik matni: :message.',
    ],

    NotificationTypeEnum::EXCEL_IMPORT_COMPLETED->value => [
        'label' => 'Excel fayl import qilindi',
        'text' => 'Excel faylni import qilish jarayoni yakunlandi',
    ],
    NotificationTypeEnum::EXCEL_IMPORT_FAILED->value => [
        'label' => 'Excel faylni import qilishda xatolik',
        'text' => 'Excel faylingizni import qilishda xatolik yuz berdi. Xatolik matni: :message.',
    ],
];
