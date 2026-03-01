<?php

namespace App\Jobs;

use App\Enums\OrderExportStatusEnum;
use App\Http\Repositories\OrderExportRepository;
use App\Http\Repositories\OrderRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExportOrderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private int $orderId,
        private int $orderExportId,
    )
    {}

    /**
     * @throws ConnectionException
     */
    public function handle(): void
    {
        $orderExport = app(OrderExportRepository::class)->getById($this->orderExportId);

        try {
            $orderExport->update([
                'status' => OrderExportStatusEnum::PROCESSING->value,
            ]);

            $url = config('export.url');
            $order = app(OrderRepository::class)->getById($this->orderId);

            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->post($url, ['order' => $order]);

            if ($response->successful()) {
                $orderExport->update([
                    'status' => OrderExportStatusEnum::SUCCESS->value,
                    'exported_at' => now(),
                    'error_message' => null,
                ]);

                Log::info('Заказ успешно экспортирован', [
                    'order_id' => $this->orderId,
                    'response' => $response->json()
                ]);
            } else {
                $orderExport->update([
                    'status' => OrderExportStatusEnum::FAILED->value,
                    'error_message' => 'HTTP ' . $response->status() . ': ' . $response->body(),
                ]);

                Log::error('Заказ экспортирован с ошибкой', [
                    'order_id' => $this->orderId,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                throw new \Exception('Экспорт не удался со статусом: ' . $response->status());
            }
        } catch (\Exception $e) {
            $orderExport->update([
                'status' => OrderExportStatusEnum::FAILED->value,
                'error_message' => $e->getMessage(),
            ]);

            Log::error('ExportOrderJob ошибка', [
                'order_id' => $this->orderId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
