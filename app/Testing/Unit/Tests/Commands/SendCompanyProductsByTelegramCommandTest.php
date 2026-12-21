<?php

namespace App\Testing\Unit\Tests\Commands;

use App\Testing\Unit\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Events\ResponseReceived;
use Illuminate\Http\Client\Request;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

class SendCompanyProductsByTelegramCommandTest extends TestCase
{
    use DatabaseTransactions;

    private array $errors = [];
    private array $requests = [];
    private array $messages = [];
    private array $oldFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        config(['integrations.telegram_bot.url' => config('app.url') . '/emulator/telegram']);

        $this->oldFiles = $this->files();

        Event::listen(MessageLogged::class, function (MessageLogged $event) {
            $this->errors[] = $event->message;
        });

        Event::listen(ResponseReceived::class, function (ResponseReceived $event) {
            $action = basename($event->request->url());
            $data = $this->requestData($event->request);

            $this->requests[] = [$action, (int)$data['chat_id'], $event->response->status()];

            if ($action === 'sendMessage') {
                $this->messages[] = $data['text'];
            }
        });

        DB::table('product')->update(['created_at' => date('Y-m-d H:i:s', strtotime('-1 days'))]);
        DB::table('product')->whereIn('id', [1, 2])->update(['created_at' => date('Y-m-d H:i:s')]);
    }

    protected function tearDown(): void
    {
        array_map('unlink', array_diff($this->files(), $this->oldFiles));

        parent::tearDown();
    }

    public function test_passed(): void
    {
        Artisan::call('examples:send_company_products_by_telegram');

        $this->assertSent();

        foreach ($this->messages as $message) {
            $this->assertStringContainsString('*Total products count:*  2', $message);
        }
    }

    public function test_passed_product_without_price(): void
    {
        DB::table('product_price')->where('product_id', 1)->delete();

        Artisan::call('examples:send_company_products_by_telegram');

        $this->assertSent();
    }

    public function test_passed_deleted_company(): void
    {
        DB::table('company')->where('id', 1)->update(['deleted_at' => date('Y-m-d H:i:s')]);

        Artisan::call('examples:send_company_products_by_telegram');

        $this->assertSame([], $this->errors);
        $this->assertSame([], $this->requests);
    }

    private function assertSent(): void
    {
        $this->assertSame([], $this->errors);

        $this->assertSame([
            ['sendMessage', 1, 200],
            ['sendMessage', 2, 200],
            ['sendMediaGroup', 1, 200],
            ['sendMediaGroup', 2, 200],
        ], $this->requests);
    }

    private function requestData(Request $request): array
    {
        $data = $request->data();

        return $request->isMultipart() ? Arr::pluck($data, 'contents', 'name') : $data;
    }

    private function files(): array
    {
        return glob(storage_path('larbox/_tmp/*'));
    }
}
