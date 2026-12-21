<?php

namespace App\Testing\Unit\Tests\Commands;

use App\Helpers\StringHelper;
use App\Testing\Unit\TestCase;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Modules\User\Enums\NotificationTypeEnum;
use Modules\User\Models\User;

class ProcessDBDailyCommandTest extends TestCase
{
    public function test_passed(): void
    {
        $errors = [];

        Queue::failing(function (JobFailed $event) use (&$errors) {
            $errors[] = $event->exception->getMessage();
        });

        $exitCode = Artisan::call('app:process_db_daily');

        $this->assertSame(0, $exitCode);
        $this->assertSame([], $errors);
    }

    public function test_passed_notifications(): void
    {
        $result = $this->process('user_notification', [
            'old_export' => $this->notification(NotificationTypeEnum::EXCEL_EXPORT_COMPLETED, '-1 days'),
            'new_export' => $this->notification(NotificationTypeEnum::EXCEL_EXPORT_COMPLETED, 'now'),
            'old_message' => $this->notification(NotificationTypeEnum::MESSAGE, '-2 months'),
            'new_message' => $this->notification(NotificationTypeEnum::MESSAGE, '-1 days'),
        ]);

        $this->assertSame(['new_export', 'new_message'], $result);
    }

    public function test_passed_access_tokens(): void
    {
        $result = $this->process('user_access_token', [
            'expired' => $this->accessToken('-1 days'),
            'active' => $this->accessToken('+1 days'),
        ]);

        $this->assertSame(['active'], $result);
    }

    public function test_passed_failed_jobs(): void
    {
        $result = $this->process('job_failed', [
            'old' => $this->failedJob('-8 days'),
            'new' => $this->failedJob('-1 days'),
        ]);

        $this->assertSame(['new'], $result);
    }

    public function test_passed_tmp_files(): void
    {
        $oldFile = storage_path('larbox/_tmp/' . StringHelper::uuid());
        $newFile = storage_path('larbox/_tmp/' . StringHelper::uuid());

        touch($oldFile, strtotime('-2 days'));
        touch($newFile);

        Artisan::call('app:process_db_daily');

        clearstatcache();

        $oldFileExists = file_exists($oldFile);
        $newFileExists = file_exists($newFile);

        if ($oldFileExists) unlink($oldFile);
        if ($newFileExists) unlink($newFile);

        $this->assertFalse($oldFileExists);
        $this->assertTrue($newFileExists);
    }

    private function process(string $table, array $rows): array
    {
        $ids = Arr::map($rows, fn($row) => DB::table($table)->insertGetId($row));

        Artisan::call('app:process_db_daily');

        $keptIds = DB::table($table)->whereIn('id', $ids)->pluck('id')->toArray();
        DB::table($table)->whereIn('id', $ids)->delete();

        return array_keys(array_intersect($ids, $keptIds));
    }

    private function notification(NotificationTypeEnum $type, string $createdAt): array
    {
        return [
            'creator_id' => 1,
            'recipient_id' => 1,
            'type' => $type->value,
            'params' => '[]',
            'created_at' => $this->date($createdAt),
        ];
    }

    private function accessToken(string $expiresAt): array
    {
        return [
            'tokenable_type' => User::class,
            'tokenable_id' => 1,
            'name' => 'main',
            'token' => StringHelper::uuid(),
            'expires_at' => $this->date($expiresAt),
            'created_at' => $this->date('-2 days'),
            'updated_at' => $this->date('-2 days'),
        ];
    }

    private function failedJob(string $failedAt): array
    {
        return [
            'uuid' => StringHelper::uuid(),
            'connection' => 'sync',
            'queue' => 'maintenance',
            'payload' => '{}',
            'exception' => '',
            'failed_at' => $this->date($failedAt),
        ];
    }

    private function date(string $period): string
    {
        return date('Y-m-d H:i:s', strtotime($period));
    }
}
